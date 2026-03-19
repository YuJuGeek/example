<?php

namespace Frukt\Frushop\Models;

use Model;

/**
 * Model
 */
class Product extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    use \Winter\Storm\Database\Traits\SoftDelete;

    use \Winter\Storm\Database\Traits\Sluggable;

    public $slugs = ['slug' => 'title'];

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'frukt_frushop_products';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Attribute names to encode and decode using JSON.
     */
    public $jsonable = [];

    public $belongsToMany = [
        'categories' => [
            Category::class,
            'table' => 'frukt_frushop_category_product']
    ];

    public $hasMany = [
        'offers' => Offer::class,
    ];

    public function scopeFilterCategories($query, $filtered)
    {
        return $query->whereHas('categories', function ($q) use ($filtered) {
            $q->whereIn('category_id', $filtered);
        });
    }
}


















