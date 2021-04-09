<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCategoryIdBanners extends Migration
{
    public function up()
    {
        Schema::table('banners_web', function (Blueprint $table) {
            $table->integer('category_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('', function (Blueprint $table) {
            //
        });
    }
}