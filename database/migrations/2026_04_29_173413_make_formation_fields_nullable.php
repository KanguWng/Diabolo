<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE formations MODIFY institution VARCHAR(255) NULL');
        DB::statement('ALTER TABLE formations MODIFY startDate DATE NULL');
        DB::statement('ALTER TABLE formations MODIFY endDate DATE NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE formations MODIFY institution VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE formations MODIFY startDate DATE NOT NULL');
        DB::statement('ALTER TABLE formations MODIFY endDate DATE NOT NULL');
    }
};