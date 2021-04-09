<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterIdBannersDispositions extends Migration
{
    public function up()
    {
        Schema::table('banner_dispositions', function (Blueprint $table) {
            $table->integer('id')->change();
        });
    }

    public function down()
    {
        Schema::table('', function (Blueprint $table) {
            //
        });
    }
}