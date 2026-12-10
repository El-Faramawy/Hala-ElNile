<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table): void {
            $table->string('italy_phone')->nullable()->after('email');
            $table->string('italy_whatsapp')->nullable()->after('italy_phone');
            $table->string('italy_email')->nullable()->after('italy_whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table): void {
            $table->dropColumn(['italy_phone', 'italy_whatsapp', 'italy_email']);
        });
    }
};
