<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Setting;
use App\Models\Socials;

class Contact extends Component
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
                $setting = Setting::select('email')->first();
                $socials = Socials::where('status', 1)
            ->with(['social_icon' => function ($qr) {
                $qr->select('id', 'name', 'link', 'icon');
            }])
            ->select('title', 'social_id', 'username')
            ->get();
        return view('components.contact', compact('setting', 'socials'));
    }
}
