<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('servicios', 'imagen')) {
            Schema::table('servicios', function (Blueprint $table) {
                $table->string('imagen')->nullable()->after('descripcion');
            });
        }

        if (!Schema::hasColumn('productos', 'imagen')) {
            Schema::table('productos', function (Blueprint $table) {
                $table->string('imagen')->nullable()->after('precio');
            });
        }
    }
};
