<?php namespace Frukt\Plushki\Models;

use Model;

/**
 * Model
 */
class BlogTag extends Model
{
    use \Winter\Storm\Database\Traits\Validation;
    use \Winter\Storm\Database\Traits\Sluggable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    protected $fillable = ['name'];

    /**
     * @var array Generate slugs for these attributes.
     */
    protected $slugs = ['slug' => 'name'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'frukt_plushki_blog_tags';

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
        'posts' => [
            BlogPost::class,
            'table' => 'frukt_plushki_posts_tags',
            'key' => 'blog_tag_id',
            'otherKey' => 'blog_post_id',
        ],
    ];
}
