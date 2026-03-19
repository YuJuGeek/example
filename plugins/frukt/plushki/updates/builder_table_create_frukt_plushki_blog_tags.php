<?php namespace Frukt\Plushki\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class BuilderTableCreateFruktPlushkiBlogTags extends Migration
{
    public function up()
{
    Schema::create('frukt_plushki_blog_tags', function($table)
    {
        $table->engine = 'InnoDB';
        $table->increments('id')->unsigned();
        $table->string('name')->nullable();
        $table->string('slug')->nullable();
    });
}

public function down()
{
    Schema::dropIfExists('frukt_plushki_blog_tags');
}
}
