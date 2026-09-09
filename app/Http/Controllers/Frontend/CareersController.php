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

use App\Models\CareerIntro;
use App\Models\Job;
use App\Models\JobApplication;
use App\Support\SpamGuard;
use Illuminate\Support\Facades\Storage;

use Carbon\Carbon;

class CareersController extends Controller
{
    use SpamGuard;


    public function career()
    {
        $career = CareerIntro::whereNull('deleted_by')->latest()->first();
        $job = Job::whereNull('deleted_by')->get();
        
        // dd($career);
        return view('frontend.careers', compact('career','job'));
    }

    public function submit(Request $request)
    {
        // dd($request);
        $request->validate([
            'name'    => 'required|regex:/^[A-Za-z\s]+$/',
            'email'   => 'required|email',
            'phone'   => 'required|digits_between:10,15|numeric',
            'subject' => 'required',
            'role'    => 'required',
            'doc'     => 'required|mimes:pdf,doc|max:2048',
            'message' => 'required|string',
            'g-recaptcha-response' => 'required',
        ], [
            'name.required' => 'Name is required.',
            'name.regex'    => 'Name should contain only letters and spaces.',
            
            'email.required' => 'Email is required.',
            'email.email'    => 'Please enter a valid email address.',
            
            'phone.required' => 'Phone number is required.',
            'phone.digits_between' => 'Phone number must be between 10 and 15 digits.',
            'phone.numeric' => 'Phone number must contain only digits.',
            
            'subject.required' => 'Subject is required.',
            
            'role.required' => 'Position is required.',
            
            'doc.required' => 'Please upload a document.',
            'doc.mimes' => 'Only .pdf and .doc files are allowed.',
            'doc.max' => 'The document size should not exceed 2MB.',
            
            'message.required' => 'Message is required.',
            'message.string'   => 'Message should be a valid string.',
        ]);

        // Silently drop bot submissions (honeypot / time-trap / link-flood).
        if ($this->isSpam($request, ['message'])) {
            return redirect()->route('thank.you');
        }

        // reCAPTCHA server-side verification.
        if (!$this->verifyRecaptcha($request)) {
            return back()
                ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed.'])
                ->withInput();
        }


        $fullName = $request->name;
        $names = explode(' ', $fullName, 2);
        $first_name = $names[0] ?? '';
        $last_name = $names[1] ?? '';

        $doc = $request->file('doc');

        // Store the resume privately (not web-accessible); admin downloads via an authed route.
        $resumePath = null;
        $resumeOriginalName = null;
        if ($doc && $doc->isValid()) {
            $resumeOriginalName = $doc->getClientOriginalName();
            $resumePath = $doc->store('resumes', 'local');
        }

        // Persist the application so it shows up in the admin panel.
        JobApplication::create(array_merge([
            'first_name'           => $first_name,
            'last_name'            => $last_name,
            'email'                => $request->email,
            'phone'                => $request->phone,
            'subject'              => $request->subject,
            'job_role'             => $request->role,
            'message'              => $request->message ?? '',
            'resume_path'          => $resumePath,
            'resume_original_name' => $resumeOriginalName,
            'created_at'           => Carbon::now(),
        ], $this->requestMeta($request)));

        $data = [
            'first_name'   => $first_name,
            'last_name'    => $last_name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'job_role'     => $request->role,
            'user_message' => $request->message ?? '',
        ];
    
        Mail::send('frontend.career_mail', $data, function ($message) use ($request, $doc) {
            $message->to(['info@vdipl.in','hr@vdipl.in'])
                    // ->to(['info@vdipl.in','hr@vdipl.in'])
                    // ->cc(['shweta@matrixbricks.com','onkar@matrixbricks.com'])
                    ->subject('New Job Application: ' . $request->role);
    
            if ($doc) {
                $message->attach($doc->getRealPath(), [
                    'as' => $doc->getClientOriginalName(),
                    'mime' => $doc->getMimeType(),
                ]);
            }
        });


        Mail::send('frontend.job_mail_confirmation', [], function ($message) use ($data) {
            $message->to($data['email'])
                    ->subject('Application Received - VDIPL');
        });
    
         return redirect()->route('thank.you');;
    }

}
