<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct()
{
    $this->middleware('can:employees-list')->only('index');
    $this->middleware('can:employees-create')->only(['create', 'store']);
    $this->middleware('can:employees-edit')->only(['edit', 'update']);
    $this->middleware('can:employees-delete')->only('destroy');
    // $this->middleware('can:employees-permissions')->only('assignPermissions');
}
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $projects = \App\Models\Project::all();
        return view('employees.create', compact('projects'));
    }

   public function store(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'position' => 'required|string|max:255',
        'phone'    => 'required|string|max:20',
        'email'    => 'nullable|email|unique:employees,email|unique:users,email',
    ]);

    // 1. إنشاء مستخدم جديد مربوط بالموظف
    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => bcrypt('123456'), // باسورد افتراضي
    ]);

    // 2. إنشاء الموظف وربطه بالـ user_id
    Employee::create([
        'name'     => $request->name,
        'position' => $request->position,
        'phone'    => $request->phone,
        'email'    => $request->email,
        'user_id'  => $user->id,
    ]);

    return redirect()->route('employees.index')
        ->with('success', 'تم إضافة الموظف بنجاح');
}

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $projects = \App\Models\Project::all();
        return view('employees.edit', compact('employee', 'projects'));
    }
public function update(Request $request, Employee $employee)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'position' => 'required|string|max:255',
        'phone'    => 'required|string|max:20',
        'email'    => 'nullable|email|unique:employees,email,' . $employee->id . '|unique:users,email,' . $employee->user_id,
    ]);

    // تحديث بيانات الموظف
    $employee->update([
        'name'     => $request->name,
        'position' => $request->position,
        'phone'    => $request->phone,
        'email'    => $request->email,
    ]);

    // لو عنده مستخدم مربوط نعدّله برضه
    if ($employee->user) {
        $employee->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);
    }

    return redirect()->route('employees.index')
        ->with('success', 'تم تحديث بيانات الموظف بنجاح');
}


    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'تم حذف الموظف بنجاح');
    }
    public function editpermissions($id)
{
    $employee = User::findOrFail($id);

    // هنا نرجع نفس الـ Array اللي في الـ Seeder
      $permissionsByCategory = [
            'users' => ['list', 'create', 'edit', 'delete'],
            'projects' => ['list', 'create', 'edit', 'delete'],
            'employees' => ['list', 'create', 'edit', 'delete'],
            'dailyprogress' => ['list', 'create', 'edit', 'delete'],
        ];

    return view('employees.permissions', compact('employee', 'permissionsByCategory'));
}

public function updatePermissions(Request $request, $id)
{
    $employee = User::findOrFail($id);
    $employee->syncPermissions($request->permissions ?? []);
    return redirect()->route('employees.index')->with('success', 'تم تحديث الصلاحيات بنجاح');
}
}
