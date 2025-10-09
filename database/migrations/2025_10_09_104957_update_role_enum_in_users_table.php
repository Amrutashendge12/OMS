<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update the 'role' enum to include 'teamleader' and 'branch_manager'
        DB::statement("
            ALTER TABLE users 
            MODIFY role ENUM(
                'super_admin', 
                'admin', 
                'company_owner', 
                'hr', 
                'employee', 
                'teamleader', 
                'branch_manager'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        // Revert back to the original enum without 'teamleader' and 'branch_manager'
        DB::statement("
            ALTER TABLE users 
            MODIFY role ENUM(
                'super_admin', 
                'admin', 
                'company_owner', 
                'hr', 
                'employee'
            ) NOT NULL
        ");
    }
};
