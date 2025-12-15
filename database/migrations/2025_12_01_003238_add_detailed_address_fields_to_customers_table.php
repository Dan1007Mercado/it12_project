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
        Schema::table('customers', function (Blueprint $table) {
            $table->string('block')->after('address');
            $table->string('street')->after('block');
            $table->string('barangay')->after('street');
            $table->string('city')->after('barangay');
            $table->string('province')->after('city');
            $table->string('zip_code')->after('province');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['block', 'street', 'barangay', 'city', 'province', 'zip_code']);
        });
    }
};
