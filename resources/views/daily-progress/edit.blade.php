@extends('layouts.app')

@section('title', 'تعديل تسجيل يومي')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0"><i class="fas fa-calendar-edit me-2"></i> تعديل تسجيل يومي</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('daily-progress.update', $dailyProgress) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">المشروع</label>
                    <input type="text" class="form-control" value="{{ $dailyProgress->project->name }}" readonly>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">بند العمل</label>
                    <input type="text" class="form-control" value="{{ $dailyProgress->projectItem->workItem->name }}" readonly>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">الموظف</label>
                    <select name="employee_id" class="form-select" required>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ $dailyProgress->employee_id == $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">التاريخ</label>
                    <input type="date" name="progress_date" class="form-control" value="{{ $dailyProgress->progress_date->format('Y-m-d') }}" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">الكمية</label>
                    <input type="number" name="quantity" step="0.01" min="0" class="form-control" 
                           value="{{ $dailyProgress->quantity }}" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">النسبة %</label>
                    <input type="number" name="percentage" step="0.01" min="0" max="100" class="form-control" 
                           value="{{ $dailyProgress->completion_percentage }}" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">الكمية المتبقية</label>
                    <input type="number" class="form-control" 
                           value="{{ $dailyProgress->projectItem->remaining_quantity }}" readonly>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ملاحظات</label>
                <textarea name="notes" class="form-control" rows="2">{{ $dailyProgress->notes }}</textarea>
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> حفظ التعديلات
                </button>
                <a href="{{ route('projects.show', $dailyProgress->project_id) }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection