<?php

namespace App\Http\Controllers;

use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\ProductModel;
use App\Models\SubCategoryModel;
use Illuminate\Http\Request;

class frontendController extends Controller
{
    public function show()
    {
        $category = CategoryModel::all();
        $data = CategoryModel::with(['subcategories.products'])->get();
        // return $data;
        return view('frontend.index',['category'=>$category,'data'=>$data]);
    }
    public function category(Request $request,string $id)
    {
        
        $category = CategoryModel::all();
        $product = ProductModel::paginate(5);
        $sub = SubCategoryModel::where('cat_id',$id)->get();
        $data = CategoryModel::where('unique_id',$id)->with(['subcategories'])->get();


        $unique_ids = $data->flatMap(function ($category) {
            return $category->subcategories->pluck('unique_id');
        })->values()->all();
        $pr = ProductModel::whereIn('subcat_id',$unique_ids)->paginate(1)->withQueryString();

        
        $subcat = collect($request->all())->except('page')->keys()->all();
        $filterSubCatProduct = SubCategoryModel::whereIn('unique_id',$subcat)->with('products')->paginate(1)->withQueryString();

    // return $filterSubCatProduct;
        return view('frontend.category',compact(['category','data','sub','product','pr','subcat','filterSubCatProduct']));
    }
    
    public function proinfo(string $id)
    {
        $category = CategoryModel::all();
        $product = ProductModel::where('unique_id',$id)->get();
        $subcat_id='';
        foreach($product as $item)
        {
            $subcat_id = $item->subcat_id;
        }
        $related = ProductModel::where('subcat_id', $subcat_id)
                              ->with('subcategories')
                              ->where('unique_id', '!=', $id)
                              ->take(4)
                              ->get();
        // return $related;
        return view('frontend.about',compact(['category','product','related']));
    }
    
    public function addcomment(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'message'=>'required'
        ]);
        $comment = CommentModel::create([
            'username'=>$request->name,
            'email'=>$request->email,
            'message'=>$request->message,
            'pro_id'=>$request->pro_id,
        ]);
        if($comment)
        {
            return redirect()->back()->with('success','Thank You for valuable comment');
        }
    }
    
    public function search(Request $request)
    {
        $category = CategoryModel::all();
        $query = $request->input('search');

        $products = ProductModel::where('title', 'like', '%' . $query . '%')
            ->orWhere('overview', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->get();

        return view('frontend.filter',compact(['products','category']));
    }
}
