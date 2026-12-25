<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('categories')
            && Schema::hasColumn('categories', 'label_ar')
            && ! Schema::hasColumn('categories', 'label')
        ) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->renameColumn('label_ar', 'label');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('categories')
            && Schema::hasColumn('categories', 'label')
            && ! Schema::hasColumn('categories', 'label_ar')
        ) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->renameColumn('label', 'label_ar');
            });
        }
    }
};
