<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\admin\LoginController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\ToolController;
use App\Http\Controllers\admin\ReportController;
use App\Http\Controllers\admin\SettingController;

use App\Http\Controllers\admin\StudentController;
use App\Http\Controllers\admin\AttendanceController;
use App\Http\Controllers\admin\ActivityController;

use App\Http\Controllers\admin\MenuController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\admin\ContactController;
use App\Http\Controllers\admin\PioneerDueController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\SocialIconController;
use App\Http\Controllers\admin\SocialController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\StudentRoleController;
use App\Http\Controllers\client\HomeController;

/*
|--------------------------------------------------------------------------
| Public / Auth
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/tra-cuu', [HomeController::class, 'find'])->name('find');
Route::get('/diem-danh', [HomeController::class, 'attendance'])->name('attendance');
Route::post('/diem-danh', [HomeController::class, 'attendanceStore'])->name('attendanceStore');
Route::post('/lien-he', [HomeController::class, 'contactStore'])->name('contactStore');
// Thêm vào trong phần Public / Auth (không cần đăng nhập cũng xem được)
Route::get('/thong-bao/{id}', [HomeController::class, 'notificationShow'])->name('notification.detail');


Route::get('/admin/login',  [LoginController::class, 'index'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.auth');
Route::get('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->group(
    function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            //TOOL
            Route::prefix('/tools')->name('tools.')->group(function () {
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/', [ToolController::class, 'index'])->name('index');
                    Route::post('/export/students',    [ToolController::class, 'exportStudents'])->name('export.students');
                    Route::post('/export/activities',  [ToolController::class, 'exportActivities'])->name('export.activities');
                    Route::post('/export/attendances', [ToolController::class, 'exportAttendances'])->name('export.attendances');
                    Route::delete('/trash/empty',      [ToolController::class, 'emptyTrash'])->name('trash.empty');
                    Route::post('/backup',             [ToolController::class, 'backup'])->name('backup');
                    Route::post('/restore',            [ToolController::class, 'restore'])->name('restore');
                    Route::post('/sync-llct', function () {
                        Artisan::call('sync:llct');
                        return back()->with('success', 'Đã đồng bộ dữ liệu LLCT từ Google Sheet!');
                    })->name('syncLLCT');
                });
            });

            //SETTING
            Route::prefix('/setting')->name('setting.')->group(function () {
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/',            [SettingController::class, 'index'])->name('index');
                    Route::post('/',           [SettingController::class, 'store'])->name('store');
                    Route::put('/',        [SettingController::class, 'update'])->name('update');
                });
            });

            //STUDENT
            Route::prefix('/student')->name('student.')->group(function () {
                Route::get('/',          [StudentController::class, 'index'])->name('index');
                Route::get('/{id}/show', [StudentController::class, 'show'])->name('show');

                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [StudentController::class, 'create'])->name('create');
                    Route::post('/',             [StudentController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [StudentController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [StudentController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [StudentController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [StudentController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [StudentController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [StudentController::class, 'forceDelete'])->name('force');
                    Route::get('/import', [StudentController::class, 'importForm'])->name('import');
                    Route::post('/import', [StudentController::class, 'importStore'])->name('import.store');
                    Route::get('/import/template', [StudentController::class, 'importTemplate'])->name('import.template');
                });
            });

            //ATTENDANCE
            Route::prefix('/attendance')->name('attendance.')->group(function () {
                Route::get('/',              [AttendanceController::class, 'index'])->name('index');
                Route::get('/create',        [AttendanceController::class, 'create'])->name('create');
                Route::post('/',             [AttendanceController::class, 'store'])->name('store');
                Route::get('/add',           [AttendanceController::class, 'add'])->name('add');
                Route::middleware('permit:admin')->group(function () {
                    Route::post('/{id}/status',  [AttendanceController::class, 'status'])->name('status');
                    Route::delete('/{id}',       [AttendanceController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [AttendanceController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [AttendanceController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [AttendanceController::class, 'destroy'])->name('destroy');
                    Route::get('/import', [AttendanceController::class, 'importForm'])->name('import');
                    Route::post('/import', [AttendanceController::class, 'importStore'])->name('import.store');
                    Route::get('/import/template', [AttendanceController::class, 'importTemplate'])->name('import.template');
                });
            });

            //ACTIVITY
            Route::prefix('/activity')->name('activity.')->group(function () {
                Route::get('/',              [ActivityController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [ActivityController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [ActivityController::class, 'create'])->name('create');
                    Route::post('/',             [ActivityController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [ActivityController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [ActivityController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [ActivityController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [ActivityController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [ActivityController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [ActivityController::class, 'destroy'])->name('force');
                    Route::post('/{id}/status',  [ActivityController::class, 'status'])->name('status');
                    Route::get('/{id}/export', [ActivityController::class, 'export'])->name('export');
                    Route::get('/{id}/updateStatus', [ActivityController::class, 'updateStatus'])->name('updateStatus');
                });
            });

            //MENU
            Route::prefix('menu')->name('menu.')->group(function () {
                Route::get('/',              [MenuController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [MenuController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [MenuController::class, 'create'])->name('create');
                    Route::post('/',             [MenuController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [MenuController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [MenuController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [MenuController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [MenuController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [MenuController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [MenuController::class, 'destroy'])->name('force');
                    Route::post('/{id}/status',  [MenuController::class, 'status'])->name('status');
                });
            });

            //NOTIFICATION
            Route::prefix('/notification')->name('notification.')->group(function () {
                Route::get('/',              [NotificationController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [NotificationController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [NotificationController::class, 'create'])->name('create');
                    Route::post('/',             [NotificationController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [NotificationController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [NotificationController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [NotificationController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [NotificationController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [NotificationController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [NotificationController::class, 'destroy'])->name('force');
                    Route::post('/{id}/status',  [NotificationController::class, 'status'])->name('status');
                });
            });

            //CONTACT
            Route::prefix('/contact')->name('contact.')->group(function () {
                Route::get('/',              [ContactController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [ContactController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::post('/{id}',          [ContactController::class, 'reply'])->name('reply');
                    Route::delete('/{id}',       [ContactController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [ContactController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [ContactController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [ContactController::class, 'destroy'])->name('force');
                    Route::post('/{id}/status',  [ContactController::class, 'status'])->name('status');
                });
            });

            //USER
            Route::prefix('/user')->name('user.')->group(function () {
                Route::get('/',              [UserController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [UserController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [UserController::class, 'create'])->name('create');
                    Route::post('/',             [UserController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [UserController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [UserController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [UserController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [UserController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [UserController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [UserController::class, 'destroy'])->name('force');
                    Route::post('/{id}/status',  [UserController::class, 'status'])->name('status');
                });
            });

            //SOCIAL ICON
            Route::prefix('/socialIcon')->name('socialIcon.')->group(function () {
                Route::get('/',              [SocialIconController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [SocialIconController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [SocialIconController::class, 'create'])->name('create');
                    Route::post('/',             [SocialIconController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [SocialIconController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [SocialIconController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [SocialIconController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [SocialIconController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [SocialIconController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [SocialIconController::class, 'forceDelete'])->name('force');
                });
            });

            //SOCIAL
            Route::prefix('/social')->name('social.')->group(function () {
                Route::get('/',              [SocialController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [SocialController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [SocialController::class, 'create'])->name('create');
                    Route::post('/',             [SocialController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [SocialController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [SocialController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [SocialController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [SocialController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [SocialController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [SocialController::class, 'forceDelete'])->name('force');
                });
            });

            //ROLE
            Route::prefix('/role')->name('role.')->group(function () {
                Route::get('/',              [RoleController::class, 'index'])->name('index');
                Route::get('/{id}/show',     [RoleController::class, 'show'])->name('show');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',        [RoleController::class, 'create'])->name('create');
                    Route::post('/',             [RoleController::class, 'store'])->name('store');
                    Route::get('/{id}/edit',     [RoleController::class, 'edit'])->name('edit');
                    Route::put('/{id}',          [RoleController::class, 'update'])->name('update');
                    Route::delete('/{id}',       [RoleController::class, 'delete'])->name('delete');
                    Route::get('/trash',         [RoleController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore', [RoleController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force', [RoleController::class, 'forceDelete'])->name('force');
                });
            });

            Route::prefix('/pioneerDue')->name('pioneerDue.')->group(function () {
                Route::get('/',                [PioneerDueController::class, 'index'])->name('index');
                Route::middleware('permit:admin')->group(function () {
                    Route::get('/create',          [PioneerDueController::class, 'create'])->name('create');
                    Route::post('/',               [PioneerDueController::class, 'store'])->name('store');
                    Route::get('/edit/{id}',          [PioneerDueController::class, 'edit'])->name('edit');
                    Route::put('/{id}',               [PioneerDueController::class, 'update'])->name('update');
                    Route::get('/import',          [PioneerDueController::class, 'importForm'])->name('importForm');
                    Route::post('/import',         [PioneerDueController::class, 'importStore'])->name('importStore');
                    Route::get('/template',        [PioneerDueController::class, 'importTemplate'])->name('importTemplate');
                    Route::delete('/{id}',         [PioneerDueController::class, 'delete'])->name('delete');
                    Route::get('/trash',           [PioneerDueController::class, 'trash'])->name('trash');
                    Route::post('/{id}/restore',   [PioneerDueController::class, 'restore'])->name('restore');
                    Route::delete('/{id}/force',   [PioneerDueController::class, 'destroy'])->name('destroy');
                });
            });
        });
    }
);
