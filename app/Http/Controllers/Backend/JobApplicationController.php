<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\JobApplication;
use Carbon\Carbon;

class JobApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::whereNull('deleted_by')
            ->orderByDesc('id')
            ->get();

        return view('backend.job_applications.index', compact('applications'));
    }

    public function show($id)
    {
        $application = JobApplication::whereNull('deleted_by')->findOrFail($id);
        return view('backend.job_applications.show', compact('application'));
    }

    public function resume($id)
    {
        $application = JobApplication::whereNull('deleted_by')->findOrFail($id);

        if (!$application->resume_path || !Storage::disk('local')->exists($application->resume_path)) {
            abort(404, 'Resume not found.');
        }

        $downloadName = $application->resume_original_name
            ?: basename($application->resume_path);

        return Storage::disk('local')->download($application->resume_path, $downloadName);
    }

    public function destroy($id)
    {
        try {
            $application = JobApplication::findOrFail($id);
            $application->update([
                'deleted_by' => Auth::id(),
                'deleted_at' => Carbon::now(),
            ]);
            return redirect()->route('manage-job-applications.index')->with('message', 'Application deleted successfully!');
        } catch (\Throwable $ex) {
            return redirect()->back()->with('error', 'Something Went Wrong - ' . $ex->getMessage());
        }
    }
}
