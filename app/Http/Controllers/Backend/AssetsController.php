<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Assets;

use Carbon\Carbon;

class AssetsController extends Controller
{

    public function index()
    {
        $details = Assets::wherenull('deleted_by')->get();
        return view('backend.assets.index', compact('details'));
    }

    public function create(Request $request)
    { 
        return view('backend.assets.create');
    }

 public function store(Request $request)
{
    $validatedData = $request->validate([
        'banner_title' => 'nullable|string|max:255',
        'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'section_title' => 'nullable|string|max:255',
     
        'assets_type' => 'nullable|array',
        'assets_type.*' => 'nullable|string|max:255',
        'no_assets' => 'nullable|array',
        'no_assets.*' => 'nullable|string|max:255',
        'svg_image' => 'nullable|array',
        'svg_image.*' => 'nullable|file|mimes:svg|max:2048',
        'icon_assets_image' => 'nullable|array',
        'icon_assets_image.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [
        'banner_title.max' => 'The banner title must not exceed 255 characters.',
        'banner_image.image' => 'The uploaded file must be an image.',
        'banner_image.mimes' => 'Only JPG, JPEG, PNG, and WEBP formats are allowed.',
        'banner_image.max' => 'The banner image must not be larger than 2MB.',
        'section_title.max' => 'The section title must not exceed 255 characters.',
        
        'assets_type.*.max' => 'Each asset type must not exceed 255 characters.',
        'no_assets.*.max' => 'Each asset quantity must not exceed 255 characters.',
        'svg_image.*.mimes' => 'Only SVG files are allowed.',
        'svg_image.*.max' => 'Each SVG file must not be larger than 2MB.',
        'icon_assets_image.*.image' => 'Each icon must be an image.',
        'icon_assets_image.*.mimes' => 'Only JPG, JPEG, PNG, and WEBP formats are allowed for icons.',
        'icon_assets_image.*.max' => 'Each icon image must not be larger than 2MB.',
    ]);

    // Upload banner image
    $bannerImageName = null;
    if ($request->hasFile('banner_image')) {
        $imageFile = $request->file('banner_image');
        $bannerImageName = time() . rand(10, 999) . '.' . $imageFile->getClientOriginalExtension();
        $imageFile->move(public_path('/uploads/assets/'), $bannerImageName);
    }

    // Upload SVG images
    $svgPaths = [];
    if ($request->hasFile('svg_image')) {
        foreach ($request->file('svg_image') as $svgFile) {
            if ($svgFile && $svgFile->isValid()) {
                $svgFileName = time() . rand(100, 999) . '.svg';
                $svgFile->move(public_path('/uploads/assets/'), $svgFileName);
                $svgPaths[] = $svgFileName; // Store only filename
            } else {
                $svgPaths[] = null;
            }
        }
    }

    // Upload Icon images
    $iconPaths = [];
    if ($request->hasFile('icon_assets_image')) {
        foreach ($request->file('icon_assets_image') as $iconFile) {
            if ($iconFile && $iconFile->isValid()) {
                $iconFileName = time() . '_' . uniqid() . '.' . $iconFile->getClientOriginalExtension();
                $iconFile->move(public_path('/uploads/assets/'), $iconFileName);
                $iconPaths[] = $iconFileName; // Store only filename
            } else {
                $iconPaths[] = null;
            }
        }
    }

    // Save to database
    $asset = new Assets();
    $asset->banner_title = $validatedData['banner_title'] ?? null;
    $asset->section_title = $validatedData['section_title'] ?? null;
    $asset->banner_image = $bannerImageName;
    $asset->header_data = json_encode($request->header);
    $asset->assets_types = json_encode($request->assets_type ?? []);
    $asset->no_assets_list = json_encode($request->no_assets ?? []);
    $asset->icon_assets_images = json_encode($iconPaths);
    $asset->created_at = Carbon::now();
    $asset->created_by = Auth::user()->id;
    $asset->save();

    return redirect()->route('manage-assets.index')->with('message', 'Asset data saved successfully!');
}



    public function edit($id)
    {
        $details = Assets::findOrFail($id);
        return view('backend.assets.edit', compact('details'));
    }

  public function update(Request $request, $id)
{
    $validatedData = $request->validate([
        'assets_type.*' => 'nullable|string|max:255',
        'no_assets.*' => 'nullable|string|max:255',
        'icon_assets_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'existing_icon_assets_images.*' => 'nullable|string',
    ]);

    $asset = Assets::findOrFail($id);

    $existingImages = $request->input('existing_icon_assets_images', []);
    $updatedImages = [];

    foreach ($request->input('assets_type', []) as $index => $type) {
        if ($request->hasFile("icon_assets_images.$index")) {
            $file = $request->file("icon_assets_images.$index");
            $filename = time() . "_$index." . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/assets/'), $filename);

            // Delete old file if present
            if (!empty($existingImages[$index])) {
                $oldPath = public_path('uploads/assets/' . $existingImages[$index]);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $updatedImages[$index] = $filename;
        } else {
            $updatedImages[$index] = $existingImages[$index] ?? '';
        }
    }

    // Save updated data
    $asset->assets_types = json_encode($request->input('assets_type', []));
    $asset->no_assets_list = json_encode($request->input('no_assets', []));
    $asset->icon_assets_images = json_encode($updatedImages);
    $asset->modified_at = \Carbon\Carbon::now();
    $asset->modified_by = \Auth::id();
    $asset->save();

    return redirect()->route('manage-assets.index')->with('message', 'Assets updated successfully.');
}

    public function destroy(string $id)
    {
        $data['deleted_by'] =  Auth::user()->id;
        $data['deleted_at'] =  Carbon::now();
        try {
            $industries = Assets::findOrFail($id);
            $industries->update($data);

            return redirect()->route('manage-assets.index')->with('message', 'Details deleted successfully!');
        } catch (\Exception $ex) {
            return redirect()->back()->with('error', 'Something Went Wrong - ' . $ex->getMessage());
        }
    }


}