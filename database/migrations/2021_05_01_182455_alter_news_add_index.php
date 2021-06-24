<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterNewsAddIndex extends Migration
{
    public function up()
    {
        Schema::table('news', function (Blueprint $table) {
            $table->index(['category_id','language_id','date_st']);
        });
    }

    public function down()
    {
        Schema::table('', function (Blueprint $table) {
            //
        });
    }
}