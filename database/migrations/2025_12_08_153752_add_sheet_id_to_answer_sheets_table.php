<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('answer_sheets', function (Blueprint $table) {
            if (!Schema::hasColumn('answer_sheets', 'sheet_id')) {
                $table->integer('sheet_id')->nullable()->after('id')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('answer_sheets', function (Blueprint $table) {
            $table->dropColumn('sheet_id');
        });
    }
};
