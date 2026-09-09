<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\JobApplication;
use App\Models\Service;
use App\Models\Projects;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $weekAgo = Carbon::now()->subDays(7);

        // --- Headline counts (+ new in the last 7 days) ---
        $contactQ = Enquiry::whereNull('deleted_by')->where('type', 'contact');
        $serviceQ = Enquiry::whereNull('deleted_by')->where('type', 'service');
        $jobQ     = JobApplication::whereNull('deleted_by');

        $stats = [
            'contact' => [
                'total' => (clone $contactQ)->count(),
                'new'   => (clone $contactQ)->where('created_at', '>=', $weekAgo)->count(),
            ],
            'service' => [
                'total' => (clone $serviceQ)->count(),
                'new'   => (clone $serviceQ)->where('created_at', '>=', $weekAgo)->count(),
            ],
            'jobs' => [
                'total' => (clone $jobQ)->count(),
                'new'   => (clone $jobQ)->where('created_at', '>=', $weekAgo)->count(),
            ],
            'services' => ['total' => Service::whereNull('deleted_by')->count()],
            'projects' => ['total' => Projects::whereNull('deleted_by')->count()],
        ];

        // --- 7-day submissions trend for the chart ---
        $labels = [];
        $enquirySeries = [];
        $jobSeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $labels[] = $day->format('D d');
            $enquirySeries[] = Enquiry::whereNull('deleted_by')->whereDate('created_at', $day)->count();
            $jobSeries[]     = JobApplication::whereNull('deleted_by')->whereDate('created_at', $day)->count();
        }

        // --- Recent submissions ---
        $recentEnquiries = Enquiry::whereNull('deleted_by')->orderByDesc('id')->limit(5)->get();
        $recentApplications = JobApplication::whereNull('deleted_by')->orderByDesc('id')->limit(5)->get();

        return view('backend.dashboard', compact(
            'stats',
            'labels',
            'enquirySeries',
            'jobSeries',
            'recentEnquiries',
            'recentApplications'
        ));
    }
}
