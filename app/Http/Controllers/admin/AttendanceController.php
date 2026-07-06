<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendances;
use App\Models\Activities;
use App\Models\Config;
use App\Models\Students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Throwable;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        
$config = Config::first();
            $school_year = $config->school_year;
            $semester = $config->semester;
        $query = Attendances::query()->with(['student', 'activity']);
        $khoas = Students::query()
            ->selectRaw("DISTINCT SUBSTRING(student_code,3,2) AS k")
            ->orderBy('k')
            ->pluck('k')
            ->toArray();

        if ($request->filled('activity_id') && ctype_digit((string)$request->activity_id)) {
            $query->where('activity_id', (int)$request->activity_id);
        }

        if ($request->filled('khoa') && preg_match('/^\d{2}$/', $request->khoa)) {
            $query->whereRaw('SUBSTRING(student_code,3,2) = ?', [$request->khoa]);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('student_code', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int) $request->status);
        }

        $attendances = $query->orderByDesc('created_at')
         ->where('semester', $semester)
            ->where('school_year', $school_year)
            ->paginate(50)
            ->appends($request->query());

        $activities  = Activities::orderBy('activity_name')->select('id', 'activity_name')->where('semester', $semester)
            ->where('school_year', $school_year)->get();

        return view('admin.attendance.index', compact('attendances', 'activities', 'khoas'));
    }

    public function create(Request $request)
{
    $activities = Activities::where('status', 1)
        ->orderBy('activity_name')
        ->get(['id', 'activity_name']);

    $config = Config::first();
    $school_year = $config->school_year;
    $semester = $config->semester;

    $student = null;
    if ($request->filled('student_code')) {
        $studentCode = trim($request->student_code);
        $student = Students::where('student_code', $studentCode)
            ->with(['attendance.activity' => function ($q) use ($school_year, $semester) {
                $q->where('school_year', $school_year)
                  ->where('semester', $semester)
                  ->select('id', 'point');
            }])
            ->first();

        if (!$student) {
            return view('admin.attendance.create', compact('activities'))
                ->with('error', 'Không tìm thấy sinh viên với MSSV: ' . $request->student_code);
        }


        $totalActivityPoint = optional($student->attendance)
            ->pluck('activity.point')
            
            ->sum(); 

        $student->activity_point = $totalActivityPoint;
    }

    return view('admin.attendance.create', compact('activities', 'student'));
}

    public function add(Request $request)
    {
        $activities = Activities::where('status', 1)
            ->orderBy('activity_name')
            ->get(['id', 'activity_name']);
            $config = Config::first();
    $school_year = $config->school_year;
    $semester = $config->semester;

        $student = null;
        if ($request->filled('student_code')) {
            $studentCode = trim($request->student_code);
            $student = Students::where('student_code', $studentCode)
                ->with(['attendance.activity' => function ($q)  use ($school_year, $semester) {
                    $q->where('school_year', $school_year)
                  ->where('semester', $semester)
                  ->select('id', 'point');
                }])
                ->first();
            if (!$student) {
                return view('admin.attendance.add', compact('activities'))
                    ->with('error', 'Không tìm thấy sinh viên với MSSV: ' . $request->student_code);
            }
            $totalActivityPoint = optional($student->attendance)
                ->pluck('activity.point')
                ->filter() 
                ->sum(); 

            $student->activity_point = $totalActivityPoint;
        }

        $selectedActivityId = $request->input('activity_id');

        return view('admin.attendance.add', compact('activities', 'student', 'selectedActivityId'));
    }

    public function store(StoreAttendanceRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $student  = Students::where('student_code', trim($request->student_code))->first();
            $activity = Activities::find((int) $request->activity_id);

            if (!$student || !$activity) {
                return  redirect()->back()->with('error', 'Không tìm thấy sinh viên hoặc hoạt động.');
            }

            $exists = Attendances::where('student_code', $student->student_code)
                ->where('activity_id', $activity->id)
                ->first();
            if ($exists) {
                return redirect()->back()->with('warning', 'Sinh viên đã điểm danh cho hoạt động này.');
            }

            $config = Config::first();
            $school_year = $config->school_year;
            $semester = $config->semester;

            $attendance = new Attendances();
            $attendance->student_code = $student->student_code;
            $attendance->activity_id = $activity->id;
            $attendance->location = $request->location ?: 'Hệ thống';
            $attendance->school_year = $school_year;
            $attendance->semester = $semester;
            $attendance->status = 1;
            $attendance->created_at = now();
            $attendance->created_by = Auth::id() ?? 0;
            $attendance->save();

            return  redirect()->back()
                ->with('success', 'Điểm danh thành công cho ' . $student->full_name . ' (' . $student->student_code . ')');
        });
    }

    public function status(string $id)
    {
        $attendance = Attendances::with('activity')->find($id);
        if (!$attendance) {
            return redirect()->route('admin.attendance.index')->with('error', 'Điểm danh không tồn tại!');
        }
        return DB::transaction(
            function () use ($attendance) {
                $attendance->status =  $attendance->status ? 0 : 1;
                $attendance->save();

                return redirect()->route('admin.attendance.index')->with('success', 'Cập nhật trạng thái điểm danh thành công!');
            }
        );
    }

    public function delete(string $id)
    {
        $attendance = Attendances::with('activity')->find($id);
        if (!$attendance) {
            return redirect()->route('admin.attendance.index')->with('error', 'Điểm danh không tồn tại!');
        }

        return DB::transaction(function () use ($attendance) {
            $attendance->delete();

            return redirect()->route('admin.attendance.index')->with('success', 'Đã chuyển vào thùng rác!');
        });
    }

    public function trash()
    {
        $attendances = Attendances::onlyTrashed()->orderByDesc('deleted_at')->paginate(30);
        return view('admin.attendance.trash', compact('attendances'));
    }

    public function restore(string $id)
    {
        $attendance = Attendances::onlyTrashed()->with('activity')->find($id);
        if (!$attendance) {
            return redirect()->route('admin.attendance.trash')->with('error', 'Điểm danh không tồn tại!');
        }

        return DB::transaction(function () use ($attendance) {
            $attendance->restore();
            return redirect()->route('admin.attendance.trash')->with('success', 'Khôi phục thành công!');
        });
    }

    public function destroy(string $id)
    {
        $attendance = Attendances::onlyTrashed()->find($id);
        if (!$attendance) {
            return redirect()->route('admin.attendance.trash')->with('error', 'Điểm danh không tồn tại!');
        }
        $attendance->forceDelete();
        return redirect()->route('admin.attendance.trash')->with('success', 'Xoá vĩnh viễn thành công!');
    }

    public function importForm()
    {
        $activitiesAdd = Activities::where('status', 1)
            ->where('type', 'add')
            ->select('id', 'activity_name')
            ->orderBy('activity_name')
            ->get();

        $activitiesSub = Activities::where('status', 1)
            ->where('type', 'sub')
            ->select('id', 'activity_name')
            ->orderBy('activity_name')
            ->get();

        return view('admin.attendance.import', compact('activitiesAdd', 'activitiesSub'));
    }

    public function importTemplate()
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Mẫu điểm danh');

    $sheet->fromArray([
        ['STT', 'MSSV', 'HỌ VÀ TÊN', 'ĐIỂM DANH']
    ]);

    $sheet->fromArray([
        ['1', '2123110308', 'Nguyễn Văn A', 'x'],
        ['2', '2125110259', 'Trần Thị B', ''],
    ], null, 'A2');

    foreach (range('A', 'D') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $fileName = 'Mau_DiemDanh.xlsx';

    $destinationPath = base_path('../tuoitrefit.io.vn/public_html/imports/attendances');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0755, true);
    }

    $filePath = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save($filePath);

    return response()->download($filePath)->deleteFileAfterSend(true);
}


    public function importStore(Request $request)
{
    $request->validate([
        'file' => ['required', 'mimes:xlsx,xls'],
        'activity_id_1' => ['required', 'exists:activities,id'],
        'activity_id_2' => ['nullable', 'exists:activities,id', 'different:activity_id_1'],
    ], [
        'file.required' => 'Vui lòng chọn tệp Excel.',
        'file.mimes' => 'Chỉ chấp nhận file Excel (.xlsx, .xls).',
        'activity_id_1.required' => 'Vui lòng chọn hoạt động cho sinh viên CÓ mặt (đánh x).',
        'activity_id_2.different' => 'Hoạt động vắng không được trùng với hoạt động có mặt.',
    ]);

    $file = $request->file('file');

    $extension = $file->getClientOriginalExtension();

    $filename = 'attendance_import_' . time() . '.' . $extension;
    $destinationPath = base_path('../tuoitrefit.io.vn/public_html/imports/attendances');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0755, true);
    }

    $filePath = $destinationPath . DIRECTORY_SEPARATOR . $filename;

    $file->move($destinationPath, $filename);

    try {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $errors = [];
        $imported = 0;
        $expectedHeader = ['A' => 'STT', 'B' => 'MSSV', 'C' => 'HỌ VÀ TÊN', 'D' => 'ĐIỂM DANH'];

        foreach ($expectedHeader as $col => $title) {
            if (trim(strtoupper($rows[1][$col] ?? '')) !== $title) {
                File::delete($filePath);
                return back()->with('error', 'Cấu trúc file Excel không hợp lệ. Vui lòng tải mẫu đúng định dạng.');
            }
        }

        $config = Config::first();
        if (!$config) {
            File::delete($filePath);
            return back()->with('error', 'Chưa cấu hình năm học/học kỳ trong hệ thống.');
        }

        $activity1 = Activities::find($request->activity_id_1);
        $activity2 = $request->activity_id_2 ? Activities::find($request->activity_id_2) : null;

        foreach ($rows as $index => $row) {
            if ($index === 1) continue;

            $mssv = trim($row['B'] ?? '');
            $checkMark = trim($row['D'] ?? '');

            if (!$mssv) continue;

            $targetActivity = null;

            if (strtolower($checkMark) === 'x') {
                $targetActivity = $activity1;
            } else {
                if ($activity2) {
                    $targetActivity = $activity2;
                } else {
                    continue;
                }
            }

            $student = Students::where('student_code', $mssv)->first();
            if (!$student) {
                $errors[] = "Dòng {$index}: Không tìm thấy sinh viên có MSSV {$mssv}";
                continue;
            }

            $exists = Attendances::where('student_code', $mssv)
                ->where('activity_id', $targetActivity->id)
                ->exists();

            if ($exists) {
                $errors[] = "Dòng {$index} (MSSV {$mssv}): Đã điểm danh hoạt động '{$targetActivity->activity_name}' trước đó.";
                continue;
            }

            try {
                DB::transaction(function () use ($mssv, $targetActivity, $config) {
                    $attendance = new Attendances();
                    $attendance->student_code = $mssv;
                    $attendance->activity_id = $targetActivity->id;
                    $attendance->location = 'Import Excel';
                    $attendance->school_year = $config->school_year;
                    $attendance->semester = $config->semester;
                    $attendance->status = 1;
                    $attendance->created_at = now();
                    $attendance->created_by = Auth::id() ?? 0;
                    $attendance->save();
                });
                $imported++;
            } catch (Throwable $e) {
                $errors[] = "MSSV {$mssv}: Lỗi hệ thống ({$e->getMessage()})";
            }
        }

        $errorFile = null;
        if (count($errors) > 0) {
            $errorName = 'attendance_import_errors_' . time() . '.txt';
            $errorPath = $destinationPath . DIRECTORY_SEPARATOR . $errorName;

            File::put($errorPath, "DANH SÁCH KHÔNG NHẬP ĐƯỢC\n\n" . implode("\n", $errors));
            $errorFile = asset('imports/attendances/' . $errorName);
        }

        File::delete($filePath);

        $message = "Đã nhập điểm danh thành công cho {$imported} sinh viên.";
        if ($errorFile) {
            return back()->with('warning', $message)->with('errorFile', $errorFile);
        }

        return redirect()->route('admin.attendance.index')->with('success', $message);

    } catch (Throwable $e) {
        File::delete($filePath);
        return back()->with('error', 'Lỗi đọc file: ' . $e->getMessage());
    }
}



}
