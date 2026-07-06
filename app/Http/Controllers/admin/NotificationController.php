<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Models\Notifications;
use App\Models\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notifications::query();

        $config = Config::first();
        $school_year = $config->school_year;
        $semester = $config->semester;

        // Lọc trạng thái
        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int)$request->status);
        }

        // Tìm kiếm theo tiêu đề / nội dung / link
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('content', 'like', "%{$s}%")
                    ->orWhere('link', 'like', "%{$s}%");
            });
        }

        $notifications = $query->orderByDesc('created_at')->where('semester', $semester)->where('school_year', $school_year)->paginate(50)->appends($request->query());

        return view('admin.notification.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notification.create');
    }

    public function store(StoreNotificationRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $config = Config::first();
            $school_year = $config->school_year;
            $semester = $config->semester;

            $notification = new Notifications();
            $notification->title      = $request->title;
            $notification->content    = $request->content;
            $notification->link       = $request->link;
            $notification->school_year = $school_year;
            $notification->semester = $semester;
            $notification->status     = (bool)$request->status;
            $notification->created_by = Auth::id() ?? 0;
            $notification->save();

            return redirect()
                ->route('admin.notification.index')
                ->with('success', 'Thêm thông báo thành công!');
        });
    }

    public function show(string $id)
    {
        $notification = Notifications::find($id);

        if (!$notification) {
            return redirect()
                ->route('admin.notification.index')
                ->with('error', 'Thông báo không tồn tại hoặc đã bị xoá.');
        }

        return view('admin.notification.show', compact('notification'));
    }

    public function edit(string $id)
    {
        $notification = Notifications::find($id);
        if (!$notification) {
            return redirect()
                ->route('admin.notification.index')
                ->with('error', 'Thông báo không tồn tại!');
        }

        return view('admin.notification.edit', compact('notification'));
    }

    public function update(UpdateNotificationRequest $request, string $id)
    {
        $notification = Notifications::find($id);
        if (!$notification) {
            return redirect()
                ->route('admin.notification.index')
                ->with('error', 'Thông báo không tồn tại!');
        }


        return DB::transaction(function () use ($notification, $request) {
            $config = Config::first();
            $school_year = $config->school_year;
            $semester = $config->semester;

            $notification->title      = $request->title;
            $notification->content    = $request->content;
            $notification->link       = $request->link;
            $notification->school_year = $school_year;
            $notification->semester = $semester;
            $notification->status     = (bool)$request->status;
            $notification->updated_by = Auth::id() ?? 0;
            $notification->save();

            return redirect()
                ->route('admin.notification.index')
                ->with('success', 'Cập nhật thông báo thành công!');
        });
    }

    // Chuyển vào thùng rác (soft delete)
    public function delete(string $id)
    {
        $notification = Notifications::find($id);
        if (!$notification) {
            return redirect()
                ->route('admin.notification.index')
                ->with('error', 'Thông báo không tồn tại!');
        }

        $notification->deleted_by = Auth::id() ?? 0;
        $notification->save();
        $notification->delete();

        return redirect()
            ->route('admin.notification.index')
            ->with('success', 'Đã chuyển thông báo vào thùng rác!');
    }

    public function trash()
    {
        $notifications = Notifications::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(30);

        return view('admin.notification.trash', compact('notifications'));
    }

    public function restore(string $id)
    {
        $notification = Notifications::onlyTrashed()->find($id);
        if (!$notification) {
            return redirect()
                ->route('admin.notification.trash')
                ->with('error', 'Không tìm thấy trong thùng rác!');
        }

        $notification->updated_by = Auth::id() ?? 0;
        $notification->restore();

        return redirect()
            ->route('admin.notification.trash')
            ->with('success', 'Khôi phục thông báo thành công!');
    }

    public function destroy(string $id)
    {
        $notification = Notifications::onlyTrashed()->find($id);
        if (!$notification) {
            return redirect()
                ->route('admin.notification.trash')
                ->with('error', 'Không tìm thấy trong thùng rác!');
        }

        $notification->forceDelete();

        return redirect()
            ->route('admin.notification.trash')
            ->with('success', 'Xoá vĩnh viễn thông báo thành công!');
    }
}
