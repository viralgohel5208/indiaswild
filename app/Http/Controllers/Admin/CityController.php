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
use App\Models\City;

class CityController extends Controller {

    public function index(Request $request) {
        $pageTitle = 'City List';
        return view('admin.city.index', compact('pageTitle'));
    }

    public function getAjaxData(Request $request){
        if ($request->ajax()) {
            $data = City::select('id', 'city_name', 'status', 'created_at');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('date', function ($row) {
                    if(!empty($row->created_at)){
                        return date('d-m-Y', strtotime($row->created_at));
                    }
                })
                ->addColumn('city_name', function ($row) {
                    if(!empty($row->city_name)){
                        return $row->city_name;
                    }
                    return 'N/A';
                })
                ->addColumn('status', function ($row) {
                    if(!empty($row->status)){
                        if($row->status == 1){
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
                    $editRoute = route("admin.city.edit", $row->id);
                    return '<a href="'.$editRoute.'" class="btn btn-primary btn-sm">Edit</a> <button class="btn btn-danger btn-sm" id="removeRecord" data-id="'. $dataId .'" onclick="deleteGallery('.$dataId.')" >Delete</button>';
                })
                ->rawColumns(['action', 'date', 'city_name', 'status'])
                ->make(true);
        }
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function create(Request $request) {
        $pageTitle = 'City Create';
        return view('admin.city.create', compact('pageTitle'));
    }

    public function store(Request $request) {
        $request->validate([
            'city_name' => 'required',
            'status' => 'required',
        ]);

        $city = new City();
        $data = [
            'city_name' => $request->city_name,
            'status' => $request->status,
        ];

        $city->create($data);
        return redirect()->back()->with('success', 'City added successfully.');
    }

    public function edit (Request $request, $id){
        $pageTitle = 'City Edit';
        $data = City::where('id', $id)->first();
        return view('admin.city.edit', compact('pageTitle', 'data'));
    }

    public function update (Request $request, $id) {
        $request->validate([
            'city_name' => 'required',
            'status' => 'required',
        ]);

        $city = City::where('id', $id)->first();
        $data = [
            'city_name' => $request->city_name,
            'status' => $request->status,
        ];

        $city->update($data);
        return redirect()->back()->with('success', 'City updated successfully.');
    }

    public function destroy(Request $request, $id) {
        $city = City::where('id', $id)->first();
        if(!empty($city)){
            $city->delete();
            return response()->json(['success' => 'City is deleted successfully!']);
        } else {
            return response()->json(['error' => 'Record not found!'], 404);
        }
    }

}
