<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Blog;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;
use Carbon;
class BlogController extends Controller
{
    //this method will return all blogs
    public function index(){
        $blogs = Blog::orderBy('created_at','desc')->get();
        return response()->json([
            'status'=>true,
            'message'=>'Successfully displayed',
            'data'=>$blogs
        ]);

    }
    //this method will return single blog
    public function showDetails($id){
        $details= Blog::find($id);
        if($details == null){
            return response()->json([
                'status'=>false,
                'message'=>'Data not found',
                'data'=>''
            ]);

        }
        $details["date"] = \Carbon\Carbon::parse($details->created_at)->format('d M, Y');
        return response()->json([
            'status'=>true,
            'message'=>'Successfully displayed',
            'data'=>$details
        ]);

    }
    //this will store the blog in db
    public function store(Request $request){
        $validator= Validator::make($request->all(),[
            'title'=>'required|min:10',
            'author'=>'required|min:3'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'message'=>'please fix the errors',
                'errors'=>$validator->errors()
            ]);
        }
        $image_id = $request->image_id;
        $tempImage_Det = TempImage::find($image_id);
        if(!empty($tempImage_Det)){
            $imageExtArray = explode('.',$tempImage_Det->name);
            $ext = last($imageExtArray);
            $imagename = time()."." .$ext;
        }

        $blog = new Blog();
        $blog->title=$request->title;
        $blog->author=$request->author;
        $blog->description=$request->description;
        $blog->shortDesc= $request->shortDesc;
        $blog->image=$imagename;
        $blog->save();
        $sourcePath = public_path('uploads/temp/'.$tempImage_Det->name) ;
        $destinationPath = public_path("uploads/blogs/".$imagename);

        if (File::exists($sourcePath)) {
            File::copy($sourcePath, $destinationPath);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Image file not found in the temporary directory',
            ], 404);
        }


        return response()->json([
            'status'=>true,
            'message'=>'Blog added successfully',
            'data'=>$blog
        ]);
    }
    //this will update the blog
    public function updateStore($id, Request $request){
        $blog = Blog::find($id);
        if($blog==null){
            
                return response()->json([
                    'status'=>false,
                    'message'=>'Blog not found',
                    
                ]);
            
        }
        $validator= Validator::make($request->all(),[
            'title'=>'required|min:10',
            'author'=>'required|min:3'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'message'=>'please fix the errors',
                'errors'=>$validator->errors()
            ]);
        }
        $image_id = $request->image_id;
        $tempImage_Det = TempImage::find($image_id);
        if(!empty($tempImage_Det)){
            $imageExtArray = explode('.',$tempImage_Det->name);
            $ext = last($imageExtArray);
            $imagename = time()."." .$ext;
        }

       
        $blog->title=$request->title;
        $blog->author=$request->author;
        $blog->description=$request->description;
        $blog->shortDesc= $request->shortDesc;
        $blog->image=$imagename;
        $blog->save();
        $sourcePath = public_path('uploads/temp/'.$tempImage_Det->name) ;
        $destinationPath = public_path("uploads/blogs/".$imagename);

        if (File::exists($sourcePath)) {
            File::copy($sourcePath, $destinationPath);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Image file not found in the temporary directory',
            ], 404);
        }


        return response()->json([
            'status'=>true,
            'message'=>'Blog added successfully',
            'data'=>$blog
        ]);

    }
    //this will destroy the blog
    public function destroy(){

    }
}
