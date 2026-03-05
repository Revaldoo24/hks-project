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
        Schema::table('subholdings', function (Blueprint $table) {
            $table->string('support_email')->nullable()->after('whatsapp_url');
            $table->string('support_phone')->nullable()->after('support_email');
            $table->text('office_address')->nullable()->after('support_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subholdings', function (Blueprint $table) {
            $table->dropColumn([
                'support_email',
                'support_phone',
                'office_address',
            ]);
        });
    }
};
