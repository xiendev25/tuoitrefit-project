<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettingRequest;
use App\Models\Config;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{

    public function index()
    {
        $setting = Setting::first();
        $config  = Config::first();
        return view('admin.setting.index', compact('setting', 'config'));
    }

    public function store(StoreSettingRequest $request)
{
    try {
        DB::beginTransaction();

        // Đường dẫn thực tế tới public_html/uploads/setting
        $uploadDir = base_path('../tuoitrefit.io.vn/public_html/uploads/setting');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $faviconPath   = null;
        $metaImagePath = null;

        // Upload favicon (nếu có)
        if ($request->hasFile('favicon')) {
            $favicon          = $request->file('favicon');
            $faviconFileName  = 'favicon.' . $favicon->getClientOriginalExtension();
            $favicon->move($uploadDir, $faviconFileName);
            // đường dẫn để lưu trong DB (tương ứng public_html)
            $faviconPath = 'uploads/setting/' . $faviconFileName;
        }

        // Upload metaImage (nếu có)
        if ($request->hasFile('metaImage')) {
            $metaImage         = $request->file('metaImage');
            $metaImageFileName = 'metaImage.' . $metaImage->getClientOriginalExtension();
            $metaImage->move($uploadDir, $metaImageFileName);
            $metaImagePath = 'uploads/setting/' . $metaImageFileName;
        }

        $setting = new Setting();
        $setting->title           = $request->title;
        $setting->email           = $request->email;
        $setting->favicon         = $faviconPath;
        $setting->metaDescription = $request->metaDescription;
        $setting->metaKeywords    = $request->metaKeywords;
        $setting->metaImage       = $metaImagePath;
        $setting->created_at      = now();
        $setting->created_by      = Auth::id() ?? 0;
        $setting->save();

        $config = new Config();
        $config->youth_union_fee         = $request->youth_union_fee;
        $config->student_association_fee = $request->student_association_fee;
        $config->youth_project_fee       = $request->youth_project_fee;
        $config->semester                = $request->semester;
        $config->school_year             = $request->school_year;
        $config->created_at              = now();
        $config->created_by              = Auth::id() ?? 0;
        $config->save();

        DB::commit();
        return redirect()
            ->route('admin.setting.index')
            ->with('success', 'Tạo cấu hình website thành công!');
    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->withInput()
            ->with('error', 'Lỗi cập nhật: ' . $e->getMessage());
    }
}


   public function update(Request $request)
{
    $setting = Setting::find(1);
    $config  = Config::find(1);

    if (!$setting || !$config) {
        return redirect()->route('admin.setting.index')->with('error', 'Không tìm thấy bản ghi!');
    }

    try {
        DB::beginTransaction();

        // Thư mục thực tế: public_html/uploads/setting
        $uploadDir = base_path('../tuoitrefit.io.vn/public_html/uploads/setting');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        // Favicon
        if ($request->hasFile('favicon')) {
            // xóa file cũ nếu có
            if (!empty($setting->favicon) && File::exists(base_path('../tuoitrefit.io.vn/public_html/' . $setting->favicon))) {
                File::delete(base_path('../tuoitrefit.io.vn/public_html/' . $setting->favicon));
            }

            $favicon         = $request->file('favicon');
            $faviconFileName = 'favicon.' . $favicon->getClientOriginalExtension();
            $favicon->move($uploadDir, $faviconFileName);
            $setting->favicon = 'uploads/setting/' . $faviconFileName;
        }

        // Meta Image
        if ($request->hasFile('metaImage')) {
            // ⚠ fix: trước dùng metaTitle là sai, phải là metaImage
            if (!empty($setting->metaImage) && File::exists(base_path('../tuoitrefit.io.vn/public_html/' . $setting->metaImage))) {
                File::delete(base_path('../tuoitrefit.io.vn/public_html/' . $setting->metaImage));
            }

            $metaImage         = $request->file('metaImage');
            $metaImageFileName = 'metaImage.' . $metaImage->getClientOriginalExtension();
            $metaImage->move($uploadDir, $metaImageFileName);
            $setting->metaImage = 'uploads/setting/' . $metaImageFileName;
        }

        // Cập nhật thông tin khác
        $setting->title           = $request->title;
        $setting->email           = $request->email;
        $setting->metaDescription = $request->metaDescription;
        $setting->metaKeywords    = $request->metaKeywords;
        $setting->updated_at      = now();
        $setting->updated_by      = Auth::id() ?? 0;
        $setting->save();

        // Cập nhật config
        $config->youth_union_fee         = $request->youth_union_fee;
        $config->student_association_fee = $request->student_association_fee;
        $config->youth_project_fee       = $request->youth_project_fee;
        $config->semester                = $request->semester;
        $config->school_year             = $request->school_year;
        $config->updated_at              = now();
        $config->updated_by              = Auth::id() ?? 0;
        $config->save();

        DB::commit();
        return redirect()
            ->route('admin.setting.index')
            ->with('success', 'Cập nhật cấu hình website thành công!');
    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->withInput()
            ->with('error', 'Lỗi cập nhật: ' . $e->getMessage());
    }
}

}
