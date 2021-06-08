<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsPreviewTable extends Migration
{
    public function up()
    {
        Schema::create('news_preview', function (Blueprint $table) {
            $table->increments('id');
            $table->text('text');
            $table->string('title');
            $table->dateTime('date_st');
        });
    }

    public function down()
    {
        Schema::dropIfExists('news_preview');
    }
}