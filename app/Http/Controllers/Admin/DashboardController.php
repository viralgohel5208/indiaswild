<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon; 
use Auth;
use Session;
use DB; 
use Mail; 
use Str;
use DataTables;
use App\Models\Header;
use App\Models\Footer;
use App\Models\HomePageBanner;
use App\Models\ContactUs;
use App\Models\ContactPageContent;
use App\Models\NewsLetter;
use App\Models\HomePageContent;

class DashboardController extends Controller
{
    public function dashboardPage(Request $request) {
        $pageTitle = 'Dashboard';
        return view('admin.dashboard', compact('pageTitle'));
    }

    public function headerForm(Request $request) {
        $pageTitle = 'Header Content';
        $header = Header::first();
        return view('admin.header', compact('pageTitle', 'header'));
    }

    public function headerStore(Request $request) {
        $request->validate([
            'facebook_link'  => 'required|string',
            'instagram_link' => 'required|string',
            'youtube_link'   => 'required|string',
        ]);

        $header = Header::first();
        $data = [
            'facebook_link'  => $request->facebook_link,
            'instagram_link' => $request->instagram_link,
            'youtube_link'   => $request->youtube_link,
        ];

        $uploadPath = public_path('uploads/header');
        if ($request->hasFile('main_logo')) {
            $mainLogo = $request->file('main_logo');
            $mainLogoName = time() . '_main_logo.' . $mainLogo->getClientOriginalExtension();
            $mainLogo->move($uploadPath, $mainLogoName);

            if (
                $header &&
                !empty($header->main_logo) &&
                is_file(public_path($header->main_logo))
            ) {
                unlink(public_path($header->main_logo));
            }

            $data['main_logo'] = $mainLogoName;
        }

        if ($request->hasFile('main_logo_webp')) {
            $mainLogoWebp = $request->file('main_logo_webp');
            $mainLogoWebpName = time() . '_main_logo_webp.webp';
            $mainLogoWebp->move($uploadPath, $mainLogoWebpName);

            if (
                $header &&
                !empty($header->main_logo_webp) &&
                is_file(public_path($header->main_logo_webp))
            ) {
                unlink(public_path($header->main_logo_webp));
            }

            $data['main_logo_webp'] = $mainLogoWebpName;
        }
        Header::updateOrCreate(
            ['id' => $header?->id],
            $data
        );
        return redirect()->back()->with('success', 'Header content saved successfully.');
    }

    public function footerForm(Request $request) {
        $pageTitle = 'Footer Content';
        $footer = Footer::first();
        return view('admin.footer', compact('pageTitle', 'footer'));
    }

    public function footerStore(Request $request) {
        $request->validate([
            'facebook_link'  => 'required|string',
            'instagram_link' => 'required|string',
            'youtube_link'   => 'required|string',
        ]);

        $footer = Footer::first();
        $data = [
            'facebook_link'  => $request->facebook_link,
            'instagram_link' => $request->instagram_link,
            'youtube_link'   => $request->youtube_link,
        ];

        $uploadPath = public_path('uploads/footer');
        if ($request->hasFile('main_logo')) {
            $mainLogo = $request->file('main_logo');
            $mainLogoName = time() . '_main_logo.' . $mainLogo->getClientOriginalExtension();
            $mainLogo->move($uploadPath, $mainLogoName);

            if (
                $footer &&
                !empty($footer->main_logo) &&
                is_file(public_path($footer->main_logo))
            ) {
                unlink(public_path($footer->main_logo));
            }

            $data['main_logo'] = $mainLogoName;
        }

        if ($request->hasFile('main_logo_webp')) {
            $mainLogoWebp = $request->file('main_logo_webp');
            $mainLogoWebpName = time() . '_main_logo_webp.webp';
            $mainLogoWebp->move($uploadPath, $mainLogoWebpName);

            if (
                $footer &&
                !empty($footer->main_logo_webp) &&
                is_file(public_path($footer->main_logo_webp))
            ) {
                unlink(public_path($footer->main_logo_webp));
            }

            $data['main_logo_webp'] = $mainLogoWebpName;
        }
        Footer::updateOrCreate(
            ['id' => $footer?->id],
            $data
        );
        return redirect()->back()->with('success', 'Footer content saved successfully.');
    }

