<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\TermsConditions;

use Carbon\Carbon;

class TermsConditionController extends Controller
{

    public function index()
    {
         $details = TermsConditions::wherenull('deleted_by')->get();
        return view('backend.terms.index', compact('details'));
    }

    public function create(Request $request)
    { 
        return view('backend.terms.create');
    }
    
    public function store(Request $request)
    {
        // Validate form inputs
        $validatedData = $request->validate([
            'banner_title'   => 'required|string|max:255',
            'banner_image'   => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'section_title'  => 'required|string|max:255',
            'description'    => 'required|string',
        ], [
            'banner_image.image'       => 'The banner must be an image.',
            'banner_image.mimes'       => 'The banner image must be a file of type: jpg, jpeg, png, webp.',
            'banner_image.max'         => 'The banner image must not be greater than 2MB.',
            'description.required'     => 'Please enter a description.',
        ]);
        

        // Handle banner image
        $bannerImageName = null;
        if ($request->hasFile('banner_image')) {
            $imageFile = $request->file('banner_image');
            $bannerImageName = time() . rand(10, 999) . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('/uploads/terms/'), $bannerImageName);
        }

        TermsConditions::create([
            'banner_title'   => $validatedData['banner_title'],
            'banner_image'   => $bannerImageName,
            'section_title'  => $validatedData['section_title'],
            'description'    => $validatedData['description'],
            'created_at' => Carbon::now(),
            'created_by' => Auth::user()->id,
        ]);

        return redirect()->route('manage-terms-condition.index')->with('message', 'Details created successfully.');
    }
   
    
    public function edit($id)
    {
        $details = TermsConditions::findOrFail($id);
        return view('backend.terms.edit', compact('details'));
    }
    
    public function update(Request $request, $id)
    {
        $leadership = TermsConditions::findOrFail($id);

        // Validate form inputs
        $validatedData = $request->validate([
            'banner_title'   => 'nullable|string|max:255',
            'banner_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'section_title'  => 'nullable|string|max:255',
            'description'    => 'required|string',
            'thumbnail_description'    => 'nullable|string',
        ], [
            'banner_image.image'       => 'The banner must be an image.',
            'banner_image.mimes'       => 'The banner image must be a file of type: jpg, jpeg, png, webp.',
            'banner_image.max'         => 'The banner image must not be greater than 2MB.',
            'description.required'     => 'Please enter a description.',
        ]);

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {

            $imageFile = $request->file('banner_image');
            $bannerImageName = time() . rand(10, 999) . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('/uploads/terms/'), $bannerImageName);
            $leadership->banner_image = $bannerImageName;
        }

        // Update fields
        $leadership->banner_title = $validatedData['banner_title'];
        $leadership->section_title = $validatedData['section_title'];
        $leadership->description = $validatedData['description'];
        $leadership->modified_by = Auth::user()->id;
        $leadership->modified_at = Carbon::now();

        $leadership->save();

        return redirect()->route('manage-terms-condition.index')->with('message', 'Details updated successfully.');
    }
    
    
    public function destroy(string $id)
    {
        $data['deleted_by'] =  Auth::user()->id;
        $data['deleted_at'] =  Carbon::now();
        try {
            $industries = TermsConditions::findOrFail($id);
            $industries->update($data);

            return redirect()->route('manage-terms-condition.index')->with('message', 'Details deleted successfully!');
        } catch (\Exception $ex) {
            return redirect()->back()->with('error', 'Something Went Wrong - ' . $ex->getMessage());
        }
    }
    
}