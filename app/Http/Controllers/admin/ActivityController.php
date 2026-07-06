<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Models\Activities;
use App\Models\Attendances;
use App\Models\Students;
use App\Models\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activities::query();
        
        $config = Config::first();
        $school_year = $config->school_year;
        $semester = $config->semester;

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int)$request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('activity_name', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%");
            });
        }

        $activities = $query->orderByDesc('created_at')
            ->where('semester', $semester)
            ->where('school_year', $school_year)
            ->paginate(50)
            ->appends($request->query());

        return view('admin.activity.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activity.create');
    }

    public function store(StoreActivityRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $config = Config::first();
            $school_year = $config->school_year;
            $semester = $config->semester;

            $activity = new Activities();
            $activity->activity_name = $request->activity_name;
            $activity->description   = $request->description;
            
            // Đã loại bỏ (int) để hỗ trợ số thập phân
            $activity->point         = $request->type == 'add' ? abs($request->point) : -abs($request->point);
            
            $activity->is_attendance = $request->is_attendance;
            $activity->school_year   = $school_year;
            $activity->semester      = $semester;
            $activity->type          = $request->type;
            $activity->status        = (bool)$request->status;
            $activity->created_at    = now();
            $activity->created_by    = Auth::id() ?? 0;
            $activity->save();

            return redirect()->route('admin.activity.index')->with('success', 'Thêm hoạt động thành công!');
        });
    }

    public function show(string $id)
    {
        $activity = Activities::find($id);
        if (!$activity) {
            return redirect()->route('admin.activity.index')->with('error', 'Hoạt động không tồn tại!');
        }

        $attendances = Attendances::where('activity_id', $activity->id)
            ->with('student')
            ->orderByDesc('created_at')
            ->paginate(10);

        $participantCount = Attendances::where('activity_id', $activity->id)->count();

        $deviceGroups = Attendances::where('activity_id', $activity->id)
            ->whereNotNull('device_fingerprint')
            ->select(
                'device_fingerprint',
                'ip_address',
                'user_agent',
                DB::raw('COUNT(*) as total_records'),
                DB::raw('COUNT(DISTINCT student_code) as total_students'),
                DB::raw('MIN(created_at) as first_at'),
                DB::raw('MAX(created_at) as last_at'),
                DB::raw('GROUP_CONCAT(DISTINCT student_code ORDER BY student_code SEPARATOR ", ") as student_codes')
            )
            ->groupBy('device_fingerprint', 'ip_address', 'user_agent')
            ->orderByDesc('total_students')
            ->orderByDesc('total_records')
            ->get();

        return view('admin.activity.show', compact(
            'activity',
            'attendances',
            'participantCount',
            'deviceGroups'
        ));
    }

    public function edit(string $id)
    {
        $activity = Activities::find($id);
        if (!$activity) {
            return redirect()->route('admin.activity.index')->with('error', 'Hoạt động không tồn tại!');
        }
        return view('admin.activity.edit', compact('activity'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $activity = Activities::find($id);
        if (!$activity) {
            return redirect()->route('admin.activity.index')->with('error', 'Hoạt động không tồn tại!');
        }

        $activity->status     = $activity->status == 0 ? 1 : 0;
        $activity->updated_at = now();
        $activity->updated_by = Auth::id() ?? 0;
        $activity->save();

        return redirect()->route('admin.activity.index')->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function update(UpdateActivityRequest $request, string $id)
    {
        $activity = Activities::find($id);
        if (!$activity) {
            return redirect()->route('admin.activity.index')->with('error', 'Hoạt động không tồn tại!');
        }
        return DB::transaction(function () use ($request, $activity) {
            $config = Config::first();
            $school_year = $config->school_year;
            $semester = $config->semester;

            $activity->activity_name = $request->activity_name;
            $activity->description   = $request->description;

            // Đã loại bỏ (int) để hỗ trợ số thập phân
            $activity->point         = $request->type == 'add' ? abs($request->point) : -abs($request->point);
            
            $activity->is_attendance = $request->is_attendance;
            $activity->school_year   = $school_year;
            $activity->semester      = $semester;
            $activity->type          = $request->type;
            $activity->status        = (bool)$request->status;
            $activity->updated_at    = now();
            $activity->updated_by    = Auth::id() ?? 0;
            $activity->save();

            return redirect()->route('admin.activity.index')->with('success', 'Cập nhật hoạt động thành công!');
        });
    }

    public function delete(string $id)
    {
        $activity = Activities::find($id);
        if (!$activity) {
            return redirect()->route('admin.activity.index')->with('error', 'Hoạt động không tồn tại!');
        }
        $attendances = Attendances::where('activity_id', $activity->id)->get();
        foreach($attendances as $att) {
            $att->delete();
        }
        $activity->delete();
        return redirect()->route('admin.activity.index')->with('success', 'Đã chuyển hoạt động vào thùng rác!');
    }

    public function trash()
    {
        $activities = Activities::onlyTrashed()->orderByDesc('deleted_at')->paginate(20);
        return view('admin.activity.trash', compact('activities'));
    }

    public function restore(string $id)
    {
        $activity = Activities::onlyTrashed()->find($id);
        if (!$activity) {
            return redirect()->route('admin.activity.trash')->with('error', 'Hoạt động không tồn tại trong thùng rác!');
        }
        $attendances = Attendances::onlyTrashed()->where('activity_id', $activity->id)->get();
        foreach($attendances as $att) {
            $att->restore();
        }
        $activity->restore();
        return redirect()->route('admin.activity.trash')->with('success', 'Khôi phục hoạt động thành công!');
    }

    public function destroy(string $id)
    {
        $activity = Activities::onlyTrashed()->find($id);
        if (!$activity) {
            return redirect()->route('admin.activity.trash')->with('error', 'Hoạt động không tồn tại trong thùng rác!');
        }
        $attendances = Attendances::onlyTrashed()->where('activity_id', $activity->id)->get();
        foreach($attendances as $att) {
            $att->forceDelete();
        }
        $activity->forceDelete();
        return redirect()->route('admin.activity.trash')->with('success', 'Xóa vĩnh viễn hoạt động thành công!');
    }

    public function export($id)
    {
        $activity = Activities::find($id);
        if (!$activity) {
            return back()->with('error', 'Hoạt động không tồn tại!');
        }

        $attendances = Attendances::where('activity_id', $id)
            ->with('student')
            ->orderBy('created_at', 'asc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Danh sách tham gia');

        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'DANH SÁCH SINH VIÊN THAM GIA HOẠT ĐỘNG');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A2', 'Hoạt động: ' . $activity->activity_name . ' (' . ($activity->point > 0 ? '+' : '') . $activity->point . ' điểm)');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headers = ['STT', 'MSSV', 'HỌ VÀ TÊN', 'LỚP', 'THỜI GIAN ĐIỂM DANH', 'VỊ TRÍ'];
        $startRow = 4;
        $col = 'A';

        foreach ($headers as $header) {
            $sheet->setCellValue($col . $startRow, $header);
            $sheet->getStyle($col . $startRow)->getFont()->setBold(true);
            $sheet->getStyle($col . $startRow)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE2E8F0');
            $sheet->getStyle($col . $startRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $col++;
        }

        $row = $startRow + 1;
        foreach ($attendances as $index => $item) {
            $student = $item->student;
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $item->student_code);
            $sheet->setCellValue('C' . $row, $student ? $student->full_name : 'N/A');
            $sheet->setCellValue('D' . $row, $student ? $student->class : 'N/A');
            $sheet->setCellValue('E' . $row, $item->created_at->format('H:i:s d/m/Y'));
            $sheet->setCellValue('F' . $row, $item->location ?? '');
            $row++;
        }

        $lastRow = $row - 1;
        $sheet->getStyle('A' . $startRow . ':F' . $lastRow)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);

        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'DS_ThamGia_' . Str::slug($activity->activity_name) . '_' . date('dmY_His') . '.xlsx';
        $uploadDir = public_path('exports');
        if (!\Illuminate\Support\Facades\File::exists($uploadDir)) {
            \Illuminate\Support\Facades\File::makeDirectory($uploadDir, 0755, true);
        }

        $filePath = $uploadDir . '/' . $fileName;
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}