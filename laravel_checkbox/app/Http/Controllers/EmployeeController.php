<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('data_filter');

        $allowedSorts = [
            'name_asc' => ['name', 'asc'],
            'name_desc' => ['name', 'desc'],
            'email_asc' => ['email', 'asc'],
            'email_desc' => ['email', 'desc'],
        ];

        $employeesQuery = Employee::query();

        if ($filter && isset($allowedSorts[$filter])) {
            [$column, $direction] = $allowedSorts[$filter];
            $employeesQuery->orderBy($column, $direction);
        }

        $employees = $employeesQuery->get();

        return view('index', [
            'employees' => $employees,
            'selectedFilter' => $filter,
        ]);
    }

    public function destroyMany(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:employees,id'],
        ]);

        $deletedCount = Employee::whereIn('id', $validated['ids'])->delete();

        return response()->json([
            'status' => 'success',
            'deleted' => $deletedCount,
        ]);
    }
}
