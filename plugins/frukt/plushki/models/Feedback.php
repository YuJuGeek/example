<?php namespace Frukt\Plushki\Models;

use Model;

/**
 * Model
 */
class Feedback extends Model
{
    use \Winter\Storm\Database\Traits\Validation;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'frukt_plushki_';

    protected $fillable = ['name', 'email', 'message'];

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Attribute names to encode and decode using JSON.
     */
    public $jsonable = [];
}
