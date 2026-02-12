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
use App\Models\Schedule;
use App\Models\SchedulePageContent;
use App\Models\ScheduleRegister;
use App\Models\City;

class ScheduleController extends Controller {

    public function index(Request $request) {
        $pageTitle = 'Schedule List';
        return view('admin.schedule.index', compact('pageTitle'));
    }

    public function getAjaxData(Request $request){
        if ($request->ajax()) {
            $data = Schedule::select('id', 'main_heading', 'schedule_tag', 'schedule_city', 'schedule_date', 'schedule_time', 'duration', 'cost', 'meeting_point', 'schedule_status');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('schedule_date_time', function ($row) {
                    if(!empty($row->schedule_date) && !empty($row->schedule_time)){
                        return $row->schedule_date;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('main_heading', function ($row) {
                    if(!empty($row->main_heading)){
                        return $row->main_heading;
                    }
                    return 'N/A';
                })
                ->addColumn('schedule_tag', function ($row) {
                    if(!empty($row->schedule_tag)){
                        return $row->schedule_tag;
                    }
                    return 'N/A';
                })
                ->addColumn('duration', function ($row) {
                    if(!empty($row->duration)){
                        return $row->duration . ' HRS';
                    }
                    return 'N/A';
                })
                ->addColumn('cost', function ($row) {
                    if(!empty($row->cost)){
                        return $row->cost;
                    }
                    return 'N/A';
                })
                ->addColumn('meeting_point', function ($row) {
                    if(!empty($row->meeting_point)){
                        return $row->meeting_point;
                    }
                    return 'N/A';
                })
                ->addColumn('schedule_status', function ($row) {
                    if(!empty($row->schedule_status)){
                        if($row->schedule_status == 1){
                            return '<span class="badge bg-success">Active</span>';
                        } else {
                            return '<span class="badge bg-danger">In Active</span>';
                        }
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('action', function ($row) {
                    $dataId = $row->id;
                    $editRoute = route("admin.schedule.edit", $row->id);
                    return '<a href="'.$editRoute.'" class="btn btn-primary btn-sm">Edit</a> <button class="btn btn-danger btn-sm" id="removeRecord" data-id="'. $dataId .'" onclick="deleteGallery('.$dataId.')" >Delete</button>';
                })
                ->rawColumns(['action', 'schedule_date_time', 'main_heading', 'schedule_tag', 'duration', 'cost', 'meeting_point', 'schedule_status'])
                ->make(true);
        }
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function create(Request $request) {
        $pageTitle = 'Schedule Create';
        $cities = City::get();
        return view('admin.schedule.create', compact('pageTitle', 'cities'));
    }

    public function store(Request $request) {
        $request->validate([
            'main_heading' => 'required',
            'schedule_city' => 'required',
            'duration' => 'required',
            'cost' => 'required',
            'meeting_point' => 'required',
            'main_description' => 'required',
        ]);

        $slug = $this->generateUniqueSlug($request->main_heading);

        $schedule = new Schedule();
        $data = [
            'main_heading' => $request->main_heading,
            'slug' => $slug,
            'schedule_tag' => $request->schedule_tag,
            'schedule_city' => $request->schedule_city,
            'schedule_date' => date('d-m-Y H:i', strtotime($request->schedule_date)),
            'schedule_time' => date('d-m-Y H:i', strtotime($request->schedule_date)),
            'duration' => $request->duration,
            'cost' => $request->cost,
            'meeting_point' => $request->meeting_point,
            'main_description' => $request->main_description,
            'section_one_left_content' => $request->section_one_left_content,
            'section_one_right_content' => $request->section_one_right_content,
            'section_two_content' => $request->section_two_content,
            'map_iframe' => $request->map_iframe,
            'page_title' => $request->page_title,
            'meta_tag' => $request->meta_tag,
            'meta_description' => $request->meta_description,
            'schedule_status' => $request->schedule_status,
        ];

        $uploadPath = public_path('uploads/schedule');
        if ($request->hasFile('list_image')) {
            $random = Str::random(15);
            $image = $request->file('list_image');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->list_image) && file_exists(public_path($schedule->list_image))) {
                unlink(public_path($schedule->list_image));
            }
            $data['list_image'] = $imageName;
        }

        if ($request->hasFile('main_banner')) {
            $random = Str::random(15);
            $image = $request->file('main_banner');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->main_banner) && file_exists(public_path($schedule->main_banner))) {
                unlink(public_path($schedule->main_banner));
            }
            $data['main_banner'] = $imageName;
        }

        if ($request->hasFile('mobile_banner')) {
            $random = Str::random(15);
            $image = $request->file('mobile_banner');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->mobile_banner) && file_exists(public_path($schedule->mobile_banner))) {
                unlink(public_path($schedule->mobile_banner));
            }
            $data['mobile_banner'] = $imageName;
        }

        if ($request->hasFile('section_one_img')) {
            $random = Str::random(15);
            $image = $request->file('section_one_img');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->section_one_img) && file_exists(public_path($schedule->section_one_img))) {
                unlink(public_path($schedule->section_one_img));
            }
            $data['section_one_img'] = $imageName;
        }

