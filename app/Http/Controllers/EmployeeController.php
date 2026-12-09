<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\SalaryStructure;
use App\Models\Shift;
use App\Models\User;
use App\Services\BangladeshTaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'designation', 'branch', 'activeSalaryStructure']);

        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('employee_code', 'like', "%{$s}%")
                    ->orWhere('first_name', 'like', "%{$s}%")
                    ->orWhere('last_name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->integer('department_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $employees = $query->orderBy('employee_code')->paginate(15)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        return view('employees.create', [
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
            'designations' => Designation::where('is_active', true)->orderBy('title')->get(),
            'branches' => Branch::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'managers' => Employee::where('status', 'active')->orderBy('first_name')->get(),
            'nextCode' => $this->generateNextEmployeeCode(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:30', 'unique:employees,employee_code'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:employees,email', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date'],
            'nid_number' => ['nullable', 'string', 'max:30'],
            'tin_number' => ['nullable', 'string', 'max:30'],
            'tax_category' => ['required', 'in:general,female_senior,freedom_fighter,disabled'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation_id' => ['required', 'exists:designations,id'],
            'branch_id' => ['required', 'exists:branches,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'reporting_manager_id' => ['nullable', 'exists:employees,id'],
            'joining_date' => ['required', 'date'],
            'employment_type' => ['required', 'in:permanent,probation,contractual'],
            'status' => ['required', 'in:active,on_leave,resigned,terminated'],
            'payment_method' => ['required', 'in:bank,bkash,nagad,rocket,cash'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_branch' => ['nullable', 'string', 'max:255'],
            'bank_account_no' => ['nullable', 'string', 'max:50'],
            'bank_routing_no' => ['nullable', 'string', 'max:30'],
            'mfs_number' => ['nullable', 'string', 'max:30'],
            'gross_salary' => ['required', 'numeric', 'min:0'],
            'pf_employee_percent' => ['nullable', 'numeric', 'min:0', 'max:25'],
            'pf_employer_percent' => ['nullable', 'numeric', 'min:0', 'max:25'],
            'is_tax_applicable' => ['boolean'],
            'is_overtime_eligible' => ['boolean'],
        ]);

        $employee = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make('password123'),
                'role' => 'employee',
            ]);

            $employeeData = collect($validated)->except([
                'gross_salary', 'pf_employee_percent', 'pf_employer_percent', 'is_tax_applicable', 'is_overtime_eligible',
            ])->toArray();
            $employeeData['user_id'] = $user->id;

            $employee = Employee::create($employeeData);

            $breakdown = SalaryStructure::breakdownFromGross((float) $validated['gross_salary']);
            SalaryStructure::create(array_merge($breakdown, [
                'employee_id' => $employee->id,
                'pf_employee_percent' => $validated['pf_employee_percent'] ?? 8.0,
                'pf_employer_percent' => $validated['pf_employer_percent'] ?? 8.0,
                'is_tax_applicable' => $request->boolean('is_tax_applicable', true),
                'is_overtime_eligible' => $request->boolean('is_overtime_eligible', false),
                'effective_from' => $validated['joining_date'],
                'is_active' => true,
            ]));

            return $employee;
        });

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee created with default login password: password123');
    }

    public function show(Employee $employee, BangladeshTaxService $taxService)
    {
        $employee->load(['department', 'designation', 'branch', 'shift', 'reportingManager', 'activeSalaryStructure', 'loans']);
        $taxPreview = null;
        if ($employee->activeSalaryStructure && $employee->activeSalaryStructure->is_tax_applicable) {
            $taxPreview = $taxService->calculate(
                (float) $employee->activeSalaryStructure->gross_salary,
                $employee->tax_category ?? 'general'
            );
        }

        return view('employees.show', compact('employee', 'taxPreview'));
    }

    public function edit(Employee $employee)
    {
        $employee->load('activeSalaryStructure');
        return view('employees.edit', [
            'employee' => $employee,
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
            'designations' => Designation::where('is_active', true)->orderBy('title')->get(),
            'branches' => Branch::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'managers' => Employee::where('id', '!=', $employee->id)->where('status', 'active')->orderBy('first_name')->get(),
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'gender' => ['required', 'in:male,female,other'],
            'nid_number' => ['nullable', 'string', 'max:30'],
            'tin_number' => ['nullable', 'string', 'max:30'],
            'tax_category' => ['required', 'in:general,female_senior,freedom_fighter,disabled'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation_id' => ['required', 'exists:designations,id'],
            'branch_id' => ['required', 'exists:branches,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'reporting_manager_id' => ['nullable', 'exists:employees,id'],
            'employment_type' => ['required', 'in:permanent,probation,contractual'],
            'status' => ['required', 'in:active,on_leave,resigned,terminated'],
            'payment_method' => ['required', 'in:bank,bkash,nagad,rocket,cash'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_branch' => ['nullable', 'string', 'max:255'],
            'bank_account_no' => ['nullable', 'string', 'max:50'],
            'bank_routing_no' => ['nullable', 'string', 'max:30'],
            'mfs_number' => ['nullable', 'string', 'max:30'],
        ]);

        $employee->update($validated);

        return redirect()->route('employees.show', $employee)->with('success', 'Employee updated.');
    }

    public function updateSalary(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'gross_salary' => ['required', 'numeric', 'min:0'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'house_rent' => ['required', 'numeric', 'min:0'],
            'medical_allowance' => ['required', 'numeric', 'min:0'],
            'conveyance_allowance' => ['required', 'numeric', 'min:0'],
            'other_allowance' => ['required', 'numeric', 'min:0'],
            'pf_employee_percent' => ['required', 'numeric', 'min:0', 'max:25'],
            'pf_employer_percent' => ['required', 'numeric', 'min:0', 'max:25'],
            'is_tax_applicable' => ['boolean'],
            'is_overtime_eligible' => ['boolean'],
        ]);

        DB::transaction(function () use ($employee, $data, $request) {
            $employee->salaryStructures()->where('is_active', true)->update(['is_active' => false]);

            SalaryStructure::create([
                'employee_id' => $employee->id,
                'gross_salary' => $data['gross_salary'],
                'basic_salary' => $data['basic_salary'],
                'house_rent' => $data['house_rent'],
                'medical_allowance' => $data['medical_allowance'],
                'conveyance_allowance' => $data['conveyance_allowance'],
                'other_allowance' => $data['other_allowance'],
                'pf_employee_percent' => $data['pf_employee_percent'],
                'pf_employer_percent' => $data['pf_employer_percent'],
                'is_tax_applicable' => $request->boolean('is_tax_applicable'),
                'is_overtime_eligible' => $request->boolean('is_overtime_eligible'),
                'effective_from' => now()->toDateString(),
                'is_active' => true,
            ]);
        });

        return back()->with('success', 'Salary structure updated.');
    }

    protected function generateNextEmployeeCode(): string
    {
        $latest = Employee::orderByDesc('id')->value('id') ?? 0;
        return 'EMP-' . str_pad((string) ($latest + 1), 4, '0', STR_PAD_LEFT);
    }
}
