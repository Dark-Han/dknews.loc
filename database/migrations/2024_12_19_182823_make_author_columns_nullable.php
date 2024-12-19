<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            $table->string('biography', 500)->nullable()->change();
            $table->string('education', 500)->nullable()->change();
            $table->string('certificates_and_awards', 500)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            $table->string('biography', 500)->change();
            $table->string('education', 500)->change();
            $table->string('certificates_and_awards', 500)->change();
        });
    }
};
