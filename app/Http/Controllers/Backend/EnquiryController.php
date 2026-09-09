<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enquiry;
use Carbon\Carbon;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type'); // contact | service | null (all)

        $query = Enquiry::whereNull('deleted_by');
        if (in_array($type, ['contact', 'service'], true)) {
            $query->where('type', $type);
        }

        $enquiries = $query->orderByDesc('id')->get();

        return view('backend.enquiries.index', compact('enquiries', 'type'));
    }

    public function show($id)
    {
        $enquiry = Enquiry::whereNull('deleted_by')->findOrFail($id);
        return view('backend.enquiries.show', compact('enquiry'));
    }

    public function destroy($id)
    {
        try {
            $enquiry = Enquiry::findOrFail($id);
            $enquiry->update([
                'deleted_by' => Auth::id(),
                'deleted_at' => Carbon::now(),
            ]);
            return redirect()->route('manage-enquiries.index')->with('message', 'Enquiry deleted successfully!');
        } catch (\Throwable $ex) {
            return redirect()->back()->with('error', 'Something Went Wrong - ' . $ex->getMessage());
        }
    }
}
