<?php

namespace App\View\Components;

use App\Models\Setting;
use App\Models\Socials;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Footer extends Component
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
        $setting = Setting::select('title', 'email')->first();
        $socials = Socials::where('status', 1)
            ->with(['social_icon' => function ($qr) {
                $qr->select('id', 'name', 'link', 'icon');
            }])
            ->select('title', 'social_id', 'username')
            ->get();
        return view('components.footer', compact('setting', 'socials'));
    }
}
