<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteInfoTable extends Migration
{
    public function up()
    {
        Schema::create('site_info', function (Blueprint $table) {
            $table->increments('id');
            $table->text('text');
            $table->smallInteger('site_info_type_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('site_info');
    }
}