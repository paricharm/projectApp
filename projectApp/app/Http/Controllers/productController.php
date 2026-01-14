<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use App\Models\SubCategoryModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class productController extends Controller
{
    public function show()
    {
        $data = ProductModel::with('subcategories')->orderBy('created_at','asc')->get();
        // return $data;
        return view('admin.products.product',['data'=>$data]);
    }
    public function add()
    {
        $sub = SubCategoryModel::all();
        return view('admin.products.add',['sub'=>$sub]);
    }
    public function addproduct(Request $request)
    {
        $request->validate([
            "name"=>"required",
            "url"=>"required",
            "download"=>"required|numeric",
            "size"=>"required",
            "creator"=>"required",
            "version"=>"required",
            "license"=>"required",
            "language"=>"required",
            "requirement"=>"required",
            "release"=>"required",
            "rating"=>"required",
            "subcategory"=>"required",
            "overview"=>"required",
            "info"=>"required",
            'image'=>"required|mimes:jpg,jpeg,png,webp|max:5000",
            'description'=>'required',
            
        ]);
        $file = $request->file('image');
        $path = $file->store('uploads','public');
        $product = ProductModel::create([
            'unique_id'=>uniqid(),
            'title'=>$request->name,
            'link'=>$request->url,
            'downloads'=>$request->download,
            'size'=>$request->size,
            'rating'=>$request->rating,
            'created'=>$request->creator,
            'version'=>$request->version,
            'license'=>$request->license,
            'language'=>$request->language,
            'subcat_id'=>$request->subcategory,
            'requirement'=>$request->requirement,
            'release'=>$request->release,
            'overview'=>$request->overview,
            'info'=>$request->info,
            'image'=>$path,
            'description'=>$request->description
        ]);
        if($product)
        {
            return redirect()->route('admin.product')->with('success','Product Created Successfully');
        }
    }
    public function edit(string $id)
    {   
        $sub = SubCategoryModel::all();
        $app = ProductModel::where('unique_id',$id)->get();
        return view('admin.products.manage',['data'=>$app,'sub'=>$sub]);
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name"=>"required",
            "url"=>"required",
            "download"=>"required|numeric",
            "size"=>"required",
            "creator"=>"required",
            "version"=>"required",
            "license"=>"required",
            "language"=>"required",
            "requirement"=>"required",
            "release"=>"required",
            "rating"=>"required",
            "subcategory"=>"required",
            "overview"=>"required",
            "info"=>"required",
            'image'=>"mimes:jpg,jpeg,png,webp|max:5000",
            'description'=>'required',
        ]);
        $file = $request->file('image');
        if(empty($file))
        {
            $product = ProductModel::where('unique_id',$id)->update([
            'title'=>$request->name,
            'link'=>$request->url,
            'downloads'=>$request->download,
            'size'=>$request->size,
            'rating'=>$request->rating,
            'created'=>$request->creator,
            'version'=>$request->version,
            'license'=>$request->license,
            'language'=>$request->language,
            'subcat_id'=>$request->subcategory,
            'requirement'=>$request->requirement,
            'release'=>$request->release,
            'overview'=>$request->overview,
            'info'=>$request->info,
            'description'=>$request->description
        ]);
        }else{
           $d = ProductModel::where('unique_id',$id)->get();
          
            foreach($d as $a)
            {
                
                if ($a->image && Storage::exists('public/' . $a->image)) 
                {
                    Storage::delete('public/' . $a->image);
                }   
                $path = $file->store('uploads','public');
                $product = ProductModel::where('unique_id',$id)->update([
                    'title'=>$request->name,
                    'link'=>$request->url,
                    'downloads'=>$request->download,
                    'size'=>$request->size,
                    'rating'=>$request->rating,
                    'created'=>$request->creator,
                    'version'=>$request->version,
                    'license'=>$request->license,
                    'language'=>$request->language,
                    'subcat_id'=>$request->subcategory,
                    'requirement'=>$request->requirement,
                    'release'=>$request->release,
                    'overview'=>$request->overview,
                    'info'=>$request->info,
                    'image'=>$path,
                    'description'=>$request->description
                ]);
            }
        }
        if($product)
        {
            return redirect()->route('admin.product')->with('success','Product Updated Successfully');
        }   
    }

    public function deletePro(string $id)
    {
        $delete = ProductModel::where('unique_id',$id)->delete();
        if($delete)
        {
            return redirect()->route('admin.product')->with('success','Product delete successfully');
        }
    }

}
