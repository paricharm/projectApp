<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use App\Models\SubCategoryModel;
use Illuminate\Http\Request;

class subcategoryController extends Controller
{
    public function show()
    {
        $subcategories = SubCategoryModel::with('category')->get();
        // return $subcategories;
        return view('admin.subcategories.allsub',['data'=>$subcategories]);
    }
    public function add()
    {
       $category = CategoryModel::all();
       return view('admin.subcategories.add',['data'=>$category]);
    }
    public function addsubcat(Request $request)
    {
        $data = $request->validate([
            'name'=>'required',
            'icon'=>'required',
            'category'=>"required"
        ]);
        SubCategoryModel::create([
            'name'=>$request->name,
            'icon'=>$request->icon,
            'cat_id'=>$request->category,
            'unique_id'=>uniqid(),
        ]);

        return redirect()->route('subcategories')->with('success','New Sub Category Created');
    }
    public function edit(string $id)
    {
        $category = CategoryModel::all();
        $data = SubCategoryModel::with('category')->where('unique_id',$id)->get();
        // return $data;
        return view('admin.subcategories.manage',['data'=>$data,'category'=>$category]);
    }
    public function update(Request $request,string $id)
    {
        $data = $request->validate([
            'name'=>'required',
            'icon'=>'required',
            'category'=>"required"
        ]);
        SubCategoryModel::where('unique_id',$id)->update([
            'name'=>$request->name,
            'icon'=>$request->icon,
            'cat_id'=>$request->category,
        ]);
        return redirect()->route('subcategories')->with('success','Sub Category Updated Successfully');
    }
    public function deleteSub(string $id)
    {
        SubCategoryModel::where('unique_id',$id)->delete();
        return redirect()->route('subcategories')->with('success','Sub Category deleted successfully');
    }
}
