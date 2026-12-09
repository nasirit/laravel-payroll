<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeLoan;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\SalaryStructure;
use App\Models\Shift;
use App\Models\User;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrPayrollTest extends TestCase
{
    use RefreshDatabase;

    private function seedBaseOrg(): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $dept = Department::create(['name' => 'Engineering', 'code' => 'ENG']);
        $desig = Designation::create(['title' => 'Engineer', 'grade' => 'G-4']);
        $branch = Branch::create(['name' => 'Dhaka HQ', 'code' => 'DHK', 'city' => 'Dhaka']);
        $shift = Shift::create([
            'name' => 'Day',
            'start_time' => '09:00:00',
            'end_time' => '18:00:00',
            'grace_minutes' => 15,
            'weekend_days' => ['Friday'],
        ]);

        return compact('admin', 'dept', 'desig', 'branch', 'shift');
    }

    public function test_role_authorization_blocks_employee_from_admin_routes(): void
    {
        $employeeUser = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employeeUser)
            ->get('/employees')
            ->assertStatus(403);

        $this->actingAs($employeeUser)
            ->post('/payroll/generate', ['month' => 1, 'year' => 2026])
            ->assertStatus(403);
    }

    public function test_admin_can_create_employee_with_salary_structure(): void
    {
        $org = $this->seedBaseOrg();

        $response = $this->actingAs($org['admin'])->post('/employees', [
            'employee_code' => 'EMP-0100',
            'first_name' => 'Tariq',
            'last_name' => 'Ahmed',
            'email' => 'tariq@example.com',
            'phone' => '01712345678',
            'gender' => 'male',
            'tax_category' => 'general',
            'department_id' => $org['dept']->id,
            'designation_id' => $org['desig']->id,
            'branch_id' => $org['branch']->id,
            'shift_id' => $org['shift']->id,
            'joining_date' => '2026-01-01',
            'employment_type' => 'permanent',
            'status' => 'active',
            'payment_method' => 'bkash',
            'mfs_number' => '01712345678',
            'gross_salary' => 60000,
            'pf_employee_percent' => 8,
            'pf_employer_percent' => 8,
            'is_tax_applicable' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('employees', ['employee_code' => 'EMP-0100', 'payment_method' => 'bkash']);
        $this->assertDatabaseHas('salary_structures', ['gross_salary' => 60000, 'basic_salary' => 33000]);
    }

    public function test_payroll_engine_calculates_bonus_overtime_loan_and_marks_paid(): void
    {
        $org = $this->seedBaseOrg();

        $employee = Employee::create([
            'employee_code' => 'EMP-0001',
            'first_name' => 'Hasan',
            'last_name' => 'Ali',
            'email' => 'hasan@example.com',
            'phone' => '01700000001',
            'gender' => 'male',
            'tax_category' => 'general',
            'department_id' => $org['dept']->id,
            'designation_id' => $org['desig']->id,
            'branch_id' => $org['branch']->id,
            'shift_id' => $org['shift']->id,
            'joining_date' => '2025-01-01',
            'employment_type' => 'permanent',
            'status' => 'active',
            'payment_method' => 'bank',
            'bank_name' => 'DBBL',
            'bank_account_no' => '123456789',
        ]);

        // Gross 40,000 -> Basic 22,000
        SalaryStructure::create(array_merge(SalaryStructure::breakdownFromGross(40000), [
            'employee_id' => $employee->id,
            'pf_employee_percent' => 10,
            'pf_employer_percent' => 10,
            'is_tax_applicable' => false,
            'is_overtime_eligible' => true,
            'effective_from' => '2025-01-01',
            'is_active' => true,
        ]));

        // 4 hours overtime in Dec 2026
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => '2026-12-05',
            'status' => 'present',
            'overtime_hours' => 4.0,
        ]);

        // Loan 10,000 with 5,000 EMI
        $loan = EmployeeLoan::create([
            'employee_id' => $employee->id,
            'title' => 'Advance',
            'loan_type' => 'salary_advance',
            'principal_amount' => 10000,
            'monthly_installment' => 5000,
            'remaining_amount' => 10000,
            'start_month' => 12,
            'start_year' => 2026,
            'status' => 'active',
        ]);

        $payrollService = app(PayrollService::class);
        $run = $payrollService->generate(12, 2026, $org['admin'], true, 'Victory Bonus', 100.0);

        $payslip = $run->payslips->first();
        // Basic = 22000; Bonus = 22000; OT = (22000/208)*2*4 = 846.15
        $this->assertEquals(22000.0, (float) $payslip->festival_bonus);
        $this->assertEquals(846.15, (float) $payslip->overtime_amount);
        // PF = 2200; Loan = 5000
        $this->assertEquals(2200.0, (float) $payslip->pf_employee);
        $this->assertEquals(5000.0, (float) $payslip->loan_deduction);

        $payrollService->approve($run, $org['admin']);
        $payrollService->markPaid($run);

        $this->assertEquals('paid', $run->fresh()->status);
        $this->assertEquals(5000.0, (float) $loan->fresh()->remaining_amount);

        // Export Bank/MFS Advice CSV
        $this->actingAs($org['admin'])
            ->get(route('payroll.export_advice', $run))
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_leave_approval_creates_attendance_records(): void
    {
        $org = $this->seedBaseOrg();
        $leaveType = LeaveType::create(['name' => 'Casual Leave', 'code' => 'CL', 'days_per_year' => 10]);
        $employee = Employee::create([
            'employee_code' => 'EMP-0002',
            'first_name' => 'Sadia',
            'last_name' => 'Islam',
            'email' => 'sadia@example.com',
            'phone' => '01700000002',
            'gender' => 'female',
            'department_id' => $org['dept']->id,
            'designation_id' => $org['desig']->id,
            'branch_id' => $org['branch']->id,
            'shift_id' => $org['shift']->id,
            'joining_date' => '2025-01-01',
        ]);

        $leave = LeaveApplication::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-11',
            'total_days' => 2,
            'reason' => 'Family event',
            'status' => 'pending',
        ]);

        $this->actingAs($org['admin'])
            ->post(route('leaves.approve', $leave))
            ->assertRedirect();

        $this->assertEquals('approved', $leave->fresh()->status);
        $this->assertTrue(\App\Models\Attendance::where('employee_id', $employee->id)->whereDate('date', '2026-12-10')->where('status', 'leave')->exists());
        $this->assertTrue(\App\Models\Attendance::where('employee_id', $employee->id)->whereDate('date', '2026-12-11')->where('status', 'leave')->exists());
    }
}
