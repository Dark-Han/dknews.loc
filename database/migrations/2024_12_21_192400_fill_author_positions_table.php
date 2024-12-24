<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        DB::table('author_positions')
            ->insert([
                ['name'=>''],
                ['name'=>'Корреспондент'],
                ['name'=>'Редактор'],
                ['name'=>'Шеф-редактор'],
                ['name'=>'Заместитель главного редактора'],
                ['name'=>'Главный редактор'],
                ['name'=>'Журналист'],
                ['name'=>'Эксперт'],
            ]);
    }

    public function down(): void
    {
        DB::table('author_positions')->delete();
    }
};
