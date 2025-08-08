<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = ['id'];

    // Query scope
	public function scopeFilter($query, array $filters){
		$query->when($filters['name'] ?? false, function($query, $name){
			return $query->where('name', 'like', '%' . $name . '%');
		});

        $query->when($filters['variant'] ?? false, function($query, $variant){
			return $query->where('variant', 'like', '%' . $variant . '%');
		});
	}

    // Many to many
    public function categories(){
        return $this->belongsToMany(Category::class, 'product_categories');
    }

    public function product_categories(){
        return $this->hasMany(ProductCategory::class);
    }

    public function manufacturer(){
        return $this->belongsTo(Manufacturer::class);
    }
}
