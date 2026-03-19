<?php

namespace Frukt\Frushop\Models;

use Model;

/**
 * Model
 */
class Category extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    use \Winter\Storm\Database\Traits\SoftDelete;

    use \Winter\Storm\Database\Traits\NestedTree;

    use \Winter\Storm\Database\Traits\Sluggable;

    public $slugs = ['slug' => 'title'];

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'frukt_frushop_categories';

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
        'products' => [
            \Frukt\Frushop\Models\Product::class,
            'table' => 'frukt_frushop_category_product']
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}




















