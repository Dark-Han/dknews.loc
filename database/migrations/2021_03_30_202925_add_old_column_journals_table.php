<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOldColumnJournalsTable extends Migration
{
    public function up()
    {
        Schema::table('journals', function (Blueprint $table) {
            $table->boolean('old')->default(false);
        });
    }

    public function down()
    {
        Schema::table('', function (Blueprint $table) {
            //
        });
    }
}