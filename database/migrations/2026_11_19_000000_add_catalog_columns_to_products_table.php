<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('code', 12)->nullable()->unique()->after('id');
            $table->string('manufacturer', 100)->nullable()->after('description');
            $table->string('photo', 1000)->nullable()->after('manufacturer');
            $table->decimal('cost', 7, 2)->nullable()->after('price');
            $table->integer('inventory_quantity')->default(0)->after('cost');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn([
                'code',
                'manufacturer',
                'photo',
                'cost',
                'inventory_quantity',
            ]);
        });
    }
};
