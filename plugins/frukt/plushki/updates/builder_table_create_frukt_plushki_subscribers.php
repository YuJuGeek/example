<?php namespace Frukt\Plushki\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class BuilderTableCreateFruktPlushkiSubscribers extends Migration
{
    public function up()
{
    Schema::create('frukt_plushki_subscribers', function($table)
    {
        $table->engine = 'InnoDB';
        $table->increments('id')->unsigned();
        $table->string('email')->nullable();
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
        $table->timestamp('deleted_at')->nullable();
    });
}

public function down()
{
    Schema::dropIfExists('frukt_plushki_subscribers');
}
}
