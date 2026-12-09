<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employee_code', 30)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->unique();
            $table->string('phone', 30);
            $table->string('gender', 20)->default('male'); // male, female, other
            $table->date('date_of_birth')->nullable();
            $table->string('nid_number', 30)->nullable();
            $table->string('tin_number', 30)->nullable();
            $table->string('tax_category', 30)->default('general'); // general, female_senior, freedom_fighter, disabled
            $table->string('marital_status', 20)->nullable();
            $table->string('blood_group', 10)->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();

            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->foreignId('designation_id')->constrained()->restrictOnDelete();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->foreignId('shift_id')->constrained()->restrictOnDelete();
            $table->foreignId('reporting_manager_id')->nullable()->constrained('employees')->nullOnDelete();

            $table->date('joining_date');
            $table->date('confirmation_date')->nullable();
            $table->string('employment_type', 30)->default('permanent'); // permanent, probation, contractual
            $table->string('status', 30)->default('active'); // active, on_leave, resigned, terminated

            // Bangladesh Bank & MFS (bKash/Nagad/Rocket) details
            $table->string('payment_method', 20)->default('bank'); // bank, bkash, nagad, rocket, cash
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_account_no', 50)->nullable();
            $table->string('bank_routing_no', 30)->nullable();
            $table->string('mfs_number', 30)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
