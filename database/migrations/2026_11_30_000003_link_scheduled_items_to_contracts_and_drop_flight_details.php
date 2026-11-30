<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scheduled_items', function (Blueprint $table): void {
            $table->foreignId('contract_tracker_id')
                ->nullable()
                ->after('admin_id')
                ->constrained('contract_trackers')
                ->cascadeOnDelete();

            $table->foreignId('installment_id')
                ->nullable()
                ->after('contract_tracker_id')
                ->constrained('installments')
                ->cascadeOnDelete();
        });

        if (Schema::hasColumn('contract_trackers', 'flight_details')) {
            Schema::table('contract_trackers', function (Blueprint $table): void {
                $table->dropColumn('flight_details');
            });
        }
    }

    public function down(): void
    {
        Schema::table('scheduled_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('installment_id');
            $table->dropConstrainedForeignId('contract_tracker_id');
        });

        if (! Schema::hasColumn('contract_trackers', 'flight_details')) {
            Schema::table('contract_trackers', function (Blueprint $table): void {
                $table->text('flight_details')->nullable()->after('embassy_appointment');
            });
        }
    }
};
