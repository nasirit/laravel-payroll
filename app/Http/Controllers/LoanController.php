<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeLoan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = EmployeeLoan::with('employee.department')->latest()->paginate(15);
        $employees = Employee::where('status', 'active')->orderBy('first_name')->get();

        return view('loans.index', compact('loans', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'loan_type' => ['required', 'in:salary_advance,personal_loan,pf_loan'],
            'principal_amount' => ['required', 'numeric', 'min:100'],
            'monthly_installment' => ['required', 'numeric', 'min:50'],
            'start_month' => ['required', 'integer', 'min:1', 'max:12'],
            'start_year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['remaining_amount'] = $data['principal_amount'];
        $data['status'] = 'active';

        EmployeeLoan::create($data);

        return back()->with('success', 'Loan / Salary Advance recorded.');
    }
}
