@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('employees.index') }}" class="text-muted text-decoration-none">
            {{ __('general.employees') }}
        </a>
    </li>
@endsection
@section('content')
    <div class="container">
        <h4> {{ __('general.employee_permissions') }} : {{ $employee->name }}</h4>

        <form method="POST" action="{{ route('employees.updatePermissions', $employee->id) }}">
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('general.feature') }}</th>
                            @php
                                use Spatie\Permission\Models\Permission;

                                // نسخة من المصفوفة زي اللي في الـ Seeder
                                $permissionsByCategory = [
                                    'users' => ['list', 'create', 'edit', 'delete'],
                                    'projects' => ['list', 'view-all', 'create', 'edit', 'delete', 'view', 'progress'],
                                    'project-templates' => ['list', 'create', 'edit', 'delete', 'view'],
                                    'employees' => ['list', 'create', 'permissions', 'edit', 'delete'],
                                    'dailyprogress' => ['list', 'create', 'edit', 'delete'],
                                    'items' => ['list', 'create', 'edit', 'delete'],
                                    'dashboard' => ['view'],
                                    'project-types' => ['list', 'create', 'edit', 'delete'],
                                    'activity-logs' => ['list', 'view', 'delete'],
                                ];

                                // كل الأكشنز الفريدة
                                $allActions = collect($permissionsByCategory)->flatten()->unique()->values()->toArray();
                            @endphp
                            @foreach ($allActions as $action)
                                <th>{{ __("general.$action") ?? ucfirst($action) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permissionsByCategory as $feature => $actions)
                            <tr>
                                <td>{{ __("general.$feature") ?? ucfirst($feature) }}</td>
                                @foreach ($allActions as $actionKey)
                                    @php
                                        $permName = $feature . '-' . $actionKey;
                                        $permExists = Permission::where('name', $permName)
                                            ->where('guard_name', 'web')
                                            ->exists();
                                        $hasPerm = $permExists ? $employee->hasPermissionTo($permName) : false;
                                    @endphp
                                    <td>
                                        @if (in_array($actionKey, $actions))
                                            <input type="checkbox" name="permissions[]" value="{{ $permName }}"
                                                @if ($hasPerm) checked @endif>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-success mt-3">{{ __('general.save_changes') }}</button>
        </form>
    </div>
@endsection
