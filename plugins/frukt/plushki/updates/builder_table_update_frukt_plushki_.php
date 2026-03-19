<?php namespace Frukt\Plushki\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class BuilderTableUpdateFruktPlushki extends Migration
{
    public function up()
{
    Schema::table('frukt_plushki_', function($table)
    {
        $table->increments('id')->change();
    });
}

public function down()
{
    Schema::table('frukt_plushki_', function($table)
    {
        $table->integer('id')->change();
    });
}
}
