@extends('layouts.app')

@section('title', __('general.daily_progress_title'))

@section('content')
<style>
        :root {
            --primary-color: #2c7be5;
            --secondary-color: #6c757d;
            --success-color: #00d97e;
            --light-bg: #f8f9fa;
            --card-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.08);
        }

        body {
            background-color: #f5f7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            margin-top: 2rem;
            transition: all 0.3s ease;
        }

        .main-card:hover {
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1);
        }

        .card-header {
            border-radius: 0.75rem 0.75rem 0 0 !important;
            padding: 1.2rem 1.5rem;
            background: linear-gradient(120deg, #2c7be5 0%, #1a56ce 100%) !important;
            border: none;
        }

        .card-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #344050;
        }

        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e3ebf6;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(44, 123, 229, 0.15);
        }

        .input-group-text {
            background-color: #f5f7f9;
            border-radius: 0.5rem 0 0 0.5rem;
            border: 1px solid #e3ebf6;
        }

        .info-box {
            background-color: #f0f8ff;
            border-left: 4px solid var(--primary-color);
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .info-box h6 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px dashed #e3ebf6;
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-label {
            color: var(--secondary-color);
        }

        .info-value {
            font-weight: 600;
            color: #344050;
        }

        .btn-primary {
            background: linear-gradient(120deg, #2c7be5 0%, #1a56ce 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(44, 123, 229, 0.3);
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }

            .info-box {
                padding: 0.75rem;
            }
        }
    </style>
   <div class="container">
        <div class="main-card card">
            <div class="card-header text-white">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i> {{ __('general.daily_progress_title') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('daily-progress.store') }}" method="POST">
                    @csrf

                    {{-- <div class="info-box">
                        <h6><i class="fas fa-info-circle me-2"></i>Project Information</h6>
                        <div class="info-item">
                            <span class="info-label">Total Quantity:</span>
                            <span class="info-value" id="info-total">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Completed Quantity:</span>
                            <span class="info-value" id="info-completed">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Remaining Quantity:</span>
                            <span class="info-value" id="info-remaining">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Daily Required:</span>
                            <span class="info-value" id="info-daily">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Executed Today:</span>
                            <span class="info-value" id="info-executed">-</span>
                        </div>
                    </div> --}}

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('general.project') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-project-diagram"></i></span>
                                <select name="project_id" id="project_id" class="form-select" required>
                                    <option value="">{{ __('general.select_project') }}</option>
                                    @foreach($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('general.work_item') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-tasks"></i></span>
                                <select name="project_item_id" id="project_item_id" class="form-select" required disabled>
                                    <option value="">{{ __('general.select_project_first') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.date') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                <input type="date" name="progress_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.quantity') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-weight-hanging"></i></span>
                                <input type="number" id="quantity" name="quantity" step="0.01" min="0" class="form-control" required>
                            </div>
                        </div>

                        {{-- <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.percentage') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-percent"></i></span>
                                <input type="number" id="percentage" name="percentage" step="0.01" min="0" max="100" class="form-control" required>
                            </div>
                        </div> --}}
                    </div>

                    <div class="mb-4">
                        <label class="form-label">{{ __('general.notes') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> {{ __('general.save_progress') }}
                        </button>
                    </div>
                </form>
            </div>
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
