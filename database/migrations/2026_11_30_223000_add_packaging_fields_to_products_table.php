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
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'eligible_boxes')) {
                    $table->json('eligible_boxes')->nullable()->after('monogram_price');
                }
                if (!Schema::hasColumn('products', 'default_box')) {
                    $table->string('default_box', 100)->nullable()->after('eligible_boxes');
                }
                if (!Schema::hasColumn('products', 'packaging_inclusions')) {
                    $table->json('packaging_inclusions')->nullable()->after('default_box');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('products', 'eligible_boxes')) $cols[] = 'eligible_boxes';
                if (Schema::hasColumn('products', 'default_box')) $cols[] = 'default_box';
                if (Schema::hasColumn('products', 'packaging_inclusions')) $cols[] = 'packaging_inclusions';
                if (!empty($cols)) $table->dropColumn($cols);
            });
        }
    }
};
