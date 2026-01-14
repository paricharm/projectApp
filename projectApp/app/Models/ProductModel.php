<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    use HasFactory;
    protected $table = 'products';

    protected $fillable = ['unique_id',"title","link","downloads","size","created","version","license","language","requirement","release","rating","subcategory","overview","info",'image','subcat_id','description'];

    public function subcategories()
    {
        return $this->belongsTo(SubCategoryModel::class,'subcat_id','unique_id');
    }
}
