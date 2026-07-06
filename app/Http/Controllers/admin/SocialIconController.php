<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSocialIconRequest;
use App\Http\Requests\UpdateSocialIconRequest;
use App\Models\SocialIcons;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SocialIconController extends Controller
{
    public function index(Request $request)
    {
        $query = SocialIcons::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('link', 'like', "%{$s}%")
                    ->orWhere('icon', 'like', "%{$s}%");
            });
        }

        $icons = $query->orderBy('id', 'desc')->paginate(50)->appends($request->query());
        return view('admin.social_icon.index', compact('icons'));
    }

    public function create()
    {
        return view('admin.social_icon.create');
    }

    public function store(StoreSocialIconRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $socialIcon = new SocialIcons();
            $socialIcon->name = $request->name;
            $socialIcon->link = $request->link;
            $socialIcon->icon = $request->icon;
            $socialIcon->save();
            return redirect()->route('admin.socialIcon.index')->with('success', 'Thêm Social Icon thành công!');
        });
    }

    public function edit(string $id)
    {
        $icon = SocialIcons::find($id);
        if (!$icon) {
            return redirect()->route('admin.socialIcon.index')->with('error', 'Không tìm thấy bản ghi!');
        }
        return view('admin.social_icon.edit', compact('icon'));
    }

    public function update(UpdateSocialIconRequest $request, string $id)
    {
        $socialIcon = SocialIcons::find($id);
        if (!$socialIcon) {
            return redirect()->route('admin.socialIcon.index')->with('error', 'Không tìm thấy bản ghi!');
        }
        return DB::transaction(function () use ($request, $socialIcon) {
            $socialIcon->name = $request->name;
            $socialIcon->link = $request->link;
            $socialIcon->icon = $request->icon;
            $socialIcon->save();
            return redirect()->route('admin.socialIcon.index')->with('success', 'Cập nhật thành công!');
        });
    }

    public function destroy(string $id)
    {
        $icon = SocialIcons::find($id);
        if (!$icon) {
            return redirect()->route('admin.socialIcon.index')->with('error', 'Không tìm thấy bản ghi!');
        }
        $icon->delete(); // hard delete (không SoftDeletes)
        return redirect()->route('admin.socialIcon.index')->with('success', 'Xoá thành công!');
    }
}
