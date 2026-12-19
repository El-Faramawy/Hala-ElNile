<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contract_trackers', function (Blueprint $table): void {
            $table->boolean('is_supplier_settled')->default(false)->after('supplier_cost_eur');
        });
    }

    public function down(): void
    {
        Schema::table('contract_trackers', function (Blueprint $table): void {
            $table->dropColumn('is_supplier_settled');
        });
    }
};
