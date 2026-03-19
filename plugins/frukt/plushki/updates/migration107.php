<?php

namespace Frukt\Plushki\Updates;

use Winter\Storm\Support\Facades\Schema;
use Winter\Storm\Database\Schema\Blueprint;
use Winter\Storm\Database\Updates\Migration;

class Migration107 extends Migration
{
    public function up()
    {
        Schema::create('frukt_plushki_posts_tags', function ($table)
        {
            $table->integer('blog_post_id')->unsigned();
            $table->integer('blog_tag_id')->unsigned();
            $table->primary(['blog_post_id', 'blog_tag_id']);
            });
    }

    public function down()
    {
        Schema::drop('frukt_plushki_posts_tags');
    }
}