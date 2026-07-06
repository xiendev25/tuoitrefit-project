<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = Users::query();

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int)$request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $users = $query->orderByDesc('created_at')->paginate(50)->appends($request->query());
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(StoreUserRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $user = new Users();
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->password = Hash::make($request->password);
            $user->status   = (bool)$request->status;
            $user->permit   = $request->permit;
            $user->created_at = now();
            $user->created_by = Auth::id() ?? 0;
            $user->save();
            return redirect()->route('admin.user.index')->with('success', 'Thêm người dùng thành công!');
        });
    }

    public function edit(string $id)
    {
        $user = Users::find($id);
        if (!$user) return redirect()->route('admin.user.index')->with('error', 'Người dùng không tồn tại!');
        return view('admin.user.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, string $id)
    {
        $user = Users::find($id);
        if (!$user) return redirect()->route('admin.user.index')->with('error', 'Người dùng không tồn tại!');

        return DB::transaction(function () use ($request, $user) {
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->password = Hash::make($request->password);
            $user->status   = (bool)$request->status;
             $user->permit   = $request->permit;
            $user->updated_at = now();
            $user->updated_by = Auth::id() ?? 0;
            $user->save();
            return redirect()->route('admin.user.index')->with('success', 'Cập nhật người dùng thành công!');
        });
    }

    public function delete(string $id)
    {
        $user = Users::find($id);
        if (!$user) return redirect()->route('admin.user.index')->with('error', 'Người dùng không tồn tại!');
        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $users = Users::onlyTrashed()->orderByDesc('deleted_at')->paginate(30);
        return view('admin.user.trash', compact('users'));
    }

    public function restore(string $id)
    {
        $user = Users::onlyTrashed()->find($id);
        if (!$user) return redirect()->route('admin.user.trash')->with('error', 'Không tìm thấy trong thùng rác!');
        $user->restore();
        return redirect()->route('admin.user.trash')->with('success', 'Khôi phục thành công!');
    }

    public function destroy(string $id)
    {
        $user = Users::onlyTrashed()->find($id);
        if (!$user) return redirect()->route('admin.user.trash')->with('error', 'Không tìm thấy trong thùng rác!');
        $user->forceDelete();
        return redirect()->route('admin.user.trash')->with('success', 'Xoá vĩnh viễn thành công!');
    }
}
