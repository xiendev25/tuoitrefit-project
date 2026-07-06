<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Roles;
use App\Models\StudentRoles;
use App\Models\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $q = Roles::query()
            ->withCount(['student_roles as members_count' => function ($qr) {
                $qr->where('status', 1);
            }]);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where('name', 'like', "%{$s}%");
        }

        $roles = $q->orderBy('id', 'asc')
            ->paginate(20)
            ->appends($request->query());

        return view('admin.role.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.role.create');
    }

    public function store(StoreRoleRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $role = new Roles();
            $role->name        = $request->name;
            $role->point = $request->point;
            $role->save();

            return redirect()->route('admin.role.index')->with('success', 'Thêm chức vụ thành công!');
        });
    }

public function show($id)
{
    $role = Roles::find($id);
    if (!$role) {
        return redirect()->route('admin.role.index')->with('error', 'Không tìm thấy chức vụ.');
    }

    $config = Config::first();
    $school_year = $config->school_year;
    $semester = $config->semester;

    $members = StudentRoles::with([
        'role',
        'student' => function ($q) {
            $q->select('id', 'student_code', 'full_name', 'class');
        },
        // Thêm $semester vào use để lọc đúng dữ liệu học kỳ hiện tại
        'student.attendance.activity' => function ($q) use ($school_year, $semester) {
            $q->where('school_year', $school_year)
              ->where('semester', $semester)
              ->select('id', 'activity_name', 'point');
        },
    ])
    ->where('role_id', $role->id)
    ->where('status', 1)
    ->orderByDesc('created_at')
    ->paginate(20);

    $members->getCollection()->transform(function ($studentRole) {
        /**
         * THAY ĐỔI: Loại bỏ (int) để hỗ trợ số thập phân.
         * pluck trực tiếp giá trị point từ quan hệ activity.
         */
        $totalActivityPoint = $studentRole->student->attendance
            ->pluck('activity.point')
            ->filter() // Loại bỏ giá trị null
            ->sum();
        
        $studentRole->student->total_activity_point = $totalActivityPoint;

        return $studentRole;
    });

    return view('admin.role.show', compact('role', 'members'));
}
    public function edit($id)
    {
        $role = Roles::find($id);
        if (!$role) {
            return redirect()->route('admin.role.index')->with('error', 'Không tìm thấy chức vụ.');
        }
        return view('admin.role.edit', compact('role'));
    }

    public function update(UpdateRoleRequest $request, $id)
    {
        $role = Roles::find($id);
        if (!$role) {
            return redirect()->route('admin.role.index')->with('error', 'Không tìm thấy chức vụ.');
        }

        return DB::transaction(function () use ($request, $role) {
            $role->name        = $request->name;
            $role->point = $request->point;
            $role->save();

            return redirect()->route('admin.role.show', $role->id)->with('success', 'Cập nhật chức vụ thành công!');
        });
        $role->update($data);
    }

    public function delete($id)
    {
        $role = Roles::find($id);
        if (!$role) {
            return redirect()->route('admin.role.index')->with('error', 'Không tìm thấy chức vụ.');
        }

        $role->delete();

        return redirect()->route('admin.role.index')->with('success', 'Đã chuyển chức vụ vào thùng rác.');
    }

    public function trash()
    {
        $roles = Roles::onlyTrashed()->orderByDesc('deleted_at')->paginate(20);
        return view('admin.role.trash', compact('roles'));
    }

    public function restore($id)
    {
        $role = Roles::onlyTrashed()->find($id);
        if (!$role) {
            return redirect()->route('admin.role.trash')->with('error', 'Không tìm thấy chức vụ trong thùng rác.');
        }
        $role->restore();

        return redirect()->route('admin.role.trash')->with('success', 'Khôi phục chức vụ thành công!');
    }

    public function forceDelete($id)
    {
        $role = Roles::onlyTrashed()->find($id);
        if (!$role) {
            return redirect()->route('admin.role.trash')->with('error', 'Không tìm thấy chức vụ trong thùng rác.');
        }
        $role->forceDelete();

        return redirect()->route('admin.role.trash')->with('success', 'Đã xoá vĩnh viễn chức vụ!');
    }
}
