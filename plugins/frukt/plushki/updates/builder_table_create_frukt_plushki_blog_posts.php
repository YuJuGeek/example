<?php namespace Frukt\Plushki\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class BuilderTableCreateFruktPlushkiBlogPosts extends Migration
{
    public function up()
{
    Schema::create('frukt_plushki_blog_posts', function($table)
    {
        $table->engine = 'InnoDB';
        $table->increments('id')->unsigned();
        $table->string('title')->nullable();
        $table->string('slug')->nullable();
        $table->boolean('is_published');
        $table->timestamp('published_at')->nullable();
        $table->text('short')->nullable();
        $table->text('desc')->nullable();
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
        $table->timestamp('deleted_at')->nullable();
    });
}

public function down()
{
    Schema::dropIfExists('frukt_plushki_blog_posts');
}
}
