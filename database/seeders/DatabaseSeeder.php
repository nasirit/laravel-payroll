<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeLoan;
use App\Models\Holiday;
use App\Models\LeaveType;
use App\Models\SalaryStructure;
use App\Models\Shift;
use App\Models\User;
use App\Services\PayrollService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@banglahr.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Farhana Yasmin (HR)',
            'email' => 'hr@banglahr.com',
            'password' => Hash::make('password123'),
            'role' => 'hr',
        ]);

        // Organization setup
        $eng = Department::create(['name' => 'Engineering', 'code' => 'ENG']);
        $hrDept = Department::create(['name' => 'Human Resources', 'code' => 'HR']);
        $fin = Department::create(['name' => 'Finance & Accounts', 'code' => 'FIN']);
        $ops = Department::create(['name' => 'Operations', 'code' => 'OPS']);

        $se = Designation::create(['title' => 'Senior Software Engineer', 'grade' => 'G-4']);
        $hrMgr = Designation::create(['title' => 'HR Manager', 'grade' => 'G-3']);
        $acc = Designation::create(['title' => 'Senior Accountant', 'grade' => 'G-4']);
        $exec = Designation::create(['title' => 'Operations Executive', 'grade' => 'G-6']);

        $dhaka = Branch::create([
            'name' => 'Dhaka Head Office',
            'code' => 'DHK-HQ',
            'city' => 'Dhaka',
            'address' => 'Gulshan-2, Dhaka 1212',
            'phone' => '02-9881234',
            'is_head_office' => true,
        ]);

        $ctg = Branch::create([
            'name' => 'Chattogram Regional Office',
            'code' => 'CTG-01',
            'city' => 'Chattogram',
            'address' => 'Agrabad C/A, Chattogram',
            'phone' => '031-712345',
        ]);

        $shift = Shift::create([
            'name' => 'Dhaka Corporate Shift',
            'start_time' => '09:00:00',
            'end_time' => '18:00:00',
            'grace_minutes' => 15,
            'weekend_days' => ['Friday', 'Saturday'],
            'is_default' => true,
        ]);

        // Bangladesh Public & Festival Holidays
        $year = now()->year;
        $holidays = [
            ['title' => 'International Mother Language Day', 'date' => "{$year}-02-21", 'type' => 'govt'],
            ['title' => 'Independence & National Day', 'date' => "{$year}-03-26", 'type' => 'govt'],
            ['title' => 'Pohela Boishakh (Bengali New Year)', 'date' => "{$year}-04-14", 'type' => 'festival'],
            ['title' => 'May Day', 'date' => "{$year}-05-01", 'type' => 'govt'],
            ['title' => 'Victory Day', 'date' => "{$year}-12-16", 'type' => 'govt'],
            ['title' => 'Christmas Day', 'date' => "{$year}-12-25", 'type' => 'govt'],
        ];
        foreach ($holidays as $h) {
            Holiday::create($h);
        }

        // Bangladesh Labour Act Leave Types
        LeaveType::create(['name' => 'Casual Leave', 'code' => 'CL', 'days_per_year' => 10, 'is_paid' => true]);
        LeaveType::create(['name' => 'Sick Leave', 'code' => 'SL', 'days_per_year' => 14, 'is_paid' => true]);
        LeaveType::create(['name' => 'Earned / Annual Leave', 'code' => 'EL', 'days_per_year' => 18, 'is_paid' => true, 'carry_forward' => true]);
        LeaveType::create(['name' => 'Maternity Leave', 'code' => 'ML', 'days_per_year' => 112, 'is_paid' => true, 'gender_specific' => 'female']);
        LeaveType::create(['name' => 'Leave Without Pay', 'code' => 'LWP', 'days_per_year' => 30, 'is_paid' => false]);

        // Sample Bangladeshi Employees
        $emp1User = User::create([
            'name' => 'Abdur Rahim',
            'email' => 'rahim@banglahr.com',
            'password' => Hash::make('password123'),
            'role' => 'employee',
        ]);

        $emp1 = Employee::create([
            'user_id' => $emp1User->id,
            'employee_code' => 'EMP-0001',
            'first_name' => 'Abdur',
            'last_name' => 'Rahim',
            'email' => 'rahim@banglahr.com',
            'phone' => '01711000001',
            'gender' => 'male',
            'nid_number' => '1992269123456',
            'tin_number' => '451234567890',
            'tax_category' => 'general',
            'department_id' => $eng->id,
            'designation_id' => $se->id,
            'branch_id' => $dhaka->id,
            'shift_id' => $shift->id,
            'joining_date' => '2023-01-15',
            'employment_type' => 'permanent',
            'status' => 'active',
            'payment_method' => 'bank',
            'bank_name' => 'Dutch-Bangla Bank PLC',
            'bank_branch' => 'Gulshan',
            'bank_account_no' => '1151010023456',
            'bank_routing_no' => '090261724',
        ]);
        SalaryStructure::create(array_merge(SalaryStructure::breakdownFromGross(120000), [
            'employee_id' => $emp1->id,
            'pf_employee_percent' => 8,
            'pf_employer_percent' => 8,
            'is_tax_applicable' => true,
            'is_overtime_eligible' => false,
            'effective_from' => '2023-01-15',
            'is_active' => true,
        ]));

        $emp2 = Employee::create([
            'employee_code' => 'EMP-0002',
            'first_name' => 'Nusrat',
            'last_name' => 'Jahan',
            'email' => 'nusrat@banglahr.com',
            'phone' => '01811000002',
            'gender' => 'female',
            'nid_number' => '1995269123457',
            'tin_number' => '551234567891',
            'tax_category' => 'female_senior',
            'department_id' => $fin->id,
            'designation_id' => $acc->id,
            'branch_id' => $dhaka->id,
            'shift_id' => $shift->id,
            'joining_date' => '2024-03-01',
            'employment_type' => 'permanent',
            'status' => 'active',
            'payment_method' => 'bank',
            'bank_name' => 'BRAC Bank PLC',
            'bank_branch' => 'Banani',
            'bank_account_no' => '1501204567890',
            'bank_routing_no' => '060260432',
        ]);
        SalaryStructure::create(array_merge(SalaryStructure::breakdownFromGross(85000), [
            'employee_id' => $emp2->id,
            'pf_employee_percent' => 8,
            'pf_employer_percent' => 8,
            'is_tax_applicable' => true,
            'is_overtime_eligible' => false,
            'effective_from' => '2024-03-01',
            'is_active' => true,
        ]));

        $emp3 = Employee::create([
            'employee_code' => 'EMP-0003',
            'first_name' => 'Kamrul',
            'last_name' => 'Hasan',
            'email' => 'kamrul@banglahr.com',
            'phone' => '01911000003',
            'gender' => 'male',
            'nid_number' => '1998269123458',
            'tax_category' => 'general',
            'department_id' => $ops->id,
            'designation_id' => $exec->id,
            'branch_id' => $ctg->id,
            'shift_id' => $shift->id,
            'joining_date' => '2025-02-01',
            'employment_type' => 'permanent',
            'status' => 'active',
            'payment_method' => 'bkash',
            'mfs_number' => '01911000003',
        ]);
        SalaryStructure::create(array_merge(SalaryStructure::breakdownFromGross(32000), [
            'employee_id' => $emp3->id,
            'pf_employee_percent' => 5,
            'pf_employer_percent' => 5,
            'is_tax_applicable' => true,
            'is_overtime_eligible' => true,
            'effective_from' => '2025-02-01',
            'is_active' => true,
        ]));

        // Sample Loan for EMP-0001
        EmployeeLoan::create([
            'employee_id' => $emp1->id,
            'title' => 'Laptop / Personal Advance',
            'loan_type' => 'salary_advance',
            'principal_amount' => 30000,
            'monthly_installment' => 5000,
            'remaining_amount' => 30000,
            'start_month' => now()->month,
            'start_year' => now()->year,
            'status' => 'active',
        ]);

        // Sample Attendance for today
        $today = now()->toDateString();
        foreach ([$emp1, $emp2, $emp3] as $emp) {
            Attendance::create([
                'employee_id' => $emp->id,
                'date' => $today,
                'check_in' => '09:05:00',
                'check_out' => '18:00:00',
                'status' => 'present',
                'overtime_hours' => $emp->id === $emp3->id ? 2.0 : 0,
            ]);
        }

        // Generate a sample draft payroll for current month
        app(PayrollService::class)->generate(now()->month, now()->year, $admin);
    }
}
