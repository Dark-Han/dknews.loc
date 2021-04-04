<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOldColumnToNewsTable extends Migration
{
    public function up()
    {
        Schema::table('news', function (Blueprint $table) {
            $table->boolean('old')->default(false);
        });
    }

    public function down()
    {
        Schema::table('news', function (Blueprint $table) {
            //
        });
    }
}