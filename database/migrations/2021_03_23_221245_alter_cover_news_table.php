<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCoverNewsTable extends Migration
{
    public function up()
    {
        Schema::table('news', function (Blueprint $table) {
            $table->renameColumn('cover','cover1');
            $table->string('cover2',255)->default('');
        });
    }

    public function down()
    {
        Schema::table('news', function (Blueprint $table) {
            //
        });
    }
}