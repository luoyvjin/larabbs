<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * 头像以 base64 data-url 存储，体积远超 varchar(255)，改用 TEXT。
     * Laravel 9 的 ->change() 依赖 doctrine/dbal，这里直接用原生 SQL，避免引入额外依赖。
     */
    public function up()
    {
        DB::statement('ALTER TABLE users MODIFY avatar TEXT NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE users MODIFY avatar VARCHAR(255) NULL');
    }
};
