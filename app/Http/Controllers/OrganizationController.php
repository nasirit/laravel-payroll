<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Holiday;
use App\Models\Shift;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        return view('organization.index', [
            'departments' => Department::withCount('employees')->orderBy('name')->get(),
            'designations' => Designation::withCount('employees')->orderBy('title')->get(),
            'branches' => Branch::withCount('employees')->orderBy('name')->get(),
            'shifts' => Shift::withCount('employees')->orderBy('name')->get(),
            'holidays' => Holiday::orderBy('date')->get(),
        ]);
    }

    public function storeDepartment(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
        ]);

        Department::create($data);
        return back()->with('success', 'Department created.');
    }

    public function storeDesignation(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'grade' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);

        Designation::create($data);
        return back()->with('success', 'Designation created.');
    }

    public function storeBranch(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:branches,code'],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_head_office' => ['boolean'],
        ]);

        Branch::create($data);
        return back()->with('success', 'Branch created.');
    }

    public function storeShift(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'weekend_days' => ['nullable', 'array'],
        ]);

        Shift::create([
            'name' => $data['name'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'grace_minutes' => $data['grace_minutes'],
            'weekend_days' => $data['weekend_days'] ?? ['Friday'],
        ]);

        return back()->with('success', 'Shift created.');
    }

    public function storeHoliday(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:govt,festival,company'],
            'description' => ['nullable', 'string'],
        ]);

        Holiday::create($data);
        return back()->with('success', 'Holiday added.');
    }

    public function destroyHoliday(Holiday $holiday)
    {
        $holiday->delete();
        return back()->with('success', 'Holiday removed.');
    }
}
