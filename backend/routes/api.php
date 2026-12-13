<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;

Route::get('/health', function () {
    DB::select('SELECT 1');

    return response()->json([
        'status' => 'ok',
        'version' => 'v2',
        'pod' => gethostname(),
    ]);
});

Route::get('/employees', function () {
    return Employee::orderBy('id', 'desc')->get();
});

Route::post('/employees', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:employees,email',
    ]);

    $employee = Employee::create($data);

    return response()->json($employee, 201);
});
