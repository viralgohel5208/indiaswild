<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\HomePageBanner;
use App\Models\Gallery;
use App\Models\GalleryPageContent;
use App\Models\ContactUs;
use App\Models\NewsLetter;
use App\Models\Schedule;
use App\Models\SchedulePageContent;
use App\Mail\AdminContactInquiryMail;
use App\Mail\UserContactThankYouMail;
use App\Mail\UserNewsLetterThankYouMail;
use Carbon\Carbon;
use App\Models\ScheduleRegister;
use App\Mail\AdminScheduleRegisterMail;
use App\Mail\UserScheduleRegisterThankYouMail;
use App\Models\HomePageContent;
use App\Models\ContactPageContent;

class HomeController extends Controller {

    public function index(Request $request){
        $homePageBanner = HomePageBanner::first();
        $homePageContent = HomePageContent::first();
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $schedules = Schedule::with('city')->whereRaw(
            "STR_TO_DATE(schedule_date, '%d-%m-%Y %H:%i') > ?",
            [$now]
        )
        ->orderBy('id', 'desc')
        ->paginate(6);
        return view('home', compact('homePageBanner', 'schedules', 'homePageContent'));
    }

    public function galleryData(Request $request){
        $limit = 9;
        $galleries = Gallery::orderBy('id', 'desc')->paginate($limit);
        $data = GalleryPageContent::first();

        if ($request->ajax()) {
            return view('partials.gallery-items', compact('galleries'))->render();
        }
        return view('gallery', compact('galleries', 'data'));
    }

    public function contactData(Request $request){
        $data = ContactPageContent::first();
        return view('contact-us', compact('data'));
    }

    public function contactInquiryStore(Request $request) {
        try {
            $contact = ContactUs::create([
                'full_name' => $request->full_name,
                'mobile_number' => $request->mobile_number,
                'email' => $request->email,
                'message' => $request->message,
            ]);

            // Mail::to('admin@gmail.com')->send(new AdminContactInquiryMail($contact));
            // Mail::to($contact->email)->send(new UserContactThankYouMail($contact));

            return response()->json([
                'status' => true,
                'message' => 'Your inquiry has been submitted. We will contact you shortly.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Contact inquiry failed: '.$e->getMessage());
            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

    public function newsletterInquiryStore(Request $request) {
        try {
            $contact = NewsLetter::create([
                'full_name' => $request->full_name,
                'email' => $request->email,
            ]);

            Mail::to($contact->email)->send(new UserNewsLetterThankYouMail($contact));
            return response()->json([
                'status' => true,
                'message' => 'Your subscription has been completed successfully.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Subscrib failed: '.$e->getMessage());
            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

    public function scheduleData(Request $request){
        $schedulePage = SchedulePageContent::first();
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $schedules = Schedule::with('city')->whereRaw(
            "STR_TO_DATE(schedule_date, '%d-%m-%Y %H:%i') > ?",
            [$now]
        )
        ->orderBy('id', 'desc')
        ->paginate(6);
        return view('schedule', compact('schedules', 'schedulePage'));
    }

    public function loadMoreSchedule(Request $request) {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $schedules = Schedule::with('city')->whereRaw(
            "STR_TO_DATE(schedule_date, '%d-%m-%Y %H:%i') > ?",
            [$now]
        )
        ->orderBy('id', 'desc')
        ->paginate(6);

        $html = '';
        foreach ($schedules as $value) {
            $html .= view('partials.schedule-card', compact('value'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function scheduleSingleData(Request $request, $slug){
        $schedule = Schedule::where('slug', $slug)->first();
        return view('schedule-single', compact('schedule'));
    }

    public function scheduleRegister(Request $request) {
        $schedule = Schedule::where('id', $request->scheduleID)->first();
        try {
            $scheduleRegister = ScheduleRegister::create([
                'full_name' => $request->full_name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'photowalk_city' => $request->photowalk_city,
                'scheduleID' => $request->scheduleID,
                'schedule_name' => $schedule->main_heading,
            ]);

            // Mail::to('admin@gmail.com')->send(new AdminScheduleRegisterMail($scheduleRegister));
            // Mail::to($scheduleRegister->email)->send(new UserScheduleRegisterThankYouMail($scheduleRegister));

            return response()->json([
                'status' => true,
                'message' => 'You have been registered successfully. We will contact you shortly.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Schedule register failed: '.$e->getMessage());
            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }
}
