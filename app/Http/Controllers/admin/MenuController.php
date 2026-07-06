<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menus::query()->with('parent');

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int)$request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('link', 'like', "%{$s}%");
            });
        }

        if ($request->filled('parent_id') && ctype_digit((string)$request->parent_id)) {
            $query->where('parent_id', (int)$request->parent_id);
        }

        $menus = $query->orderByDesc('created_at')->orderBy('title')->paginate(50)->appends($request->query());
        $parents = Menus::orderBy('title')->get(['id', 'title']);

        return view('admin.menu.index', compact('menus', 'parents'));
    }

    public function create()
    {
        $parents = Menus::orderBy('title')
            ->where('parent_id', null)
            ->select('id', 'title')
            ->get();
        return view('admin.menu.create', compact('parents'));
    }

    public function store(StoreMenuRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $menu = new Menus();
            $menu->title = $request->title;
            $menu->link = $request->link;
            $menu->icon = $request->icon;
            $menu->position = $request->position;
            $menu->parent_id = $request->parent_id ?: null;
            $menu->status = (bool)$request->status;
            $menu->created_by = Auth::id() ?? 0;
            $menu->save();
            return redirect()->route('admin.menu.index')->with('success', 'Thêm menu thành công!');
        });
    }

    public function edit(string $id)
    {
        $menu = Menus::find($id);
        if (!$menu) {
            return redirect()->route('admin.menu.index')->with('error', 'Menu không tồn tại!');
        }
        $parents = Menus::where('id', '!=', $menu->id)->orderBy('title')->get(['id', 'title']);
        return view('admin.menu.edit', compact('menu', 'parents'));
    }

    public function update(UpdateMenuRequest $request, string $id)
    {
        $menu = Menus::find($id);
        if (!$menu) {
            return redirect()->route('admin.menu.index')->with('error', 'Menu không tồn tại!');
        }
        return DB::transaction(function () use ($menu, $request) {
            $menu->title = $request->title;
            $menu->link = $request->link;
            $menu->icon = $request->icon;
            $menu->position = $request->position;
            $menu->parent_id = $request->parent_id ?: null;
            $menu->status = (bool)$request->status;
            $menu->updated_by = Auth::id() ?? 0;
            $menu->save();
            return redirect()->route('admin.menu.index')->with('success', 'Cập nhật menu thành công!');
        });
    }

    public function delete(string $id)
    {
        $menu = Menus::find($id);
        if (!$menu) {
            return redirect()->route('admin.menu.index')
                ->with('error', 'Menu không tồn tại!');
        }

        $menuChildren = Menus::where('parent_id', $menu->id)->get();

        foreach ($menuChildren as $child) {
            $child->parent_id = null;
            $child->updated_by = Auth::id() ?? 0;
            $child->save();
        }

        $menu->deleted_by = Auth::id() ?? 0;
        $menu->save();
        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Đã chuyển menu vào thùng rác!');
    }


    public function trash()
    {
        $menus = Menus::onlyTrashed()->orderByDesc('deleted_at')->paginate(30);
        return view('admin.menu.trash', compact('menus'));
    }

    public function restore(string $id)
    {
        $menu = Menus::onlyTrashed()->find($id);
        if (!$menu) {
            return redirect()->route('admin.menu.trash')->with('error', 'Menu không tồn tại trong thùng rác!');
        }
        $menu->updated_by = Auth::id() ?? 0;

        $menu->restore();
        return redirect()->route('admin.menu.trash')->with('success', 'Khôi phục menu thành công!');
    }

    public function destroy(string $id)
    {
        $menu = Menus::onlyTrashed()->find($id);
        if (!$menu) {
            return redirect()->route('admin.menu.trash')->with('error', 'Menu không tồn tại trong thùng rác!');
        }
        $menu->forceDelete();
        return redirect()->route('admin.menu.trash')->with('success', 'Xoá vĩnh viễn menu thành công!');
    }
}
