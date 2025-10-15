<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('template_items', function (Blueprint $table) {
            // Add missing fields for template items
            $table->decimal('estimated_daily_qty', 15, 3)->nullable()->after('default_quantity');
            $table->integer('duration')->default(0)->after('estimated_daily_qty');
            $table->unsignedBigInteger('predecessor')->nullable()->after('duration');
            $table->string('dependency_type', 50)->default('end_to_start')->after('predecessor');
            $table->integer('lag')->default(0)->after('dependency_type');
            $table->text('notes')->nullable()->after('lag');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('template_items', function (Blueprint $table) {
            $table->dropColumn([
                'estimated_daily_qty',
                'duration',
                'predecessor',
                'dependency_type',
                'lag',
                'notes'
            ]);
        });
    }
};
