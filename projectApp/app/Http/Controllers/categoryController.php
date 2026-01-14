<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use Illuminate\Http\Request;

class categoryController extends Controller
{
     public function cate()
    {
        $data = CategoryModel::all();
        return view('admin.categories.all_categories', ['data' => $data]);
    }
    public function addcate(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'icon' => 'required',
        ]);
        CategoryModel::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'unique_id' => uniqid()
        ]);

        return redirect('admin/categories', 302)->with('success', 'Categories Created Successfully');
    }
    public function editCategory(string $id)
    {
        $category = CategoryModel::where('unique_id',$id)->get();
        // return $category[0]['unique_id'];
        return view('admin.categories.manage',['data'=>$category]);
    }
    public function updateCategory(Request $request,string $id)
    {
        $data = $request->validate([
            'name'=>'required',
            'icon'=>"required",
        ]);
        $category = CategoryModel::where('unique_id',$id)->update($data);
        if($category)
        {
            return redirect()->route('categories')->with('success','Category Updated Successfully');
        }
    }
    public function deleteCategory(Request $request,string $id)
    {   
        $data = CategoryModel::where('unique_id',$id)->delete();
        if($data)
        {
            return redirect()->route('categories')->with('success','Category Removed Successfully');
        }
    }
}
