<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategoryModel extends Model
{
    use HasFactory;

    protected $table = 'subcategories';

    protected $fillable = ['name','unique_id','cat_id','icon'];

    public function category()
    {
        return $this->belongsTo(CategoryModel::class, 'cat_id', 'unique_id');
    }
    public function products()
    {
        return $this->hasMany(ProductModel::class,'subcat_id','unique_id');
    }
}
