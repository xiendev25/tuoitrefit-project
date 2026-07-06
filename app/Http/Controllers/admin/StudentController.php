<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Students;
use App\Models\Attendances;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Config;
use App\Models\PioneerDue;
use App\Models\Roles;
use App\Models\StudentRoles;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Throwable;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $khoas = Students::query()
            ->selectRaw("DISTINCT SUBSTRING(student_code,3,2) AS k")
            ->orderBy('k')
            ->pluck('k')
            ->toArray();

        $q = Students::query()
            ->with(
                ['student_roles' => function ($qr) {
                    $qr
                        ->where('status', 1)
                        ->select('student_code', 'role_id', 'email', 'phone', 'status')
                        ->with(['role:id,name']);
                }]
            )
            ->with(['pioneer_due' => function ($qr) {
                $config = Config::select('school_year')
                    ->first();
                $year = $config->school_year;
                $qr->where('school_year', $year);
            }]);


        if ($request->filled('khoa') && preg_match('/^\d{2}$/', $request->khoa)) {
            $q->whereRaw("SUBSTRING(student_code,3,2) = ?", [$request->khoa]);
        }

        if ($request->filled('llct') && in_array($request->llct, ['yes', 'no'], true)) {
            $request->llct === 'yes'
                ? $q->whereNotNull('llct_number')
                : $q->whereNull('llct_number');
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(function ($x) use ($s) {
                $x->where('student_code', 'like', "%{$s}%")
                    ->orWhere('full_name',  'like', "%{$s}%");
            });
        }


        $students = $q->latest('created_at')
            ->paginate(50)
            ->appends($request->query());

        return view('admin.student.index', compact('students', 'khoas'));
    }

    public function create()
    {
        $roles = Roles::select('id', 'name')->orderBy('id')->get();
        return view('admin.student.create', compact('roles'));
    }

    public function store(StoreStudentRequest $request)
    {
        DB::beginTransaction();
        try {
            $student = new Students();
            $student->student_code    = $request->student_code;
            $student->full_name       = $request->full_name;
            $student->class           = $request->class;
            $student->llct_number     = null;
            $student->created_by      = Auth::id() ?? 1;
            $student->save();

            if (!empty($request->role_id)) {
                $studentRole = new StudentRoles();
                $studentRole->role_id      = $request->role_id;
                $studentRole->student_code = $request->student_code;
                $studentRole->email        = $request->email ?? null;
                $studentRole->phone        = $request->phone ?? null;
                $studentRole->status       = $request->status ?? 1;
                $studentRole->created_by   = Auth::id() ?? 1;
                $studentRole->save();
            }

            DB::commit();
            return redirect()->route('admin.student.index')->with('success', 'Thêm sinh viên thành công.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Đã xảy ra lỗi khi thêm sinh viên: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $config = Config::select('school_year', 'semester')
            ->first();
        $year = $config->school_year;
        $semester = $config->semester;

        $student = Students::with(
            ['student_roles' => function ($qr) {
                $qr
                    ->where('status', 1)
                    ->select('student_code', 'role_id', 'email', 'phone', 'status')
                    ->with(['role:id,name,point']);
            }]
        )->with(['pioneer_due' => function ($qr) use ($year) {
            $qr->where('school_year', $year);
        }])
            ->find($id);

        if (!$student) {
            return redirect()->route('admin.student.index')->with('error', 'Không tìm thấy sinh viên.');
        }

        $attendances = $student->attendance()
            ->with('activity')
            ->where('status', 1)
            ->where('school_year', $year)
            ->where('semester', $semester)
            ->latest('created_at')
            ->paginate(20);

        return view('admin.student.show', compact('student', 'attendances'));
    }

    public function edit($id)
    {
        $student = Students::select('id', 'student_code', 'full_name', 'class')
            ->with(
                ['student_roles' => function ($qr) {
                    $qr
                        ->where('status', 1)
                        ->select('student_code', 'role_id', 'email', 'phone', 'status')
                        ->with(['role:id,name']);
                }]
            )->find($id);
        if (!$student) {
            return redirect()->route('admin.student.index')->with('error', 'Không tìm thấy sinh viên.');
        }
        $roles   = Roles::select('id', 'name')->orderBy('id')->get();

        return view('admin.student.edit', compact('student', 'roles'));
    }

    public function update(UpdateStudentRequest $request, $id)
    {
        $student = Students::with(['student_roles.role'])->find($id);
        if (!$student) {
            return redirect()->route('admin.student.index')->with('error', 'Không tìm thấy sinh viên.');
        }

        DB::beginTransaction();
        try {
            $student->full_name    = $request->full_name;
            $student->class        = $request->class;
            $student->updated_by   = Auth::id() ?? 1;
            $student->save();

            $roleId = $request->role_id;

            if (empty($roleId)) {
                StudentRoles::where('student_code', $student->student_code)
                    ->forceDelete();
            } else {
                $role = StudentRoles::where('student_code', $student->student_code)->first();
                if ($role) {
                    $role->role_id      = $request->role_id;
                    $role->email        = $request->email ?? null;
                    $role->phone        = $request->phone ?? null;
                    $role->status       = $request->status ?? 1;
                    $role->updated_by   = Auth::id() ?? 1;
                    $role->save();
                } else {
                    $studentRole = new StudentRoles();
                    $studentRole->role_id      = $request->role_id;
                    $studentRole->student_code = $request->student_code;
                    $studentRole->email        = $request->email ?? null;
                    $studentRole->phone        = $request->phone ?? null;
                    $studentRole->status       = $request->status ?? 1;
                    $studentRole->created_by   = Auth::id() ?? 1;
                    $studentRole->save();
                }
            }

            DB::commit();
            return redirect()
                ->route('admin.student.show', $student->id)
                ->with('success', 'Cập nhật sinh viên thành công.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Lỗi cập nhật: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $student = Students::find($id);
        if (!$student) {
            return redirect()->route('admin.student.index')->with('error', 'Không tìm thấy sinh viên.');
        }
        $student->deleted_by = Auth::id();
        $student->save();
        $student->delete();

        return redirect()->route('admin.student.index')->with('success', 'Đã chuyển vào thùng rác.');
    }

    public function trash()
    {
        $students = Students::onlyTrashed()
            ->latest('deleted_at')
            ->paginate(50);

        return view('admin.student.trash', compact('students'));
    }

    public function restore($id)
    {
        $student = Students::onlyTrashed()->find($id);
        if (!$student) {
            return redirect()->route('admin.student.index')->with('error', 'Không tìm thấy sinh viên.');
        }
        $student->restore();

        return redirect()->route('admin.student.trash')->with('success', 'Đã khôi phục.');
    }

    public function forceDelete($id)
    {
        $student = Students::onlyTrashed()->find($id);
        if (!$student) {
            return redirect()->route('admin.student.index')->with('error', 'Không tìm thấy sinh viên.');
        }

        $studentRole = StudentRoles::where('student_code', $student->student_code)->first();
        if ($studentRole) {
            $studentRole->forceDelete();
        }

        $attendance = Attendances::where('student_code', $student->student_code)->first();
        if ($attendance) {
            $attendance->forceDelete();
        }

        $student->forceDelete();

        return redirect()->route('admin.student.trash')->with('success', 'Đã xoá vĩnh viễn.');
    }

    public function importForm()
    {
        return view('admin.student.import');
    }

    public function importTemplate()
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Mẫu nhập sinh viên');

    $sheet->fromArray([
        ['MSSV', 'HỌ VÀ TÊN', 'LỚP']
    ]);

    $sheet->fromArray([
        ['2123110308', 'Nguyễn Văn A', 'CCQ2311A'],
        ['2125110259', 'Trần Thị B', 'CCQ2311B'],
    ], null, 'A2');

    $fileName = 'Mau_Nhap_SinhVien.xlsx';

    // 👉 Lưu trực tiếp vào: ../tuoitrefit.io.vn/public_html/imports/students
    $destinationPath = base_path('../tuoitrefit.io.vn/public_html/imports/students');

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
        'file' => ['required', 'mimes:xlsx,xls']
    ], [
        'file.required' => 'Vui lòng chọn tệp Excel.',
        'file.mimes'    => 'Chỉ chấp nhận file Excel (.xlsx, .xls).',
    ]);

    // 👉 Thư mục thực tế: ../tuoitrefit.io.vn/public_html/imports/students
    $destinationPath = base_path('../tuoitrefit.io.vn/public_html/imports/students');
    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0755, true);
    }

    // Upload file bằng move()
    $file      = $request->file('file');
    $filename  = 'students_import_' . time() . '.' . $file->getClientOriginalExtension();
    $filePath  = $destinationPath . DIRECTORY_SEPARATOR . $filename;

    $file->move($destinationPath, $filename);

    try {
        $spreadsheet = IOFactory::load($filePath);
        $sheet       = $spreadsheet->getActiveSheet();
        $rows        = $sheet->toArray(null, true, true, true);

        $errors         = [];
        $imported       = 0;
        $expectedHeader = ['A' => 'MSSV', 'B' => 'HỌ VÀ TÊN', 'C' => 'LỚP'];

        // Kiểm tra header
        foreach ($expectedHeader as $col => $title) {
            if (trim(strtoupper($rows[1][$col] ?? '')) !== $title) {
                File::delete($filePath);
                return back()->with('error', 'Cấu trúc file Excel không hợp lệ. Vui lòng tải mẫu đúng định dạng.');
            }
        }

        foreach ($rows as $index => $row) {
            if ($index === 1) continue; // bỏ dòng tiêu đề

            $student_code = trim($row['A'] ?? '');
            $full_name    = trim($row['B'] ?? '');
            $class        = trim($row['C'] ?? '');

            if (!$student_code || !$full_name || !$class) {
                $errors[] = "Dòng {$index}: Thiếu dữ liệu (MSSV/Họ tên/Lớp)";
                continue;
            }

            if (Students::where('student_code', $student_code)->exists()) {
                $errors[] = "MSSV {$student_code} đã tồn tại trong hệ thống.";
                continue;
            }

            try {
                DB::transaction(function () use ($student_code, $full_name, $class) {
                    $student               = new Students();
                    $student->student_code = $student_code;
                    $student->full_name    = $full_name;
                    $student->class        = $class;
                    $student->created_by   = Auth::id() ?? 0;
                    $student->save();
                });
                $imported++;
            } catch (Throwable $e) {
                $errors[] = "MSSV {$student_code}: Lỗi khi lưu dữ liệu ({$e->getMessage()})";
            }
        }

        // ===== File lỗi (.txt) cũng lưu cùng thư mục imports/students =====
        $errorFile = null;
        if (count($errors) > 0) {
            $errorName = 'students_import_errors_' . time() . '.txt';
            $errorPath = $destinationPath . DIRECTORY_SEPARATOR . $errorName;

            File::put(
                $errorPath,
                "DANH SÁCH MSSV KHÔNG NHẬP ĐƯỢC\n\n" . implode("\n", $errors)
            );

            // URL public để tải (vì thư mục nằm trong public_html)
            $errorFile = asset('imports/students/' . $errorName);
        }

        // Xoá file Excel sau khi xử lý xong
        File::delete($filePath);

        $message = "Đã nhập thành công {$imported} sinh viên.";
        if ($errorFile) {
            return back()
                ->with('warning', $message)
                ->with('errorFile', $errorFile);
        }

        return redirect()->route('admin.student.index')->with('success', $message);
    } catch (Throwable $e) {
        File::delete($filePath);
        return back()->with('error', 'Không thể đọc file Excel. Vui lòng kiểm tra lại.');
    }
}

}
