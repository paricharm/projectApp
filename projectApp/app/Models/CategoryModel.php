<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = ['name','icon','unique_id'];  

    public function subcategories()
    {
        return $this->hasMany(SubCategoryModel::class, 'cat_id', 'unique_id');
    }

    
}
