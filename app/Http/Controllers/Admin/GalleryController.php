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
use App\Models\Gallery;
use App\Models\GalleryPageContent;

class GalleryController extends Controller {

    public function index(Request $request) {
        $pageTitle = 'Gallery';
        return view('admin.gallery.index', compact('pageTitle'));
    }

    public function store(Request $request) {
        $request->validate([
            'gallery_status' => 'required',
        ]);

        $gallery = new Gallery();
        $data = [
            'gallery_status' => $request->gallery_status,
        ];

        if ($request->hasFile('gallery_image')) {
            $uploadPath = public_path('uploads/gallery');

            $image = $request->file('gallery_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $imageName);

            if (!empty($gallery->gallery_image) && file_exists(public_path($gallery->gallery_image))) {
                unlink(public_path($gallery->gallery_image));
            }
            $data['gallery_image'] = $imageName;
        }
        $gallery->create($data);
        return redirect()->back()->with('success', 'Image added successfully.');
    }

    public function getAjaxData(Request $request){
        if ($request->ajax()) {
            $data = Gallery::select('id', 'gallery_image', 'gallery_status', 'created_at');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('date', function ($row) {
                    if(!empty($row->created_at)){
                        return date('d-m-Y', strtotime($row->created_at));
                    }
                })
                ->addColumn('gallery_status', function ($row) {
                    if(!empty($row->gallery_status)){
                        if($row->gallery_status == 1){
                            return '<span class="badge bg-success">Active</span>';
                        } else {
                            return '<span class="badge bg-danger">In Active</span>';
                        }
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('gallery_image', function ($row) {
                    if(!empty($row->gallery_image)){
                        $img_src = asset('admin/images/profile-bg.jpg');
                        if(isset($row->gallery_image) && !empty($row->gallery_image)) {
                            $img_src = $img_src = asset("uploads/gallery/$row->gallery_image"); ;
                        }
                        $img = '<img src="'.$img_src.'" width="100px" class="img-thumbnail">';    
                        return $img;
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('action', function ($row) {
                    $dataId = $row->id;
                    return '<button class="btn btn-danger btn-sm" id="removeRecord" data-id="'. $dataId .'" onclick="deleteGallery('.$dataId.')" >Delete</button>';
                })
                ->rawColumns(['action', 'date', 'gallery_status', 'gallery_image'])
                ->make(true);
        }
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function destroy(Request $request, $id){
        $gallery = Gallery::where('id', $id)->first();
        if(!empty($gallery)){
            $gallery->delete();
            return response()->json(['success' => 'Gallery image is deleted successfully!']);
        } else {
            return response()->json(['error' => 'Record not found!'], 404);
        }
    }

    public function galleryPageForm(Request $request) {
        $pageTitle = 'Gallery Page Content';
        $data = GalleryPageContent::first();
        return view('admin.gallery.gallery-page', compact('pageTitle', 'data'));
    }

    public function galleryPageStore(Request $request) {
        $request->validate([
            'main_heading'  => 'required',
            'description' => 'required',
        ]);

        $galleryPage = GalleryPageContent::first();
        $data = [
            'main_heading'  => $request->main_heading,
            'description' => $request->description,
            'page_title'   => $request->page_title,
            'meta_tag'   => $request->meta_tag,
            'meta_description' => $request->meta_description,
        ];

        GalleryPageContent::updateOrCreate(
            ['id' => $galleryPage?->id],
            $data
        );
        return redirect()->back()->with('success', 'Page content saved successfully.');
    }
}
