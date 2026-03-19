<?php namespace Frukt\Plushki\Models;

use Model;

/**
 * Model
 */
class BlogPost extends Model
{
    use \Winter\Storm\Database\Traits\Validation;
    use \Winter\Storm\Database\Traits\SoftDelete;
    use \Winter\Storm\Database\Traits\Sluggable;

    protected $dates = ['deleted_at', 'published_at'];

    /**
     * @var array Generate slugs for these attributes.
     */
    protected $slugs = ['slug' => 'title'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'frukt_plushki_blog_posts';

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
        'tags' => [
            BlogTag::class,
            'table' => 'frukt_plushki_posts_tags',
            'key' => 'blog_post_id',
            'otherKey' => 'blog_tag_id',
        ],
    ];

    public $attachOne = [
        'image' => \System\Models\File::class,
    ];

    public function scopePublished($query)
    {
        $query->where('is_published', true);
    }
}