    public function homePageBannerForm (Request $request) {
        $pageTitle = 'Home Page Banner';
        $homePageBanner = HomePageBanner::first();
        return view('admin.homePageBanner', compact('pageTitle', 'homePageBanner'));
    }

    public function homePageBannerStore(Request $request) {
        $homePageBanner = HomePageBanner::first();
        $uploadPath = public_path('uploads/homePageBanner');
        $data = [];

        if ($request->hasFile('main_banner_image')) {
            $mainLogo = $request->file('main_banner_image');
            $mainLogoName = time() . '_main_banner_image.' . $mainLogo->getClientOriginalExtension();
            $mainLogo->move($uploadPath, $mainLogoName);
            if ($homePageBanner && !empty($homePageBanner->main_banner_image) && is_file(public_path($homePageBanner->main_banner_image))) {
                unlink(public_path($homePageBanner->main_banner_image));
            }
            $data['main_banner_image'] = $mainLogoName;
        }

        if ($request->hasFile('main_banner_image_webp')) {
            $mainLogoWebp = $request->file('main_banner_image_webp');
            $mainLogoWebpName = time() . '_main_banner_image_webp.webp';
            $mainLogoWebp->move($uploadPath, $mainLogoWebpName);
            if ($homePageBanner && !empty($homePageBanner->main_banner_image_webp) && is_file(public_path($homePageBanner->main_banner_image_webp))) {
                unlink(public_path($homePageBanner->main_banner_image_webp));
            }
            $data['main_banner_image_webp'] = $mainLogoWebpName;
        }

        if ($request->hasFile('mobile_banner_image')) {
            $mobile_banner_image = $request->file('mobile_banner_image');
            $mobile_banner_imageName = time() . '_mobile_banner_image.webp';
            $mobile_banner_image->move($uploadPath, $mobile_banner_imageName);
            if ($homePageBanner && !empty($homePageBanner->mobile_banner_image) && is_file(public_path($homePageBanner->mobile_banner_image))) {
                unlink(public_path($homePageBanner->mobile_banner_image));
            }
            $data['mobile_banner_image'] = $mobile_banner_imageName;
        }

        if ($request->hasFile('mobile_banner_image_webp')) {
            $mobile_banner_image_webp = $request->file('mobile_banner_image_webp');
            $mobile_banner_image_webpName = time() . '_mobile_banner_image_webp.webp';
            $mobile_banner_image_webp->move($uploadPath, $mobile_banner_image_webpName);
            if ($homePageBanner && !empty($homePageBanner->mobile_banner_image_webp) && is_file(public_path($homePageBanner->mobile_banner_image_webp))) {
                unlink(public_path($homePageBanner->mobile_banner_image_webp));
            }
            $data['mobile_banner_image_webp'] = $mobile_banner_image_webpName;
        }

        HomePageBanner::updateOrCreate(
            ['id' => $homePageBanner?->id],
            $data
        );
        return redirect()->back()->with('success', 'Home banner saved successfully.');
    }

    public function indexContact(Request $request) {
        $pageTitle = 'Contact Us';
        return view('admin.contact-us.index', compact('pageTitle'));
    }

