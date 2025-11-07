<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\imageupload;

class ImageController extends Controller
{
    //
    function uploading(){
        return view('Image.upload');
    }

    function retrieveImage(){
        $data = imageupload::all();
        return view('Image.retrieve', compact('data'));
    }

    function uploadimage(Request $request){
        $request->validate([
            'title'=>'required',
            'Upload'=>'required|image|mimes:jpeg,png,PNG,jpg,gif,svg|max:2048'   //image
        ],
        [
            'title.required' => 'Please provide image title',
            'Upload.required' => 'Please provide an image file',
            'Upload.image' => 'The file must be an image',
            'Upload.mimes' => 'Only jpeg, png, jpg, gif, svg files are allowed',
            'Upload.max' => 'Sorry! Maximum allowed size for an image is 2MB'
        ]);

        $object = new imageupload();
        $object->title = $request->input('title');
        if($request-> hasfile('Upload')){
            $file = $request->file('Upload');

            $name = $file->getClientOriginalName();

            $filename = "public/assets/images/". $name;
            $file->move('public/assets/images/', $filename);
            $object->image_path = $filename;
        }
        $object->save();

        //the down line can be used to return the text message after successful image upload
        //return redirect()->back()->with('success','Image Uploaded Successfully');

        //the down line can be used to return the image which the user has uploaded
        //return redirect()->back()->with('success', $filename);

        // return redirect()->action([ImageController::class, 'retrieveImage']);
        return redirect()->action("App\Http\Controllers\ImageController@retrieveImage");
    }
}
