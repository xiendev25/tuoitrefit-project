<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePioneerDueController;
use App\Models\Config;
use App\Models\PioneerDue;
use App\Models\Setting;
use App\Models\Students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

// PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PioneerDueController extends Controller
{
    public function index(Request $request)
    {
        $q = PioneerDue::query()->with(['student']);

        $years = PioneerDue::query()->select('school_year')->distinct()->orderByDesc('school_year')->pluck('school_year')->toArray();

        if ($request->filled('year') && preg_match('/^\d{4}$/', (string)$request->year)) {
            $q->where('school_year', (int)$request->year);
        }

        if ($request->filled('status') && in_array((string)$request->status, ['0', '1'], true)) {
            $q->where('status', (int)$request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(function ($x) use ($s) {
                $x->where('student_code', 'like', "%{$s}%")
                    ->orWhereHas('student', function ($xs) use ($s) {
                        $xs->where('full_name', 'like', "%{$s}%");
                    });
            });
        }

        $dues = $q->orderByDesc('school_year')->orderBy('student_code')
            ->paginate(50)
            ->appends($request->query());

        return view('admin.pioneer_due.index', compact('dues', 'years'));
    }

    public function create()
    {
        $config = Config::find(1)
            ->select("youth_union_fee", "student_association_fee", "youth_project_fee")->first();

        $currentYear = (int) date('Y');
        return view('admin.pioneer_due.create', compact('currentYear', 'config'));
    }
    public function store(StorePioneerDueController $request)
    {
        $student = Students::where('student_code', $request->student_code)->first();
        if (!$student) {
            return back()->withInput()->with('error', 'Không tìm thấy sinh viên với MSSV đã nhập.');
        }

        $exists = PioneerDue::where('student_code', $request->student_code)
            ->where('school_year', (int)$request->year)
            ->exists();
        if ($exists) {
            return back()->withInput()->with('error', 'Đã tồn tại bản ghi đoàn phí cho MSSV và năm này.');
        }

        $config = Config::find(1)
            ->select("youth_union_fee", "student_association_fee", "youth_project_fee")->first();

        $dp   = $request->boolean('dp');
        $hp   = $request->boolean('hp');
        $pctn = $request->boolean('pctn');

        $amount = ($dp ? $config->youth_union_fee : 0) + ($hp ? $config->student_association_fee : 0) + ($pctn ? $config->youth_project_fee : 0);
        $status = ($dp && $hp && $pctn) ? 1 : 0;

        $due = new PioneerDue();
        $due->student_code = $request->student_code;
        $due->school_year = (int)$request->year;
        $due->amount = $amount;
        $due->note = $request->note ?: null;
        $due->status = $status;
        $due->created_at = now();
        $due->created_by = Auth::id() ?? 0;
        $due->save();

        return redirect()->route('admin.pioneerDue.index')->with('success', 'Thêm đoàn phí thành công!');
    }

    public function edit(string $id)
    {
        $due = PioneerDue::with('student')->find($id);
        if (!$due) {
            return redirect()->route('admin.pioneerDue.index')->with('error', 'Bản ghi không tồn tại!');
        }

        $amount = (int) $due->amount;
        $dp = $hp = $pctn = false;
        $config = Config::find(1)
            ->select("youth_union_fee", "student_association_fee", "youth_project_fee")->first();
        $map = [
            0     => [false, false, false],
            $config->youth_project_fee  => [false, false, true],
            $config->student_association_fee => [false, true,  false],
            $config->student_association_fee + $config->youth_project_fee => [false, true,  true],
            $config->youth_union_fee => [true,  false, false],
            $config->youth_union_fee + $config->youth_project_fee => [true,  false, true],
            $config->youth_union_fee + $config->student_association_fee => [true,  true,  false],
            $config->youth_union_fee + $config->student_association_fee + $config->youth_project_fee => [true,  true,  true],
        ];
        if (array_key_exists($amount, $map)) {
            [$dp, $hp, $pctn] = $map[$amount];
        } else {
            $dp = $hp = $pctn = false;
        }

        return view('admin.pioneer_due.edit', compact('due', 'dp', 'hp', 'pctn', 'setting'));
    }

    public function update(StorePioneerDueController $request, string $id)
    {
        $due = PioneerDue::find($id);
        if (!$due) {
            return redirect()->route('admin.pioneerDue.index')->with('error', 'Bản ghi không tồn tại!');
        }

        $student = Students::where('student_code', $request->student_code)->first();
        if (!$student) {
            return back()->withInput()->with('error', 'Không tìm thấy sinh viên với MSSV đã nhập.');
        }

        $dup = PioneerDue::where('student_code', $request->student_code)
            ->where('year', (int)$request->year)
            ->where('id', '<>', $due->id)
            ->exists();
        if ($dup) {
            return back()->withInput()->with('error', 'Đã tồn tại đoàn phí cùng MSSV & Năm.');
        }

        $config = Config::find(1)
            ->select("youth_union_fee", "student_association_fee", "youth_project_fee")->first();
        $dp   = $request->boolean('dp');
        $hp   = $request->boolean('hp');
        $pctn = $request->boolean('pctn');

        $amount = ($dp ? $config->youth_union_fee : 0) + ($hp ? $config->student_association_fee : 0) + ($pctn ? $config->youth_project_fee : 0);
        $status = ($dp && $hp && $pctn) ? 1 : 0;

        $due->student_code = $request->student_code;
        $due->year = (int)$request->year;
        $due->amount = $amount;
        $due->note = $request->note ?: null;
        $due->status = $status;
        $due->updated_at = now();
        $due->updated_by = Auth::id() ?? 0;
        $due->save();

        return redirect()->route('admin.pioneerDue.index')->with('success', 'Cập nhật đoàn phí thành công!');
    }


    /**
     * Xóa mềm
     */
    public function delete(string $id)
    {
        $due = PioneerDue::find($id);
        if (!$due) {
            return redirect()->route('admin.pioneerDue.index')->with('error', 'Bản ghi không tồn tại!');
        }
        $due->deleted_by = Auth::id();
        $due->save();
        $due->delete();

        return redirect()->route('admin.pioneerDue.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    /**
     * Thùng rác
     */
    public function trash()
    {
        $dues = PioneerDue::onlyTrashed()
            ->with('student')
            ->orderByDesc('deleted_at')
            ->paginate(50);

        return view('admin.pioneer_due.trash', compact('dues'));
    }

    /**
     * Khôi phục
     */
    public function restore(string $id)
    {
        $due = PioneerDue::onlyTrashed()->find($id);
        if (!$due) {
            return redirect()->route('admin.pioneerDue.trash')->with('error', 'Bản ghi không tồn tại trong thùng rác!');
        }
        $due->restore();
        return redirect()->route('admin.pioneerDue.trash')->with('success', 'Khôi phục thành công!');
    }

    /**
     * Xóa vĩnh viễn
     */
    public function destroy(string $id)
    {
        $due = PioneerDue::onlyTrashed()->find($id);
        if (!$due) {
            return redirect()->route('admin.pioneerDue.trash')->with('error', 'Bản ghi không tồn tại trong thùng rác!');
        }
        $due->forceDelete();
        return redirect()->route('admin.pioneerDue.trash')->with('success', 'Xóa vĩnh viễn thành công!');
    }

    /**
     * Form import
     */
    public function importForm()
    {
        // có thể truyền thêm $duesCount nếu muốn hiển thị thống kê
        $duesCount = PioneerDue::count();
        return view('admin.pioneer_due.import', compact('duesCount'));
    }

    /**
     * Tải file mẫu
     */
    public function importTemplate()
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Mẫu nhập đoàn phí');

    $sheet->fromArray([[
        'STT',
        'MSSV',
        'HỌ VÀ TÊN',
        'ĐOÀN PHÍ',
        'HỘI PHÍ',
        'PHÍ CÔNG TRÌNH THANH NIÊN',
        'GHI CHÚ',
    ]], null, 'A1');

    $sheet->fromArray([
        [1, '2123110001', 'Nguyễn Văn A', 'x', 'x', 'x', ''],
        [2, '2123110002', 'Trần Thị B',  '',  'x',  '',  'Chưa đóng: ĐP, PTCN'],
    ], null, 'A2');

    $fileName = 'Mau_Nhap_DoanPhi.xlsx';

    // 👉 Lưu trực tiếp vào public_html/imports/pioneer_dues
    $destinationPath = base_path('../tuoitrefot.io.vn/public_html/imports/pioneer_dues');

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
        'year' => ['required', 'integer', 'digits:4'],
        'file' => ['required', 'mimes:xlsx,xls']
    ], [
        'year.required' => 'Vui lòng chọn năm.',
        'file.required' => 'Vui lòng chọn tệp Excel.',
        'file.mimes'    => 'Chỉ chấp nhận file Excel (.xlsx, .xls).',
    ]);

    $year = (int)$request->year;

    // 👉 Thư mục thực tế trong public_html
    $uploadDir = base_path('../tuoitrefot.io.vn/public_html/imports/pioneer_dues');
    if (!File::exists($uploadDir)) {
        File::makeDirectory($uploadDir, 0755, true);
    }

    // Upload file Excel bằng move()
    $file     = $request->file('file');
    $filename = 'pioneer_due_import_' . time() . '.' . $file->getClientOriginalExtension();
    $filePath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
    $file->move($uploadDir, $filename);

    try {
        $spreadsheet = IOFactory::load($filePath);
        $sheet       = $spreadsheet->getActiveSheet();
        $rows        = $sheet->toArray(null, true, true, true);

        $errors   = [];
        $imported = 0;
        $updated  = 0;
        $skipped  = 0;

        $expected = [
            'A' => 'STT',
            'B' => 'MSSV',
            'C' => 'HỌ VÀ TÊN',
            'D' => 'ĐOÀN PHÍ',
            'E' => 'HỘI PHÍ',
            'F' => 'PHÍ CÔNG TRÌNH THANH NIÊN',
            'G' => 'GHI CHÚ',
        ];

        // Kiểm tra header
        foreach ($expected as $col => $title) {
            if (trim(strtoupper($rows[1][$col] ?? '')) !== $title) {
                File::delete($filePath);
                return back()->with('error', 'Cấu trúc file Excel không hợp lệ. Vui lòng tải mẫu đúng định dạng.');
            }
        }

        $isChecked = function ($val) {
            if ($val != null && $val !== '') {
                $s = trim(mb_strtolower((string)$val, 'UTF-8'));
                if ($s === 'x') return true;
            }
            return false;
        };

        $config = Config::select("youth_union_fee", "student_association_fee", "youth_project_fee")->first();

        foreach ($rows as $index => $row) {
            if ($index === 1) continue; // bỏ dòng tiêu đề

            $mssv = trim((string)($row['B'] ?? ''));
            if ($mssv === '' || !preg_match('/^\d{10}$/', $mssv)) {
                $skipped++;
                $errors[] = "Dòng {$index}: MSSV rỗng/không hợp lệ.";
                continue;
            }

            $student = Students::where('student_code', $mssv)->first();
            if (!$student) {
                $skipped++;
                $errors[] = "Dòng {$index} ({$mssv}): Không tìm thấy sinh viên trong hệ thống.";
                continue;
            }

            $dp   = $isChecked($row['D'] ?? null);
            $hp   = $isChecked($row['E'] ?? null);
            $pctn = $isChecked($row['F'] ?? null);

            $amount = ($dp ? $config->youth_union_fee : 0)
                    + ($hp ? $config->student_association_fee : 0)
                    + ($pctn ? $config->youth_project_fee : 0);

            $status = ($dp && $hp && $pctn) ? 1 : 0;

            // 🔧 FIX: ghi chú đúng cột G (không phải I)
            $note = trim((string)($row['G'] ?? '')) ?: null;

            try {
                $existing = PioneerDue::where('student_code', $mssv)
                    ->where('school_year', $year)
                    ->first();

                if ($existing) {
                    $existing->amount      = $amount;
                    $existing->note        = $note;
                    $existing->status      = $status;
                    $existing->updated_at  = now();
                    $existing->updated_by  = Auth::id() ?? 0;
                    $existing->save();
                    $updated++;
                } else {
                    $due               = new PioneerDue();
                    $due->student_code = $mssv;
                    $due->school_year  = $year;
                    $due->amount       = $amount;
                    $due->note         = $note;
                    $due->status       = $status;
                    $due->created_at   = now();
                    $due->created_by   = Auth::id() ?? 0;
                    $due->save();
                    $imported++;
                }
            } catch (Throwable $e) {
                $skipped++;
                $errors[] = "Dòng {$index} ({$mssv}): Lỗi khi lưu dữ liệu ({$e->getMessage()})";
            }
        }

        // Xoá file Excel sau khi xử lý xong
        File::delete($filePath);

        $message = "Import xong. Thêm mới: {$imported}, Cập nhật: {$updated}, Bỏ qua: {$skipped}.";

        if (count($errors) > 0) {
            $errorName = 'import_errors_' . time() . '.txt';
            $errorPath = $uploadDir . DIRECTORY_SEPARATOR . $errorName;

            File::put($errorPath, "DANH SÁCH KHÔNG NHẬP ĐƯỢC\n\n" . implode("\n", $errors));

            // File nằm trong public_html → truy cập được qua URL
            $errorFile = asset('imports/pioneer_dues/' . $errorName);

            return back()
                ->with('warning', $message)
                ->with('errorFile', $errorFile);
        }

        return redirect()->route('admin.pioneerDue.index')->with('success', $message);
    } catch (Throwable $e) {
        File::delete($filePath);
        return back()->with('error', 'Không thể đọc file Excel. Vui lòng kiểm tra lại.');
    }
}

}
