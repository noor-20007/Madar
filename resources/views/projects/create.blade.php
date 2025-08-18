@extends('layouts.app')

@section('title', __('projects.create'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">{{ __('projects.create') }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            @include('projects._form', ['workItems' => $workItems])

            <div class="mb-3">
                <label for="working_zone" class="form-label">{{ __('general.working_zone') }}</label>
                <input type="text" class="form-control" id="working_zone" name="working_zone" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('general.employees') }}</label>
                <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                    @foreach($employees as $employee)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="employees[]"
                                   id="employee_{{ $employee->id }}"
                                   value="{{ $employee->id }}">
                            <label class="form-check-label" for="employee_{{ $employee->id }}">
                                {{ $employee->name }}
                                @if($employee->position)
                                    <small class="text-muted">({{ $employee->position }})</small>
                                @endif
                            </label>
                        </div>
                    @endforeach
                </div>
                <small class="text-muted">{{ __('general.select_multiple_by_clicking') }}</small>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save') }}
                </button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// التحقق من اختيار موظف واحد على الأقل
document.querySelector('form').addEventListener('submit', function(e) {
    const checkedEmployees = document.querySelectorAll('input[name="employees[]"]:checked');
    if (checkedEmployees.length === 0) {
        e.preventDefault();
        alert('{{ __("general.select_at_least_one_employee") }}');
    }
});
</script>

<style>
    .form-check {
        padding: 8px 10px;
        border-bottom: 1px solid #eee;
    }
    .form-check:hover {
        background-color: #f8f9fa;
    }
    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>
@endsection
