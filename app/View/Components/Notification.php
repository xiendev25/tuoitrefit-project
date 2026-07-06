<?php

namespace App\View\Components;

use App\Models\Notifications;
use App\Models\Config;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Notification extends Component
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
        
$config = Config::first();
            $school_year = $config->school_year;
            $semester = $config->semester;
        $notifications = Notifications::where('status', 1)
            ->orderByDesc('created_at')
            ->select('id', 'title', 'content', 'link', 'created_at')
             ->where('semester', $semester)
            ->where('school_year', $school_year)
            ->limit(6)
            ->get();
        return view('components.notification', compact('notifications'));
    }
}
