<?php namespace Frukt\Plushki\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class BuilderTableCreateFruktPlushki extends Migration
{
    public function up()
{
    Schema::create('frukt_plushki_', function($table)
    {
        $table->engine = 'InnoDB';
        $table->integer('id')->unsigned();
        $table->string('name')->nullable();
        $table->string('email')->nullable();
        $table->text('message')->nullable();
        $table->timestamp('created_at')->nullable();
        $table->timestamp('updated_at')->nullable();
        $table->primary(['id']);
    });
}

public function down()
{
    Schema::dropIfExists('frukt_plushki_');
}
}
