<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('address_label')->nullable();
            $table->text('address_detail')->nullable();
            $table->string('address_city')->nullable();
            $table->string('address_zip')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['address_label', 'address_detail', 'address_city', 'address_zip']);
        });
    }
};
