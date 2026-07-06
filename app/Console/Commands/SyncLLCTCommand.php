<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncLLCTCommand extends Command
{
    protected $signature = 'sync:llct';
    protected $description = 'Đồng bộ dữ liệu LLCT từ Google Sheet';

    public function handle()
    {
        $url = env('SHEET_LLCT_CSV_URL');
        if (!$url) {
            $this->error('❌ Thiếu biến SHEET_LLCT_CSV_URL trong .env');
            return Command::FAILURE;
        }

        $csv = @file_get_contents($url);
        if (!$csv) {
            $this->error('❌ Không thể tải dữ liệu từ Google Sheet.');
            return Command::FAILURE;
        }

        $rows = array_map('str_getcsv', explode("\n", trim($csv)));
        $headers = array_map('trim', $rows[0] ?? []);
        $dataRows = array_slice($rows, 1);

        $count = 0;
        foreach ($dataRows as $row) {
            if (count($row) < 7) continue;

            [$stt, $mssv, $ho, $ten, $lop, $khoa, $trangthai] = $row;

            $mssv = trim($mssv);
            if (!$mssv) continue;

            $llct_number = null;
            if (!preg_match('/chưa/i', $trangthai ?? '')) {
                $llct_number = trim($trangthai);
            }

            $updated = DB::table('students')
                ->where('student_code', $mssv)
                ->update(['llct_number' => $llct_number]);

            if ($updated) $count++;
        }

        $this->info("✅ Đã cập nhật LLCT cho {$count} sinh viên.");
        return Command::SUCCESS;
    }
}
