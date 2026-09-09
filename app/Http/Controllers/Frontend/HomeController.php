<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

use App\Models\HomeBanner;
use App\Models\HomeService;
use App\Models\Service;
use App\Models\HomeProjects;
use App\Models\Clientele; 
use App\Models\Associates; 
use App\Models\About;
use App\Models\Leadership;
use App\Models\Assets;
use App\Models\ServiceIntro;
use App\Models\ServiceChoose;
use App\Models\Projects;
use App\Models\Contact;
use App\Models\CSR;
use App\Models\TermsConditions;
use App\Models\Enquiry;
use App\Support\SpamGuard;

use Carbon\Carbon;

class HomeController extends Controller
{
    use SpamGuard;


    public function index()
    {
        $banner = HomeBanner::whereNull('deleted_by')->latest()->first();
        $homeServices = HomeService::whereNull('deleted_by')->get();
        $services = Service::whereNull('deleted_by')->get()->keyBy('id');
        $projects = HomeProjects::whereNull('deleted_by')->get();
        // dd($projects);
        $clientele = Clientele::whereNull('deleted_by')->latest()->first();
        $associates = Associates::whereNull('deleted_by')->latest()->first();  

        return view('frontend.home', compact('banner', 'homeServices', 'services', 'projects', 'clientele','associates'));
    }

    public function about_us()
    {
        $about = About::whereNull('deleted_by')->latest()->first();

        // Decode vision and mission data
        $about->vision_names = json_decode($about->vision_mission_names, true);
        $about->vision_images = json_decode($about->vision_mission_images, true);
        $about->vision_descriptions = json_decode($about->vision_mission_descriptions, true);

        // Decode core values data
        $about->core_values_names = json_decode($about->core_values_names, true);
        $about->core_values_images = json_decode($about->core_values_images, true);
        $about->core_values_descriptions = json_decode($about->core_values_descriptions, true);

        return view('frontend.about', compact('about'));
    }

    public function leadership()
    {
        $leadership = Leadership::whereNull('deleted_by')->get();
        return view('frontend.leadership', compact('leadership'));
    }

     public function assets()
    {
        $assets = Assets::whereNull('deleted_by')->first();
    
        if (!$assets) {
            abort(404, "Assets data not found");
        }
    
        $assetTypes = json_decode($assets->assets_types, true) ?? [];
        $assetCounts = json_decode($assets->no_assets_list, true) ?? [];
        $assetIcons = json_decode($assets->icon_assets_images, true) ?? [];
    
        return view('frontend.assets', compact('assets', 'assetTypes', 'assetCounts', 'assetIcons'));
    }


    public function service($slug)
    {
        $service = Service::where('slug', $slug)->whereNull('deleted_by')->firstOrFail();
        
        $intro = ServiceIntro::where('service_id', $service->id)->whereNull('deleted_by')->first();
        
        $choose = ServiceChoose::where('service_id', $service->id)->whereNull('deleted_by')->first();
        // dd($choose);
        
        
        
        
        
        // $bannerTitles = json_decode($intro->banner_titles, true);
        // $bannerDescriptions = json_decode($intro->banner_descriptions, true);
        // $bannerImages = json_decode($intro->banner_images, true);

        // $bannerchooseTitles = json_decode($choose->banner_titles, true);
        // $bannerchooseDescriptions = json_decode($choose->banner_descriptions, true);
        // $bannerchooseImages = json_decode($choose->banner_images, true);
    


        $bannerTitles = $bannerDescriptions = $bannerImages = [];
        $bannerchooseTitles = $bannerchooseDescriptions = $bannerchooseImages = [];

        //  dd($intro);
 
        if ($intro) {
            $bannerTitles = json_decode($intro->banner_titles, true) ?? [];
            $bannerDescriptions = json_decode($intro->banner_descriptions, true) ?? [];
            $bannerImages = json_decode($intro->banner_images, true) ?? [];
        }

        if ($choose) {
            $bannerchooseTitles = json_decode($choose->banner_titles, true) ?? [];
            $bannerchooseDescriptions = json_decode($choose->banner_descriptions, true) ?? [];
            $bannerchooseImages = json_decode($choose->banner_images, true) ?? [];
        }
        
       

        return view('frontend.service-details', compact('intro', 'service', 'bannerTitles', 'bannerDescriptions', 'bannerImages','choose',
                    'bannerchooseTitles', 'bannerchooseDescriptions', 'bannerchooseImages'));
    }
    
    
    

    // public function projects()
    // {
    //   $services = Service::whereNull('deleted_by') 
    //     ->has('projects')
    //     ->with(['projects' => function($query) {
    //         $query->whereNull('deleted_by'); 
    //     }])
    //     ->get();
 
    //     return view('frontend.project-details', compact('services'));
    // }
    
