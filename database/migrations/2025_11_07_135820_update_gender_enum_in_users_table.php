<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Modify the ENUM column to add the new option
        DB::statement("ALTER TABLE users MODIFY gender ENUM('male', 'female', 'other', 'not_prefer_to_say') DEFAULT 'not_prefer_to_say'");
    }

    public function down(): void
    {
        // Revert back (remove the new option)
        DB::statement("ALTER TABLE users MODIFY gender ENUM('male', 'female', 'other') DEFAULT 'other'");
    }
};
