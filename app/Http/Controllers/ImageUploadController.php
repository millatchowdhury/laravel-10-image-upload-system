<?php

namespace App\Http\Controllers;

use App\Models\ImageUploadSystem;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ImageUploadController extends Controller
{
    public function index(){
        $image = ImageUploadSystem::all();
        return view('image_upload_sys.index', compact('image'));
    }

    public function create(){
        return view('image_upload_sys.create');
    }

    public function store(Request $request){
        if($request->hasFile('image')){
            $image = $request->image;
            $imageName = time().'-'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);

            // (ami jodi $request->file('image')->store('images', 'public');
            //     use kori tahole storage ar modde file upload hobe. jehetu browser public 
            //     folder access korte pare, tai image show korbe na. tokhon php artisan 
            //     storage:link command chalate hobe. tahole storage ar modde thaka upload foder
            //     ar akta copy public folder a create hobe. akn image browser a show korbe
            // )

            // $imageUploaSys = new ImageUploadSystem();
            // $imageUploaSys->product_name = $request->product_name;
            // $imageUploaSys->image = $imageName;
            // $imageUploaSys->save();

            ImageUploadSystem::create([
            'product_name' => $request->image_name,
            'image' => $imageName
            ]);
        }

        return redirect()->route('image.index');

        
    }

    public function edit($id){
        $image = ImageUploadSystem::find($id);
        return view('image_upload_sys.edit', compact('image'));
    }

    public function update($id, Request $request){
        $imageup = ImageUploadSystem::find($id);

        $deleteOldImage = 'images/'.$imageup->image;
        $imageName = '';
        if($request->hasFile('image')){
            $image = $request->image;
            if(file_exists($deleteOldImage)){
                File::delete($deleteOldImage);
            }
            $imageName = time().'-'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
        }else{
            $imageName = $imageup->image;
        }

        
        $imageup->update([
            'product_name' => $request->image_name,
            'image' => $imageName
        ]);

        return redirect()->route('image.index');
    }

    public function delete($id){
        $deleteImage = ImageUploadSystem::find($id);
        $deleteOldImage = 'images/'.$deleteImage->image;
        if(file_exists($deleteOldImage)){
            File::delete($deleteOldImage);
        }
        $deleteImage->delete();

        Session::flash('message', 'Image Deleted Successfully !..');
        return redirect()->route('image.index');
    }
}