    public function projects1()
    {
        $services = Service::whereNull('deleted_by')
            ->whereHas('projects', function($query) {
                $query->whereNull('deleted_by'); // Only include if project is not deleted
            })
            ->with(['projects' => function($query) {
                $query->whereNull('deleted_by'); // Load only non-deleted projects
            }])
            ->get();
            
        // dd($services);
    
        return view('frontend.projectdetails-test', compact('services'));
    }



    public function projects()
    {
        $projects = DB::table('services as s')
            ->join('projects_details as p', 's.id', '=', 'p.service_id')
            ->select(
                's.id as service_id',
                's.service as service_name',
                'p.id as project_id',
                'p.project_name',
                'p.location',
                'p.cost',
                'p.image',
                'p.gallery_images'
            )
            ->whereNull('s.deleted_by')
            ->whereNull('p.deleted_by')
            ->orderBy('s.id')
            ->get()
            ->groupBy('service_id');
            
        $services = DB::table('projects_details')->first();
        
        // dd($projects);
    
        return view('frontend.project-details', compact('projects','services'));
    }

    public function contact()
    {
        $contact = Contact::whereNull('deleted_by')->first();
        return view('frontend.contact', compact('contact'));
    }
    
    
    public function contact_send(Request $request)
    {
        $request->validate([
            'FirstName' => 'required|string|max:255',
            'Email' => 'required|email',
            'PhoneNumber' => 'required|digits_between:7,15',
            'user_message' => 'required|string',
            'g-recaptcha-response' => 'required',
        ]);

        // Silently drop bot submissions (honeypot / time-trap / link-flood).
        // Redirect as if successful so bots get no useful feedback.
        if ($this->isSpam($request)) {
            return redirect()->route('thank.you');
        }

        // reCAPTCHA server-side verification.
        if (!$this->verifyRecaptcha($request)) {
            return back()
                ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed.'])
                ->withInput();
        }

        // Persist the enquiry so it shows up in the admin panel.
        Enquiry::create(array_merge([
            'type'         => 'contact',
            'name'         => $request->FirstName,
            'email'        => $request->Email,
            'phone'        => $request->PhoneNumber,
            'message'      => $request->user_message,
            'created_at'   => Carbon::now(),
        ], $this->requestMeta($request)));

        $data = [
            'name' => $request->FirstName,
            'email' => $request->Email,
            'phone' => $request->PhoneNumber,
            'user_message' => $request->user_message,
        ];

        Mail::send('frontend.contact_mail', $data, function ($message) use ($request) {
            $message->to(['info@vdipl.in','hr@vdipl.in'])
                    // ->cc(['hr@vdipl.in'])
                    ->subject('New Contact Form Enquiry');
        });

        // Confirmation email to user (generalized)
         Mail::send('frontend.contact_mail_confirmation', [], function ($message) use ($data) {
            $message->to($data['email'])
                    ->subject('Thanks for Reaching Out!');
        });

        return redirect()->route('thank.you');
    }
    
    
       public function thankyou()
    {
        return view('frontend.thankyou');
    }
    
    
     public function csr()
    {
        $csr = CSR::whereNull('deleted_by')->first();
        return view('frontend.csr', compact('csr'));
    }
    
    
    
    public function terms_conditions()
    {
        $terms = TermsConditions::whereNull('deleted_by')->first();
        return view('frontend.terms', compact('terms'));
    }
    
    
     public function service_send(Request $request)
    {
        $request->validate([
            'FirstName' => 'required|string|max:255',
            'Email' => 'required|email',
            'PhoneNumber' => 'required|digits_between:7,15',
            'user_message' => 'required|string',
            'service_name' => 'nullable|string|max:255',
            'g-recaptcha-response' => 'required',
        ]);

        // Silently drop bot submissions (honeypot / time-trap / link-flood).
        if ($this->isSpam($request)) {
            return redirect()->route('thank.you');
        }

        // reCAPTCHA server-side verification.
        if (!$this->verifyRecaptcha($request)) {
            return back()
                ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed.'])
                ->withInput();
        }

        // Persist the enquiry so it shows up in the admin panel.
        Enquiry::create(array_merge([
            'type'         => 'service',
            'name'         => $request->FirstName,
            'email'        => $request->Email,
            'phone'        => $request->PhoneNumber,
            'service_name' => $request->service_name,
            'message'      => $request->user_message,
            'created_at'   => Carbon::now(),
        ], $this->requestMeta($request)));

        $data = [
            'name' => $request->FirstName,
            'email' => $request->Email,
            'phone' => $request->PhoneNumber,
            'user_message' => $request->user_message,
            'service_name' => $request->service_name ?? 'N/A',
        ];
    
        Mail::send('frontend.service_mail', $data, function ($message) use ($request) {
            $message->to('info@vdipl.in')
                    // ->cc(['shweta@matrixbricks.com','onkar@matrixbricks.com'])
                    ->subject('New Service Form Enquiry');
        });
    
        Mail::send('frontend.contact_mail_confirmation', [], function ($message) use ($data) {
            $message->to($data['email'])
                    ->subject('Thanks for Reaching Out!');
        });
    
        return redirect()->route('thank.you');
    }


}