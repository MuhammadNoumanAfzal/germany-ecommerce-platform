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
                if (!Schema::hasColumn('products', 'is_monogrammable')) {
                    $table->boolean('is_monogrammable')->default(true)->after('in_stock');
                }
                if (!Schema::hasColumn('products', 'monogram_price')) {
                    $table->decimal('monogram_price', 10, 2)->default(0.00)->after('is_monogrammable');
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'has_monogram')) {
                    $table->boolean('has_monogram')->default(false)->after('items');
                }
                if (!Schema::hasColumn('orders', 'has_gift_packaging')) {
                    $table->boolean('has_gift_packaging')->default(false)->after('has_monogram');
                }
                if (!Schema::hasColumn('orders', 'gift_packaging_type')) {
                    $table->string('gift_packaging_type', 100)->nullable()->after('has_gift_packaging');
                }
                if (!Schema::hasColumn('orders', 'gift_packaging_fee')) {
                    $table->decimal('gift_packaging_fee', 10, 2)->default(0.00)->after('gift_packaging_type');
                }
                if (!Schema::hasColumn('orders', 'gift_recipient_name')) {
                    $table->string('gift_recipient_name', 150)->nullable()->after('gift_packaging_fee');
                }
                if (!Schema::hasColumn('orders', 'gift_message')) {
                    $table->text('gift_message')->nullable()->after('gift_recipient_name');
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
                if (Schema::hasColumn('products', 'is_monogrammable')) $cols[] = 'is_monogrammable';
                if (Schema::hasColumn('products', 'monogram_price')) $cols[] = 'monogram_price';
                if (!empty($cols)) $table->dropColumn($cols);
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('orders', 'has_monogram')) $cols[] = 'has_monogram';
                if (Schema::hasColumn('orders', 'has_gift_packaging')) $cols[] = 'has_gift_packaging';
                if (Schema::hasColumn('orders', 'gift_packaging_type')) $cols[] = 'gift_packaging_type';
                if (Schema::hasColumn('orders', 'gift_packaging_fee')) $cols[] = 'gift_packaging_fee';
                if (Schema::hasColumn('orders', 'gift_recipient_name')) $cols[] = 'gift_recipient_name';
                if (Schema::hasColumn('orders', 'gift_message')) $cols[] = 'gift_message';
                if (!empty($cols)) $table->dropColumn($cols);
            });
        }
    }
};
