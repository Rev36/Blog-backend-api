<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Tempimage;

class TempImageController extends Controller
{
    //
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'image'=>'required|image'

        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'message'=>"please fix the errors",
                'errors'=> $validator->errors()
            ]);
        }
        $ext='';
        $image=$request->image;
        if(!empty($image)){
            $ext = $image->getClientOriginalExtension();
        }
        $image_name= time().'.'.$ext;

        $model = new TempImage();
        $model->name=$image_name;
        $model->save();
        //Move image in temp directory
        if($model){
            $image->move(public_path('uploads/temp'),$image_name);
        }
        return response()->json([
            "status" => "true",
            "message" =>"Image Uploaded Successfully",
            "image"=>$model,
        ]);
        
    }
}
