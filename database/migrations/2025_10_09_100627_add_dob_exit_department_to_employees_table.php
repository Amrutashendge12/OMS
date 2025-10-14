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
        Schema::table('employees', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('designation'); // Employee's birth date
            $table->string('department', 150)->nullable()->after('salary');  // Employee's department
            $table->date('exit_date')->nullable()->after('join_date');       // Employee's exit date
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['date_of_birth', 'department', 'exit_date']);
        });
    }
};
