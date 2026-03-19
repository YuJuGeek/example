<?php namespace Frukt\Frushop\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class BuilderTableCreateFruktFrushopOffers extends Migration
{
    public function up()
{
    Schema::create('frukt_frushop_offers', function($table)
    {
        $table->engine = 'InnoDB';
        $table->increments('id')->unsigned();
        $table->smallInteger('quantity')->nullable();
        $table->decimal('price', 10, 2)->nullable();
        $table->boolean('is_active');
        $table->integer('product_id')->nullable();
    });
}

public function down()
{
    Schema::dropIfExists('frukt_frushop_offers');
}
}
