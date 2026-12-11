<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profit_distributions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->date('distribution_date');
            $table->foreignId('treasury_id')->constrained('treasuries')->cascadeOnDelete();
            $table->enum('currency', ['EGP', 'EUR'])->default('EGP');
            $table->decimal('total_amount', 15, 2);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('profit_distribution_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('profit_distribution_id')->constrained('profit_distributions')->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('admins')->cascadeOnDelete();
            $table->foreignId('expense_id')->nullable()->constrained('expenses')->nullOnDelete();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profit_distribution_items');
        Schema::dropIfExists('profit_distributions');
    }
};