        if ($request->hasFile('section_two_img')) {
            $random = Str::random(15);
            $image = $request->file('section_two_img');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->section_two_img) && file_exists(public_path($schedule->section_two_img))) {
                unlink(public_path($schedule->section_two_img));
            }
            $data['section_two_img'] = $imageName;
        }

        $schedule->create($data);
        return redirect()->back()->with('success', 'Schedule added successfully.');
    }

    public function edit (Request $request, $id){
        $pageTitle = 'Schedule Edit';
        $data = Schedule::where('id', $id)->first();
        $cities = City::get();
        return view('admin.schedule.edit', compact('pageTitle', 'data', 'cities'));
    }

    public function update (Request $request, $id) {
        $request->validate([
            'main_heading' => 'required',
            'schedule_city' => 'required',
            'duration' => 'required',
            'cost' => 'required',
            'meeting_point' => 'required',
            'main_description' => 'required',
        ]);

        $slug = $this->generateUniqueSlug($request->main_heading);

        $schedule = Schedule::where('id', $id)->first();
        $data = [
            'main_heading' => $request->main_heading,
            'slug' => $slug,
            'schedule_tag' => $request->schedule_tag,
            'schedule_city' => $request->schedule_city,
            'schedule_date' => date('d-m-Y H:i', strtotime($request->schedule_date)),
            'schedule_time' => date('d-m-Y H:i', strtotime($request->schedule_date)),
            'duration' => $request->duration,
            'cost' => $request->cost,
            'meeting_point' => $request->meeting_point,
            'main_description' => $request->main_description,
            'section_one_left_content' => $request->section_one_left_content,
            'section_one_right_content' => $request->section_one_right_content,
            'section_two_content' => $request->section_two_content,
            'map_iframe' => $request->map_iframe,
            'page_title' => $request->page_title,
            'meta_tag' => $request->meta_tag,
            'meta_description' => $request->meta_description,
            'schedule_status' => $request->schedule_status,
        ];

        $uploadPath = public_path('uploads/schedule');
        if ($request->hasFile('list_image')) {
            $random = Str::random(15);
            $image = $request->file('list_image');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->list_image) && file_exists(public_path($schedule->list_image))) {
                unlink(public_path($schedule->list_image));
            }
            $data['list_image'] = $imageName;
        }

        if ($request->hasFile('main_banner')) {
            $random = Str::random(15);
            $image = $request->file('main_banner');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->main_banner) && file_exists(public_path($schedule->main_banner))) {
                unlink(public_path($schedule->main_banner));
            }
            $data['main_banner'] = $imageName;
        }

        if ($request->hasFile('mobile_banner')) {
            $random = Str::random(15);
            $image = $request->file('mobile_banner');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->mobile_banner) && file_exists(public_path($schedule->mobile_banner))) {
                unlink(public_path($schedule->mobile_banner));
            }
            $data['mobile_banner'] = $imageName;
        }

        if ($request->hasFile('section_one_img')) {
            $random = Str::random(15);
            $image = $request->file('section_one_img');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->section_one_img) && file_exists(public_path($schedule->section_one_img))) {
                unlink(public_path($schedule->section_one_img));
            }
            $data['section_one_img'] = $imageName;
        }

        if ($request->hasFile('section_two_img')) {
            $random = Str::random(15);
            $image = $request->file('section_two_img');
            $imageName = $random . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);
            if (!empty($schedule->section_two_img) && file_exists(public_path($schedule->section_two_img))) {
                unlink(public_path($schedule->section_two_img));
            }
            $data['section_two_img'] = $imageName;
        }

        $schedule->update($data);
        return redirect()->back()->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Request $request, $id) {
        $schedule = Schedule::where('id', $id)->first();
        if(!empty($schedule)){
            $schedule->delete();
            return response()->json(['success' => 'Schedule is deleted successfully!']);
        } else {
            return response()->json(['error' => 'Record not found!'], 404);
        }
    }

    private function generateUniqueSlug($title) {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;
        while (Schedule::where('slug', $slug)->exists()) {
            $count++;
            $slug = $originalSlug . '-' . $count;
        }
        return $slug;
    }

    public function schedulePageForm(Request $request) {
        $pageTitle = 'Schedule Page Content';
        $data = SchedulePageContent::first();
        return view('admin.schedule.pageContent', compact('pageTitle', 'data'));
    }

    public function schedulePageStore(Request $request) {
        $request->validate([
            'main_heading'  => 'required',
        ]);
        $schedulePage = SchedulePageContent::first();
        $data = [
            'main_heading'  => $request->main_heading,
            'page_title'   => $request->page_title,
            'meta_tag'   => $request->meta_tag,
            'meta_description' => $request->meta_description,
        ];
        SchedulePageContent::updateOrCreate(
            ['id' => $schedulePage?->id],
            $data
        );
        return redirect()->back()->with('success', 'Page content saved successfully.');
    }

    public function scheduleRegisterList(Request $request) {
        $pageTitle = 'Schedule Register List';
        $schedule = Schedule::select('id', 'main_heading')->where('schedule_status', 1)->get();
        return view('admin.schedule.indexScheduleRegister', compact('pageTitle', 'schedule'));
    }

    public function getScheduleRegister(Request $request) {
        if (!$request->ajax()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $query = ScheduleRegister::query()
            ->select(
                'id',
                'full_name',
                'mobile',
                'email',
                'photowalk_city',
                'schedule_name',
                'scheduleID',
                'created_at'
            );

        if (!empty($request->from_date) && !empty($request->to_date)) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        }

        if (!empty($request->schedule_id)) {
            $query->where('scheduleID', $request->schedule_id);
        }

        return DataTables::of($query)
            ->addIndexColumn()

            ->addColumn('date', fn ($row) =>
                $row->created_at
                    ? $row->created_at->format('d-m-Y')
                    : 'N/A'
            )

            ->editColumn('full_name', fn ($row) =>
                $row->full_name ?: 'N/A'
            )

            ->editColumn('mobile', fn ($row) =>
                $row->mobile ?: 'N/A'
            )

            ->editColumn('email', fn ($row) =>
                $row->email ?: 'N/A'
            )

            ->editColumn('photowalk_city', fn ($row) =>
                $row->photowalk_city ?: 'N/A'
            )

            ->editColumn('schedule_name', fn ($row) =>
                $row->schedule_name ?: 'N/A'
            )

            ->addColumn('action', function ($row) {
                return '<button class="btn btn-danger btn-sm"
                        onclick="deleteGallery('.$row->id.')">
                        Delete
                    </button>';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    public function exportExcel(Request $request) {
        $fileName = 'schedule-registrations-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            "Content-Type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$fileName\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate",
            "Expires"             => "0",
        ];

        $callback = function () use ($request) {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ID',
                'Full Name',
                'Email',
                'Mobile',
                'City',
                'Schedule Name',
                'Created Date'
            ]);

            $query = ScheduleRegister::query();

            // Date filter
            if ($request->from_date && $request->to_date) {
                $query->whereBetween('created_at', [
                    $request->from_date . ' 00:00:00',
                    $request->to_date . ' 23:59:59'
                ]);
            }

            // Schedule filter
            if ($request->schedule_id) {
                $query->where('scheduleID', $request->schedule_id);
            }

            $query->orderBy('id')->chunk(1000, function ($rows) use ($file) {
                foreach ($rows as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->full_name ?? 'N/A',
                        $row->email ?? 'N/A',
                        $row->mobile ?? 'N/A',
                        $row->photowalk_city ?? 'N/A',
                        $row->schedule_name ?? 'N/A',
                        $row->created_at?->format('d-m-Y')
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroyScheduleRegister(Request $request, $id) {
        $schedule = ScheduleRegister::where('id', $id)->first();
        if(!empty($schedule)){
            $schedule->delete();
            return response()->json(['success' => 'Schedule registration is deleted successfully!']);
        } else {
            return response()->json(['error' => 'Record not found!'], 404);
        }
    }
}
