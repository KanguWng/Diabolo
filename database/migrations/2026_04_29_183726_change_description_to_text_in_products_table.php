<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE products MODIFY description TEXT NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE products MODIFY description VARCHAR(255) NULL');
    }
};