    public function getAjaxDataContact(Request $request){
        if ($request->ajax()) {
            $data = ContactUs::select('id', 'full_name', 'mobile_number', 'email', 'message', 'created_at');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('date', function ($row) {
                    if(!empty($row->created_at)){
                        return date('d-m-Y', strtotime($row->created_at));
                    }
                })
                ->addColumn('full_name', function ($row) {
                    if(!empty($row->full_name)){
                        return $row->full_name;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('mobile_number', function ($row) {
                    if(!empty($row->mobile_number)){
                        return $row->mobile_number;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('email', function ($row) {
                    if(!empty($row->email)){
                        return $row->email;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('message', function ($row) {
                    if(!empty($row->message)){
                        return $row->message;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('action', function ($row) {
                    $dataId = $row->id;
                    return '<button class="btn btn-danger btn-sm" id="removeRecord" data-id="'. $dataId .'" onclick="deleteInquiry('.$dataId.')" >Delete</button>';
                })
                ->rawColumns(['action', 'date', 'full_name', 'mobile_number', 'email', 'message'])
                ->make(true);
        }
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function destroyContactData(Request $request, $id){
        $contact = ContactUs::where('id', $id)->first();
        if(!empty($contact)){
            $contact->delete();
            return response()->json(['success' => 'Contact inquiry is deleted successfully!']);
        } else {
            return response()->json(['error' => 'Record not found!'], 404);
        }
    }

    public function contactPageForm(Request $request){
        $pageTitle = 'Contact Us';
        $data = ContactPageContent::first();
        return view('admin.contact-us.pageContent', compact('pageTitle', 'data'));
    }

    public function contactPageStore(Request $request) {
        $record = ContactPageContent::first();
        $data = [
            'page_title'   => $request->page_title,
            'meta_tag'   => $request->meta_tag,
            'meta_description' => $request->meta_description,
        ];
        ContactPageContent::updateOrCreate(
            ['id' => $record?->id],
            $data
        );
        return redirect()->back()->with('success', 'Page content saved successfully.');
    }

    public function indexNewsletter(Request $request) {
        $pageTitle = 'Newsletter';
        return view('admin.newsletter.index', compact('pageTitle'));
    }

    public function getAjaxDataNewsletter(Request $request){
        if ($request->ajax()) {
            $data = NewsLetter::select('id', 'full_name', 'email', 'created_at');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('date', function ($row) {
                    if(!empty($row->created_at)){
                        return date('d-m-Y', strtotime($row->created_at));
                    }
                })
                ->addColumn('full_name', function ($row) {
                    if(!empty($row->full_name)){
                        return $row->full_name;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('email', function ($row) {
                    if(!empty($row->email)){
                        return $row->email;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('action', function ($row) {
                    $dataId = $row->id;
                    return '<button class="btn btn-danger btn-sm" id="removeRecord" data-id="'. $dataId .'" onclick="deleteInquiry('.$dataId.')" >Delete</button>';
                })
                ->rawColumns(['action', 'date', 'full_name', 'email'])
                ->make(true);
        }
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function destroyNewsletterData(Request $request, $id){
        $data = NewsLetter::where('id', $id)->first();
        if(!empty($data)){
            $data->delete();
            return response()->json(['success' => 'NewsLetter is deleted successfully!']);
        } else {
            return response()->json(['error' => 'Record not found!'], 404);
        }
    }

    public function homePageContentForm(Request $request){
        $pageTitle = 'Home Page content';
        $data = HomePageContent::first();
        return view('admin.homePageContent', compact('pageTitle', 'data'));
    }

    public function homePageContentStore(Request $request) {
        $record = HomePageContent::first();
        $data = [
            'photowalks_heading'   => $request->photowalks_heading,
            'video_heading'   => $request->video_heading,
            'about_one'   => $request->about_one,
            'about_two'   => $request->about_two,
            'page_title'   => $request->page_title,
            'meta_tag'   => $request->meta_tag,
            'meta_description' => $request->meta_description,
        ];

        $uploadPath = public_path('uploads/homePageBanner');
        if ($request->hasFile('video_file')) {
            $mainLogo = $request->file('video_file');
            $mainLogoName = time() . '_video_file.' . $mainLogo->getClientOriginalExtension();
            $mainLogo->move($uploadPath, $mainLogoName);
            if ($record && !empty($record->video_file) && is_file(public_path($record->video_file))) {
                unlink(public_path($record->video_file));
            }
            $data['video_file'] = $mainLogoName;
        }

        HomePageContent::updateOrCreate(
            ['id' => $record?->id],
            $data
        );
        return redirect()->back()->with('success', 'Page content saved successfully.');
    }
}
