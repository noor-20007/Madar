@extends('layouts.app')

@section('title', __('general.daily_progress_title'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-calendar-plus me-2"></i> {{ __('general.daily_progress_title') }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('daily-progress.store') }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('general.project') }}</label>
                    <select name="project_id" id="project_id" class="form-select" required>
                        <option value="">{{ __('general.select_project') }}</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">{{ __('general.work_item') }}</label>
                    <select name="project_item_id" id="project_item_id" class="form-select" required disabled>
                        <option value="">{{ __('general.select_project_first') }}</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">{{ __('general.employee') }}</label>
                    <select name="employee_id" class="form-select" required>
                        <option value="">{{ __('general.select_employee') }}</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">{{ __('general.date') }}</label>
                    <input type="date" name="progress_date" class="form-control" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">{{ __('general.quantity') }}</label>
                    <input type="number" id="quantity" name="quantity" step="0.01" min="0" class="form-control" required>
                </div>
{{--                 
                <div class="col-md-3">
                    <label class="form-label">{{ __('general.percentage') }}</label>
                    <input type="number" id="percentage" name="percentage" step="0.01" min="0" max="100" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">{{ __('general.remaining_quantity') }}</label>
                    <input type="number" id="remaining" class="form-control" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('general.daily_required_quantity') }}</label>
                    <input type="number" id="daily_quantity" class="form-control" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الكمية المنفذة اليوم</label>
                    <input type="number" id="executed_today" class="form-control" readonly>
                </div>
            </div>
             --}}
            <div class="mb-3">
                <label class="form-label">{{ __('general.notes') }}</label>
                <textarea name="notes" class="form-control" rows="2"></textarea>
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save_progress') }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    function fetchExecutedToday() {
        var projectItemId = $('#project_item_id').val();
        var date = $('input[name="progress_date"]').val();
        if (projectItemId && date) {
            $.get('/api/daily-progress/executed-today', {project_item_id: projectItemId, date: date}, function(data) {
                $('#executed_today').val(data.executed_today ?? 0);
            });
        } else {
            $('#executed_today').val('');
        }
    }
    // تحديث بنود العمل عند اختيار المشروع
    $('#project_id').change(function() {
        var projectId = $(this).val();
        if (projectId) {
            $('#project_item_id').prop('disabled', false);
            $.get('/api/project-items/' + projectId, function(data) {
                $('#project_item_id').empty();
                $('#project_item_id').append('<option value="">{{ __('general.select_work_item') }}</option>');
                $.each(data, function(key, value) {
                    $('#project_item_id').append('<option value="'+value.id+'" data-total="'+value.total_quantity+'" data-completed="'+value.completed_quantity+'">'+value.work_item.name+'</option>');
                });
            });
        } else {
            $('#project_item_id').prop('disabled', true);
        }
    });

    // حساب الكمية المتبقية عند اختيار البند
    $('#project_item_id').change(function() {
        var total = parseFloat($(this).find(':selected').data('total')) || 0;
        var completed = parseFloat($(this).find(':selected').data('completed')) || 0;
        var remaining = total - completed;
        $('#remaining').val(remaining.toFixed(2));
    // جلب الكمية اليومية
        var projectId = $('#project_id').val();
        var itemId = $(this).val();
        if (projectId && itemId) {
            $.get('/api/project-items/' + projectId, function(data) {
                var item = data.find(i => i.id == itemId);
                if (item) {
                    $('#daily_quantity').val(item.daily_quantity);
                } else {
                    $('#daily_quantity').val('');
                }
            });
        } else {
            $('#daily_quantity').val('');
        }
        fetchExecutedToday();
    });

    // تحديث الكمية المنفذة اليوم عند تغيير التاريخ
    $('input[name="progress_date"]').change(function() {
        fetchExecutedToday();
    });

    // حساب النسبة المئوية عند إدخال الكمية
    $('#quantity').on('input', function() {
        var daily = parseFloat($('#daily_quantity').val()) || 1;
        var quantity = parseFloat($(this).val()) || 0;
        var percentage = (quantity / daily) * 100;
        $('#percentage').val(percentage.toFixed(2));
    });

    // حساب الكمية عند إدخال النسبة
    $('#percentage').on('input', function() {
        var daily = parseFloat($('#daily_quantity').val()) || 1;
        var percentage = parseFloat($(this).val()) || 0;
        var quantity = (percentage / 100) * daily;
        $('#quantity').val(quantity.toFixed(2));
    });
});
</script>
@endpush
@endsection