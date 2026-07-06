<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Activities;
use App\Models\Attendances;
use App\Models\Config;
use App\Models\Contacts;
use App\Models\Notifications;
use App\Models\Students;

class DashboardController extends Controller
{
    public function index()
    {
        // Use firstOrFail() to prevent errors if the config table is empty
        $config = Config::firstOrFail(); 
        $school_year = $config->school_year;
        $semester = $config->semester;

        $studentCount = Students::count();
        
        // FIXED: where() must come before count()
        $activityCount = Activities::where('semester', $semester)
            ->where('school_year', $school_year)
            ->count();
            
        // FIXED: where() must come before count()
        $attendanceCount = Attendances::where('semester', $semester)
            ->where('school_year', $school_year)
            ->count();
            
        $contactCount = Contacts::count();

        // Fetching recent records remains unchanged
        $recentActivities    = Activities::orderByDesc('created_at')->where('semester', $semester)
            ->where('school_year', $school_year)->limit(7)->get(['id', 'activity_name', 'created_at']);
        $recentNotifications = Notifications::orderByDesc('created_at')->where('semester', $semester)
            ->where('school_year', $school_year)->limit(7)->get(['id', 'title', 'created_at']);
        $recentContacts      = Contacts::orderByDesc('created_at')->limit(7)->get(['id', 'full_name', 'email', 'created_at']);

        return view(
            'admin.dashboard.index',
            compact('studentCount', 'activityCount', 'attendanceCount', 'contactCount', 'recentActivities', 'recentNotifications', 'recentContacts')
        );
    }
}