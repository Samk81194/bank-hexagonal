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
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('card_number')->nullable()->after('account_number');
            $table->string('cvv', 3)->nullable()->after('card_number');
            $table->boolean('card_active')->default(false)->after('cvv');
            $table->string('email')->nullable()->after('holder_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn(['card_number', 'cvv', 'card_active']);
        });
    }
};
