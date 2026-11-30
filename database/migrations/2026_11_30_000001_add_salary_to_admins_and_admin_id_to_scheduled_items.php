<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table): void {
            $table->decimal('monthly_salary', 12, 2)->nullable()->after('phone');
            $table->enum('salary_currency', ['EGP', 'EUR'])->default('EGP')->after('monthly_salary');
        });

        Schema::table('scheduled_items', function (Blueprint $table): void {
            $table->foreignId('admin_id')
                ->nullable()
                ->after('supplier_id')
                ->constrained('admins')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('scheduled_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('admin_id');
        });

        Schema::table('admins', function (Blueprint $table): void {
            $table->dropColumn(['monthly_salary', 'salary_currency']);
        });
    }
};
