<?php

namespace App\View\Components;

use App\Models\Menus;
use App\Models\Setting;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navbar extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $menus = Menus::query()
            ->where('status', 1)
            ->where('position', 'navbar')
            ->where('parent_id', null)
            ->select('id', 'title', 'link')
            ->with(['children' => function ($qr) {
                $qr->where('status', 1);
                $qr->select('id', 'title', 'link', 'icon', 'parent_id');
            }])
            ->get();
        $setting = Setting::select('title')->first();
        return view('components.navbar', compact('menus', 'setting'));
    }
}
