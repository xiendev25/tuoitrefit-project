<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSocialRequest;
use App\Http\Requests\UpdateSocialRequest;
use App\Models\Socials;
use App\Models\SocialIcons;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SocialController extends Controller
{
    public function index(Request $request)
    {
        $query = Socials::query()->with('social_icon');

        // Lọc theo icon
        if ($request->filled('social_id') && ctype_digit((string)$request->social_id)) {
            $query->where('social_id', (int)$request->social_id);
        }

        // Lọc trạng thái
        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int)$request->status);
        }

        // Tìm kiếm theo tiêu đề / username
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%");
            });
        }

        $socials = $query
            ->orderByDesc('created_at')
            ->orderBy('title')
            ->paginate(50)
            ->appends($request->query());

        $icons = SocialIcons::orderBy('name')->get(['id', 'name']);

        return view('admin.social.index', compact('socials', 'icons'));
    }

    public function create()
    {
        $icons = SocialIcons::orderBy('name')->get(['id', 'name', 'link', 'icon']);
        return view('admin.social.create', compact('icons'));
    }

    public function store(StoreSocialRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $social = new Socials();
            $social->title      = $request->title;
            $social->social_id  = (int)$request->social_id;
            $social->username   = $request->username;
            $social->status     = (bool)$request->status;
            $social->created_by = Auth::id() ?? 0;
            $social->save();

            return redirect()
                ->route('admin.social.index')
                ->with('success', 'Thêm tài khoản social thành công!');
        });
    }

    public function edit(string $id)
    {
        $social = Socials::with('social_icon')->find($id);
        if (!$social) {
            return redirect()
                ->route('admin.social.index')
                ->with('error', 'Không tìm thấy bản ghi!');
        }

        $icons = SocialIcons::orderBy('name')->get(['id', 'name', 'link', 'icon']);

        return view('admin.social.edit', compact('social', 'icons'));
    }

    public function update(UpdateSocialRequest $request, string $id)
    {
        $social = Socials::find($id);
        if (!$social) {
            return redirect()
                ->route('admin.social.index')
                ->with('error', 'Không tìm thấy bản ghi!');
        }

        return DB::transaction(function () use ($social, $request) {
            $social->title      = $request->title;
            $social->social_id  = (int)$request->social_id;
            $social->username   = $request->username;
            $social->status     = (bool)$request->status;
            $social->updated_by = Auth::id() ?? 0;
            $social->save();

            return redirect()
                ->route('admin.social.index')
                ->with('success', 'Cập nhật tài khoản social thành công!');
        });
    }

    public function delete(string $id)
    {
        $social = Socials::find($id);
        if (!$social) {
            return redirect()
                ->route('admin.social.index')
                ->with('error', 'Không tìm thấy bản ghi!');
        }

        $social->deleted_by = Auth::id() ?? 0;
        $social->save();
        $social->delete();

        return redirect()
            ->route('admin.social.index')
            ->with('success', 'Đã chuyển tài khoản social vào thùng rác!');
    }

    public function trash()
    {
        $socials = Socials::onlyTrashed()
            ->with('social_icon')
            ->orderByDesc('deleted_at')
            ->paginate(30);

        return view('admin.social.trash', compact('socials'));
    }

    public function restore(string $id)
    {
        $social = Socials::onlyTrashed()->find($id);
        if (!$social) {
            return redirect()
                ->route('admin.social.trash')
                ->with('error', 'Không tìm thấy trong thùng rác!');
        }

        $social->updated_by = Auth::id() ?? 0;
        $social->restore();

        return redirect()
            ->route('admin.social.trash')
            ->with('success', 'Khôi phục tài khoản social thành công!');
    }

    public function destroy(string $id)
    {
        $social = Socials::onlyTrashed()->find($id);
        if (!$social) {
            return redirect()
                ->route('admin.social.trash')
                ->with('error', 'Không tìm thấy trong thùng rác!');
        }

        $social->forceDelete();

        return redirect()
            ->route('admin.social.trash')
            ->with('success', 'Xoá vĩnh viễn tài khoản social thành công!');
    }
}
