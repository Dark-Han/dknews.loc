<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterIdColumnDispositionTable extends Migration
{
    public function up()
    {
        Schema::table('dispositions', function (Blueprint $table) {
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