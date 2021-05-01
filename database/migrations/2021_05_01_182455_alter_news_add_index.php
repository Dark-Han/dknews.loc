<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterNewsAddIndex extends Migration
{
    public function up()
    {
        Schema::table('news', function (Blueprint $table) {
            $table->index(['date_st', 'category_id','language_id']);
        });
    }

    public function down()
    {
        Schema::table('', function (Blueprint $table) {
            //
        });
    }
}