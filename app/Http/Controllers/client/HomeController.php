<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Activities;
use App\Models\Attendances;
use App\Models\Config;
use App\Models\Contacts;
use App\Models\Notifications; // Đã thêm Model Notifications
use App\Models\PioneerDue;
use App\Models\Students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Trang chủ: Hiển thị Hero, Thông báo, Hoạt động
     */
    public function index()
    {
        // 1. Lấy 5 thông báo mới nhất đang hoạt động (status = 1)
        $notifications = Notifications::where('status', 1)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // 2. Lấy danh sách hoạt động
        // Logic: Lấy 7 hoạt động mới nhất
        $allActivities = Activities::where('status', 1)
            ->orderByDesc('created_at')
            ->take(7)
            ->get();

        // Tách 3 hoạt động mới nhất làm "Đang diễn ra" (Live)
        $liveActivities = $allActivities->take(3);

        // Các hoạt động còn lại đưa vào nhóm "Khác/Sắp tới"
        $otherActivities = $allActivities->skip(3);

        return view('client.home', compact('notifications', 'liveActivities', 'otherActivities'));
    }

    /**
     * Xem chi tiết một thông báo
     */
    public function notificationShow($id)
    {
        $notification = Notifications::where('status', 1)->findOrFail($id);
        
        // Bạn nhớ tạo view này: resources/views/client/notification-detail.blade.php
        return view('client.notification-detail', compact('notification')); 
    }

    /**
     * Trang tra cứu sinh viên
     */
    public function find(Request $request)
    {
        $code        = trim((string) $request->query('code', ''));
        $student     = null;
        $attendances = collect();
        $error       = null;
        $warning     = null;

        if ($code === '') {
            return view('client.find');
        }

        if (!preg_match('/^\d{10}$/', $code)) {
            return redirect()
                ->route('find')
                ->with('error', 'Vui lòng nhập đúng định dạng MSSV gồm 10 chữ số.');
        }

        // Kiểm tra mã khoa (Giữ nguyên logic cũ)
        $industry    = substr($code, 4, 2);
        $allowedCNTT = ['11', '22', '35'];
        if (!in_array($industry, $allowedCNTT, true)) {
            return redirect()
                ->route('find')
                ->with('warning', 'Tính năng chỉ dành cho sinh viên khoa Công Nghệ Thông Tin.');
        }

        $student = Students::with([
            'student_roles.role',
        ])->where('student_code', $code)->first();

        if (!$student) {
            return redirect()
                ->route('find')
                ->with('error', 'Không tìm thấy sinh viên. Nếu bạn chắc chắn thông tin đúng, vui lòng liên hệ ban quản trị để bổ sung dữ liệu.');
        }

        $config = Config::first();
        $school_year = $config->school_year;
        $semester = $config->semester;

        $pioneerDue = PioneerDue::where('student_code', $student->student_code)
            ->where('school_year', $school_year)
            ->first();

        $attendances = $student->attendance()
            ->with('activity')
            ->where('school_year', $school_year)
            ->where('semester', $semester)
            ->where('status', 1)
            ->orderByDesc('created_at')
            ->get();

        if ($attendances->isEmpty()) {
            $warning = 'Sinh viên chưa có hoạt động nào được ghi nhận.';
        }

        return view('client.find', compact('code', 'student', 'attendances', 'error', 'warning', 'pioneerDue'));
    }

    /**
     * Trang điểm danh
     */
    public function attendance(Request $request)
    {
        $code         = trim((string) $request->get('code', ''));
        $student      = null;
        $activities   = Activities::where('status', 1)
                            ->orderBy('activity_name')
                            ->select('id', 'activity_name')
                            ->where('type', 'add') // Chỉ lấy hoạt động loại cộng điểm
                            ->get();

        if ($code !== '') {
            if (!preg_match('/^\d{1,10}$/', $code)) {
                return back()->withInput()->with('error', 'Mã số sinh viên chỉ gồm các chữ số.');
            } else {
                $len = strlen($code);

                if ($len >= 6) {
                    if (!$this->isCNTT($code)) {
                        return back()->withInput()->with('warning', 'Chức năng chỉ dành cho sinh viên khoa Công Nghệ Thông Tin.');
                    } elseif ($len < 10) {
                        return back()->withInput()->with('warning', 'Vui lòng nhập đủ 10 ký tự của MSSV.');
                    }
                }

                if ($len === 10 && $this->isCNTT($code)) {
                    $student = Students::with([
                        'student_roles' => fn($qr) => $qr->where('status', 1)->with('role:id,name'),
                    ])->where('student_code', $code)->first();

                    if (!$student) {
                        return redirect()->route('attendance')->with('error', 'Không tìm thấy sinh viên.');
                    }
                }
            }
        }
        return view('client.attendance', compact('code', 'student', 'activities'));
    }

    /**
     * Xử lý lưu điểm danh
     */
    public function attendanceStore(Request $request)
    {
        $studentCode       = trim((string) $request->student_code);
        $activityId        = (int) $request->activity_id;
        $location          = (string) $request->location;
        $distance          = $request->distance;
        $deviceFingerprint = (string) $request->input('device_fingerprint', '');

        if (!$this->isCNTT($studentCode)) {
            return back()->withInput()->with('error', 'Chức năng chỉ dành cho sinh viên khoa Công Nghệ Thông Tin.');
        }

        $student = Students::where('student_code', $studentCode)->first();
        if (!$student) {
            return back()->withInput()->with('error', 'Không tìm thấy sinh viên.');
        }

        $activity = Activities::where('id', $activityId)->where('status', 1)->first();
        if (!$activity) {
            return back()->withInput()->with('error', 'Hoạt động hiện không khả dụng.');
        }

        if($activity->is_attendance == 0){
            return back()->withInput()->with('error', 'Hoạt động này không cho phép tự điểm danh.');
        }

        $exists = Attendances::where('student_code', $studentCode)
            ->where('activity_id', $activityId)
            ->exists();
        if ($exists) {
            return back()->withInput()->with('error', 'Bạn đã điểm danh hoạt động này trước đó.');
        }

        if (trim($location) === '') {
            return back()->withInput()->with('error', 'Vui lòng cho phép truy cập vị trí để điểm danh.');
        }

        if (!is_numeric($distance)) {
            return back()->withInput()->with('error', 'Không lấy được khoảng cách tới trường. Vui lòng thử lại sau.');
        }

        $distance = (float) $distance;
        // Kiểm tra khoảng cách (ví dụ > 1km thì chặn)
        if ($distance > 1) {
            return back()->withInput()->with('error', 'Khoảng cách bạn tới trường quá xa. Không thể điểm danh!');
        }

        if ($deviceFingerprint === '') {
            return back()->withInput()->with('error', 'Không xác định được thiết bị. Bạn không thể điểm danh bằng thiết bị này.');
        }

        // Kiểm tra thiết bị trùng lặp
        $deviceUsageCount = Attendances::where('activity_id', $activityId)
            ->where('device_fingerprint', $deviceFingerprint)
            ->distinct('student_code')
            ->count('student_code');

        if ($deviceUsageCount >= 1) {
            return back()->withInput()->with('error', 'Thiết bị này đã được sử dụng để điểm danh cho bạn khác. Vui lòng dùng thiết bị cá nhân.');
        }

        $config       = Config::first();
        $school_year  = $config->school_year;
        $semester     = $config->semester;
        $ipAddress    = $request->ip();
        $userAgent    = (string) $request->header('User-Agent');

        DB::transaction(function () use (
            $studentCode,
            $activityId,
            $location,
            $school_year,
            $semester,
            $deviceFingerprint,
            $ipAddress,
            $userAgent,
            $distance             
        ) {
            $att                     = new Attendances();
            $att->student_code       = $studentCode;
            $att->activity_id        = $activityId;
            $att->location           = $location;
            $att->school_year        = $school_year;
            $att->semester           = $semester;
            // Nếu khoảng cách < 0.1km (100m) thì status = 1 (duyệt), ngược lại pending
            // Logic cũ của bạn là > 0.1 ? 0 : 1. Tùy bạn chỉnh số này.
            $att->status             = $distance > 0.1 ? 0 : 1; 
            $att->device_fingerprint = $deviceFingerprint;
            $att->ip_address         = $ipAddress;
            $att->user_agent         = $userAgent;
            $att->save();
        });

        return redirect()->route('attendance', ['code' => $studentCode])
            ->with('success', 'Điểm danh thành công!');
    }

    /**
     * Helper: Kiểm tra phải sinh viên CNTT không
     */
    private function isCNTT(string $code): bool
    {
        if (strlen($code) < 6) {
            return true;
        }
        $industry = substr($code, 4, 2);
        return in_array($industry, ['11', '22', '35'], true);
    }

    /**
     * Xử lý gửi liên hệ
     */
    public function contactStore(Request $request)
    {
        // Có thể thêm validate tại đây nếu cần
        DB::transaction(function () use ($request) {
            $contact = new Contacts();
            $contact->full_name = $request->full_name;
            $contact->email = $request->email;
            $contact->phone = $request->phone;
            $contact->message = $request->message;
            $contact->status = 0; // Chưa xử lý
            $contact->save();
        });
        
        return redirect()->route('index')
            ->with('success', 'Gửi liên hệ thành công! Chúng tôi sẽ phản hồi sớm nhất.');
    }
}