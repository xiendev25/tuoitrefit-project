<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Activities;
use App\Models\Attendances;
use App\Models\Contacts;
use App\Models\Menus;
use App\Models\Notifications;
use App\Models\PioneerDue;
use App\Models\Roles;
use App\Models\Socials;
use App\Models\StudentRoles;
use App\Models\Students;
use App\Models\Users;
use App\Models\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class ToolController extends Controller
{
    public function index()
    {
        $khoas = Students::query()
            ->selectRaw("DISTINCT SUBSTRING(student_code, 3, 2) as khoa")
            ->whereRaw("CHAR_LENGTH(student_code) >= 4")
            ->orderBy('khoa')
            ->pluck('khoa')
            ->toArray();

        $config = Config::first();
        $school_year = $config->school_year ?? null;
        $semester    = $config->semester ?? null;

        $activities = Activities::orderBy('activity_name')
            ->select('id', 'activity_name')
            ->get();

        return view('admin.tool.index', compact('khoas', 'school_year', 'semester', 'activities'));
    }

    /**
     * EXPORT DANH SÁCH SINH VIÊN (Excel)
     * - Lọc theo: khóa, lớp, MSSV/tên (search), năm học, học kỳ
     * - Tính điểm hoạt động + điểm chức vụ
     * - Nếu KHÔNG đóng Đoàn phí (status=1 trong pioneer_dues, theo school_year nếu có)
     *   => tổng điểm = 0 (vẫn tính lại điểm hoạt động, chỉ tổng điểm = 0)
     * - Có cột "ĐOÀN PHÍ" thể hiện Đã đóng / Chưa đóng
     */
    public function exportStudents(Request $request)
    {
        $request->validate([
            'khoa'         => ['nullable', 'string', 'size:2'],
            'class'        => ['nullable', 'string', 'max:50'],
            'student_code' => ['nullable', 'string', 'max:50'],
            'school_year'  => ['nullable', 'integer'],
            'semester'     => ['nullable', 'integer', 'in:1,2'],
        ]);

        $schoolYear = $request->input('school_year');
        $semester   = $request->input('semester');

        $studentsTable     = (new Students)->getTable();
        $studentRolesTable = (new StudentRoles)->getTable();
        $rolesTable        = (new Roles)->getTable();
        $attTable          = (new Attendances)->getTable();
        $actTable          = (new Activities)->getTable();
        $pioneerTable      = (new PioneerDue)->getTable();

        // Subquery: tổng điểm hoạt động theo MSSV
        $activityPointSub = DB::table($attTable . ' as at')
            ->join($actTable . ' as ac', 'ac.id', '=', 'at.activity_id')
            ->whereNull('at.deleted_at')
            ->where('at.status', 1);

        if (!empty($schoolYear)) {
            $activityPointSub->where('at.school_year', (int) $schoolYear);
        }
        if (!empty($semester)) {
            $activityPointSub->where('at.semester', (int) $semester);
        }

        $activityPointSub = $activityPointSub
            ->groupBy('at.student_code')
            ->select('at.student_code', DB::raw('COALESCE(SUM(point),0) as activity_point'));

        // Subquery: Đoàn phí (đã đóng)
        $pioneerSub = DB::table($pioneerTable . ' as pd')
            ->whereNull('pd.deleted_at')
            ->where('pd.status', 1);

        if (!empty($schoolYear)) {
            $pioneerSub->where('pd.school_year', (int) $schoolYear);
        }

        $pioneerSub = $pioneerSub
            ->groupBy('pd.student_code')
            ->select('pd.student_code', DB::raw('COUNT(*) as paid_count'));

        // Query chính
        $q = DB::table($studentsTable . ' as s')
            ->leftJoin($studentRolesTable . ' as sr', function ($join) {
                $join->on('sr.student_code', '=', 's.student_code')
                    ->whereNull('sr.deleted_at')
                    ->where('sr.status', 1);
            })
            ->leftJoin($rolesTable . ' as r', 'r.id', '=', 'sr.role_id')
            ->leftJoinSub($activityPointSub, 'ap', function ($join) {
                $join->on('ap.student_code', '=', 's.student_code');
            })
            ->leftJoinSub($pioneerSub, 'pd', function ($join) {
                $join->on('pd.student_code', '=', 's.student_code');
            })
            ->whereNull('s.deleted_at');

        // Bộ lọc
        if ($request->filled('khoa')) {
            $q->whereRaw('SUBSTRING(s.student_code,3,2) = ?', [$request->khoa]);
        }
        if ($request->filled('class')) {
            $q->where('s.class', 'like', '%' . $request->class . '%');
        }
        if ($request->filled('student_code')) {
            $code = trim($request->student_code);
            $q->where('s.student_code', 'like', '%' . $code . '%');
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(function ($x) use ($s) {
                $x->where('s.student_code', 'like', "%{$s}%")
                  ->orWhere('s.full_name', 'like', "%{$s}%");
            });
        }

        $rows = $q->select([
                's.student_code',
                's.full_name',
                's.class',
                's.llct_number',
                DB::raw('COALESCE(name, "") as role_name'),
                DB::raw('COALESCE(point, 0) as role_point'),
                DB::raw('COALESCE(activity_point, 0) as activity_point'),
                DB::raw('COALESCE(paid_count, 0) as paid_pioneer'),
                DB::raw('CASE WHEN COALESCE(paid_count, 0) > 0 
                            THEN (COALESCE(activity_point, 0) + COALESCE(point, 0)) 
                            ELSE 0 
                        END as total_point'),
            ])
            ->orderByDesc('total_point')
            ->orderBy('s.class')
            ->orderBy('s.full_name')
            ->get();

        // Tạo file Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Sinh viên');

        // Header
        $sheet->fromArray([
            [
                'STT',
                'MSSV',
                'HỌ VÀ TÊN',
                'LỚP',
                'LLCT',
                'ĐOÀN PHÍ',      
                'CHỨC VỤ',
                'ĐIỂM CHỨC VỤ',
                'ĐIỂM HOẠT ĐỘNG',
                'TỔNG ĐIỂM',
            ],
        ], null, 'A1');

        $rowIndex = 2;
        $stt      = 1;
        foreach ($rows as $r) {
            $paidLabel = ((int) $r->paid_pioneer > 0) ? 'Đã đóng' : 'Chưa đóng';

            $sheet->setCellValue("A{$rowIndex}", $stt);
            $sheet->setCellValueExplicit("B{$rowIndex}", (string) $r->student_code, DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowIndex}", $r->full_name);
            $sheet->setCellValue("D{$rowIndex}", $r->class);
            $sheet->setCellValue("E{$rowIndex}", $r->llct_number??'Chưa có');
            $sheet->setCellValue("F{$rowIndex}", $paidLabel);
            $sheet->setCellValue("G{$rowIndex}", $r->role_name);
            $sheet->setCellValue("H{$rowIndex}", (int) $r->role_point);
            $sheet->setCellValue("I{$rowIndex}", (int) $r->activity_point);
            $sheet->setCellValue("J{$rowIndex}", (int) $r->total_point);

            $rowIndex++;
            $stt++;
        }

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'DanhSach_SinhVien_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = IOFactory::createWriter($spreadsheet, 'Xlsx');

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * EXPORT HOẠT ĐỘNG + BẢNG ĐIỂM DANH MỖI HOẠT ĐỘNG (Excel)
     * - Sheet1: danh sách hoạt động (lọc theo status, search, school_year, semester)
     * - Mỗi hoạt động: 1 sheet riêng danh sách điểm danh
     */
    public function exportActivities(Request $request)
    {
        $request->validate([
            'status'      => ['nullable', 'in:0,1'],
            'school_year' => ['nullable', 'integer'],
            'semester'    => ['nullable', 'integer', 'in:1,2'],
            'search'      => ['nullable', 'string', 'max:255'],
        ]);

        $schoolYear = $request->input('school_year');
        $semester   = $request->input('semester');

        $actTable = (new Activities)->getTable();
        $attTable = (new Attendances)->getTable();
        $stuTable = (new Students)->getTable();

        $q = DB::table($actTable . ' as a')
            ->leftJoin($attTable . ' as at', function ($join) use ($schoolYear, $semester) {
                $join->on('at.activity_id', '=', 'a.id')
                    ->whereNull('at.deleted_at')
                    ->where('at.status', 1);

                if (!empty($schoolYear)) {
                    $join->where('at.school_year', (int) $schoolYear);
                }
                if (!empty($semester)) {
                    $join->where('at.semester', (int) $semester);
                }
            })
            ->whereNull('a.deleted_at');

        if ($request->filled('status')) {
            $q->where('a.status', (int) $request->status);
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(function ($x) use ($s) {
                $x->where('a.activity_name', 'like', "%{$s}%")
                    ->orWhere('a.description', 'like', "%{$s}%");
            });
        }
        if (!empty($schoolYear)) {
            $q->where('a.school_year', (int) $schoolYear);
        }
        if (!empty($semester)) {
            $q->where('a.semester', (int) $semester);
        }
        $activities = $q->groupBy(
                'a.id',
                'a.activity_name',
                'a.description',
                'a.point',
                'a.status',
                'a.school_year',
                'a.semester',
                'a.created_at'
            )
            ->select([
                'a.id',
                'a.activity_name',
                'a.description',
                'a.point',
                'a.status',
                'a.school_year',
                'a.semester',
                'a.created_at',
            ])
            ->orderByDesc('a.created_at')
            ->get();

        // Tạo file Excel
        $spreadsheet = new Spreadsheet();
        $sheetMain = $spreadsheet->getActiveSheet();
        $sheetMain->setTitle('Hoạt động');

        // Header sheet Hoạt động
        $sheetMain->fromArray([
            [
                'STT',
                'TÊN HOẠT ĐỘNG',
                'MÔ TẢ',
                'ĐIỂM',
                'NĂM HỌC',
                'HỌC KỲ',
                'TRẠNG THÁI',
                'NGÀY TẠO',
            ],
        ], null, 'A1');

        $rowIndex = 2;
        $stt      = 1;

        foreach ($activities as $act) {
            $sheetMain->setCellValue("A{$rowIndex}", $stt);
            $sheetMain->setCellValue("B{$rowIndex}", $act->activity_name);
            $sheetMain->setCellValue("C{$rowIndex}", $act->description);
            $sheetMain->setCellValue("D{$rowIndex}", (int) $act->point);
            $sheetMain->setCellValue("E{$rowIndex}", $act->school_year);
            $sheetMain->setCellValue("F{$rowIndex}", $act->semester);
            $sheetMain->setCellValue("G{$rowIndex}", $act->status ? 'Hoạt động' : 'Tạm ẩn');
            $sheetMain->setCellValue("H{$rowIndex}", optional($act->created_at)->format('Y-m-d H:i:s'));

            $rowIndex++;
            $stt++;
        }

        foreach (range('A', 'H') as $col) {
            $sheetMain->getColumnDimension($col)->setAutoSize(true);
        }

        // Tạo sheet điểm danh cho từng hoạt động
        $sheetIndex = 1;
        foreach ($activities as $act) {
            $sheet = $spreadsheet->createSheet($sheetIndex++);

            // Tên sheet ngắn gọn, tránh lỗi ký tự đặc biệt
            $rawTitle = mb_substr($act->activity_name, 0, 20);
            $safeTitle = preg_replace('/[\\\\\\/\\*\\?\\[\\]]+/', ' ', $rawTitle);
            if ($safeTitle === '' || $safeTitle === null) {
                $safeTitle = 'HoatDong_' . $act->id;
            }
            // tránh trùng tên sheet
            $sheet->setTitle(mb_substr($safeTitle . '_' . $act->id, 0, 31));

            // Header
            $sheet->fromArray([
                [
                    'STT',
                    'MSSV',
                    'HỌ VÀ TÊN',
                    'LỚP',
                    'ĐỊA ĐIỂM',
                    'TRẠNG THÁI',
                    'THỜI GIAN',
                    'NĂM HỌC',
                    'HỌC KỲ',
                ],
            ], null, 'A1');

            // Lấy danh sách điểm danh cho hoạt động này
            $attQ = DB::table($attTable . ' as at')
                ->leftJoin($stuTable . ' as s', 's.student_code', '=', 'at.student_code')
                ->whereNull('at.deleted_at')
                ->where('at.activity_id', $act->id);

            if (!empty($schoolYear)) {
                $attQ->where('at.school_year', (int) $schoolYear);
            }
            if (!empty($semester)) {
                $attQ->where('at.semester', (int) $semester);
            }

            $attRows = $attQ->select([
                    'at.student_code',
                    's.full_name',
                    's.class',
                    'at.location',
                    'at.status',
                    'at.created_at',
                    'at.school_year',
                    'at.semester',
                ])
                ->orderBy('at.created_at')
                ->get();

            $rIndex = 2;
            $stt2   = 1;
            foreach ($attRows as $r) {
                $sheet->setCellValue("A{$rIndex}", $stt2);
                $sheet->setCellValueExplicit("B{$rIndex}", (string) $r->student_code, DataType::TYPE_STRING);
                $sheet->setCellValue("C{$rIndex}", $r->full_name);
                $sheet->setCellValue("D{$rIndex}", $r->class);
                $sheet->setCellValue("E{$rIndex}", $r->location);
                $sheet->setCellValue("F{$rIndex}", $r->status ? 'Đạt' : 'Không đạt');
                $sheet->setCellValue("G{$rIndex}", optional($r->created_at)->format('Y-m-d H:i:s'));
                $sheet->setCellValue("H{$rIndex}", $r->school_year);
                $sheet->setCellValue("I{$rIndex}", $r->semester);

                $rIndex++;
                $stt2++;
            }

            foreach (range('A', 'I') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        $fileName = 'HoatDong_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = IOFactory::createWriter($spreadsheet, 'Xlsx');

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * EXPORT ĐIỂM DANH (Excel)
     * - Lọc theo: khóa, lớp, search (MSSV/tên), năm học, học kỳ, hoạt động
     */
    public function exportAttendances(Request $request)
    {
        $request->validate([
            'khoa'        => ['nullable', 'string', 'size:2'],
            'class'       => ['nullable', 'string', 'max:50'],
            'search'      => ['nullable', 'string', 'max:255'],
            'school_year' => ['nullable', 'integer'],
            'semester'    => ['nullable', 'integer', 'in:1,2'],
            'activity_id' => ['nullable', 'integer'],
        ]);

        $schoolYear = $request->input('school_year');
        $semester   = $request->input('semester');

        $attTable = (new Attendances)->getTable();
        $stuTable = (new Students)->getTable();
        $actTable = (new Activities)->getTable();

        $q = DB::table($attTable . ' as at')
            ->leftJoin($stuTable . ' as s', 's.student_code', '=', 'at.student_code')
            ->leftJoin($actTable . ' as a', 'a.id', '=', 'at.activity_id')
            ->whereNull('at.deleted_at');

        if (!empty($schoolYear)) {
            $q->where('at.school_year', (int) $schoolYear);
        }
        if (!empty($semester)) {
            $q->where('at.semester', (int) $semester);
        }
        if ($request->filled('activity_id')) {
            $q->where('at.activity_id', (int) $request->activity_id);
        }
        if ($request->filled('khoa')) {
            $q->whereRaw('SUBSTRING(s.student_code,3,2) = ?', [$request->khoa]);
        }
        if ($request->filled('class')) {
            $q->where('s.class', 'like', '%' . $request->class . '%');
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(function ($x) use ($s) {
                $x->where('s.student_code', 'like', "%{$s}%")
                    ->orWhere('s.full_name', 'like', "%{$s}%");
            });
        }

        $rows = $q->select([
                'at.student_code',
                's.full_name',
                's.class',
                'a.activity_name',
                'a.point',
                'at.location',
                'at.status',
                'at.created_at',
                'at.school_year',
                'at.semester',
            ])
            ->orderByDesc('at.created_at')
            ->get();
        // Tạo Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('DiemDanh');

        $sheet->fromArray([
            [
                'STT',
                'MSSV',
                'HỌ VÀ TÊN',
                'LỚP',
                'HOẠT ĐỘNG',
                'ĐIỂM HOẠT ĐỘNG',
                'ĐỊA ĐIỂM',
                'TRẠNG THÁI',
                'THỜI GIAN',
                'NĂM HỌC',
                'HỌC KỲ',
            ],
        ], null, 'A1');

        $rowIndex = 2;
        $stt      = 1;
        foreach ($rows as $r) {
            $sheet->setCellValue("A{$rowIndex}", $stt);
            $sheet->setCellValueExplicit("B{$rowIndex}", (string) $r->student_code, DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowIndex}", $r->full_name);
            $sheet->setCellValue("D{$rowIndex}", $r->class);
            $sheet->setCellValue("E{$rowIndex}", $r->activity_name);
            $sheet->setCellValue("F{$rowIndex}", (int) $r->point);
            $sheet->setCellValue("G{$rowIndex}", $r->location);
            $sheet->setCellValue("H{$rowIndex}", $r->status ? 'Đạt' : 'Không đạt');
            $sheet->setCellValue("I{$rowIndex}", $r->created_at);
            $sheet->setCellValue("J{$rowIndex}", $r->school_year);
            $sheet->setCellValue("K{$rowIndex}", $r->semester);

            $rowIndex++;
            $stt++;
        }

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'DiemDanh_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = IOFactory::createWriter($spreadsheet, 'Xlsx');

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function emptyTrash(Request $request)
    {
        $request->validate([
            'modules'   => ['required', 'array'],
            'modules.*' => ['in:students,activities,attendances,notifications,contacts,socials,users,menus,pioneer_dues,roles,student_roles'],
        ]);

        $map = [
            'students'      => Students::class,
            'activities'    => Activities::class,
            'attendances'   => Attendances::class,
            'notifications' => Notifications::class,
            'contacts'      => Contacts::class,
            'socials'       => Socials::class,
            'users'         => Users::class,
            'menus'         => Menus::class,
            'pioneer_dues'  => PioneerDue::class,
            'roles'         => Roles::class,
            'student_roles' => StudentRoles::class,
        ];

        $total = 0;
        DB::transaction(function () use ($request, $map, &$total) {
            foreach ($request->modules as $key) {
                if (!isset($map[$key])) continue;

                $model = $map[$key];

                if (method_exists($model, 'onlyTrashed')) {
                    $q = $model::onlyTrashed();
                    $count = $q->count();
                    if ($count > 0) {
                        $q->forceDelete();
                        $total += $count;
                    }
                }
            }
        });

        return back()->with('success', "Đã xoá vĩnh viễn {$total} bản ghi trong thùng rác đã chọn.");
    }

    public function backup(Request $request)
    {
        $request->validate([
            'tables'   => ['required', 'array'],
            'tables.*' => ['in:students,activities,attendances,notifications,contacts,social_icons,socials,users,menus,config,pioneer_dues,roles,student_roles,setting'],
        ]);

        $data = [];
        foreach ($request->tables as $t) {
            $data[$t] = DB::table($t)->get()->map(function ($r) {
                return (array)$r;
            })->toArray();
        }

        $payload = json_encode([
            'generated_at' => now()->toDateTimeString(),
            'tables'       => $data,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return Response::streamDownload(function () use ($payload) {
            echo $payload;
        }, 'backup_' . now()->format('Ymd_His') . '.json', [
            'Content-Type' => 'application/json; charset=UTF-8'
        ]);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimetypes:application/json,text/plain', 'max:20480'],
            'mode' => ['required', 'in:append,replace'],
        ]);

        $json = json_decode(file_get_contents($request->file('file')->getRealPath()), true);
        if (!$json || !isset($json['tables']) || !is_array($json['tables'])) {
            return back()->with('error', 'File JSON không hợp lệ!');
        }

        $tables = $json['tables'];

        $order = [
            'config',
            'setting',
            'social_icons',
            'roles',
            'users',
            'activities',
            'students',
            'notifications',
            'contacts',
            'menus',
            'socials',
            'attendances',
            'pioneer_dues',
            'student_roles',
        ];

        DB::beginTransaction();
        try {
            foreach ($order as $t) {
                if (!array_key_exists($t, $tables)) continue;

                if ($request->mode === 'replace') {
                    DB::table($t)->delete();
                }

                $rows = $tables[$t];
                if (!is_array($rows) || empty($rows)) continue;

                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table($t)->insert($chunk);
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Khôi phục thất bại: ' . $e->getMessage());
        }

        return back()->with('success', 'Khôi phục dữ liệu thành công!');
    }

    public function syncLLCT(Request $request)
    {
        try {
            Artisan::call('sync:llct');
            return back()->with('success', 'Đồng bộ LLCT thành công!');
        } catch (\Throwable $e) {
            return back()->with('error', 'Lỗi đồng bộ LLCT: ' . $e->getMessage());
        }
    }
}
