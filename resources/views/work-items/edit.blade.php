@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('work-items.index') }}" class="text-muted text-decoration-none">
            {{ __('general.items') }}
        </a>
    </li>
@endsection
@section('title', __('general.edit_work_item'))

@section('content')
    <style>
        :root {
            --primary-color: #2c7be5;
            --secondary-color: #6c757d;
            --card-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.08);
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

        .form-control,
        .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e3ebf6;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(44, 123, 229, 0.15);
        }

        .input-group-text {
            background-color: #f5f7f9;
            border-radius: 0.5rem 0 0 0.5rem;
            border: 1px solid #e3ebf6;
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

        .btn-secondary {
            border-radius: 0.5rem;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }

        .calculated-field {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            color: #6c757d;
            font-weight: 600;
        }

        .divider {
            border-top: 2px dashed #e5e7eb;
            margin: 2rem 0;
        }
    </style>

  <div class="container">
        <div class="main-card card">
            <div class="card-header text-white">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i> {{ __('general.edit_work_item') }}: {{ $workItem->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('work-items.update', $workItem) }}" method="POST" id="workItemForm">
                    @csrf
                    @method('PUT')

                    {{-- Basic Item Info --}}
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('general.item_name') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $workItem->name) }}" required>
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('general.unit_of_measurement') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-ruler"></i></span>
                                <input type="text" name="unit" class="form-control" value="{{ old('unit', $workItem->unit) }}" required>
                            </div>
                            @error('unit')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Quantity and Duration Calculation --}}
                    <div class="divider"></div>
                    <h6 class="text-primary mb-3"><i class="fas fa-calculator me-2"></i>{{ __('general.quantity_calculation') }}</h6>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.total_quantity') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                <input type="number" step="0.01" min="0" name="total_quantity"
                                       id="total_quantity" class="form-control"
                                       value="{{ old('total_quantity', $workItem->total_quantity) }}">
                            </div>
                            <small class="text-muted">{{ __('general.total_quantity_hint') }}</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.expected_quantity_per_day') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                <input type="number" step="0.01" min="0.01" name="expected_quantity_per_day"
                                       id="expected_quantity_per_day" class="form-control"
                                       value="{{ old('expected_quantity_per_day', $workItem->expected_quantity_per_day) }}">
                            </div>
                            <small class="text-muted">{{ __('general.expected_quantity_hint') }}</small>
                        </div>

                        {{-- <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.calculated_duration') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                <input type="text" id="calculated_duration" class="form-control calculated-field" readonly>
                                <input type="hidden" name="duration" id="duration_hidden">
                            </div>
                            <small class="text-muted">{{ __('general.calculated_duration_hint') }}</small>
                        </div> --}}
                    </div>

                    {{-- Scheduling Settings --}}
                    <div class="divider"></div>
                    <h6 class="text-primary mb-3"><i class="fas fa-tasks me-2"></i>{{ __('general.scheduling_settings') }}</h6>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.predecessor') }}</label>
                            <select name="predecessor_id" class="form-select">
                                <option value="">{{ __('general.none') }}</option>
                                @foreach($workItems as $item)
                                    @if($item->id !== $workItem->id)
                                        <option value="{{ $item->id }}"
                                                {{ old('predecessor_id', $workItem->predecessor_id) == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <small class="text-muted">{{ __('general.predecessor_hint') }}</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.lag') }} ({{ __('general.days') }})</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-pause"></i></span>
                                <input type="number" min="0" name="lag" class="form-control"
                                       value="{{ old('lag', $workItem->lag) }}">
                            </div>
                            <small class="text-muted">{{ __('general.lag_hint') }}</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('general.shift') }}</label>
                            <select name="shift" class="form-select">
                                <option value="morning" {{ old('shift', $workItem->shift) == 'morning' ? 'selected' : '' }}>
                                    {{ __('general.shift_morning') }}
                                </option>
                                <option value="evening" {{ old('shift', $workItem->shift) == 'evening' ? 'selected' : '' }}>
                                    {{ __('general.shift_evening') }}
                                </option>
                                <option value="night" {{ old('shift', $workItem->shift) == 'night' ? 'selected' : '' }}>
                                    {{ __('general.shift_night') }}
                                </option>
                            </select>
                            <small class="text-muted">{{ __('general.shift_hint') }}</small>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="form-label">{{ __('general.description') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $workItem->description) }}</textarea>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> {{ __('general.save_changes') }}
                        </button>
                        <a href="{{ route('work-items.index') }}" class="btn btn-secondary ms-2">
                            <i class="fas fa-times me-2"></i> {{ __('general.cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const totalQuantityInput = document.getElementById('total_quantity');
            const expectedQuantityInput = document.getElementById('expected_quantity_per_day');
            const calculatedDurationInput = document.getElementById('calculated_duration');
            const durationHiddenInput = document.getElementById('duration_hidden');

            function calculateDuration() {
                const totalQty = parseFloat(totalQuantityInput.value) || 0;
                const expectedDaily = parseFloat(expectedQuantityInput.value) || 0;

                if (totalQty > 0 && expectedDaily > 0) {
                    const duration = Math.ceil(totalQty / expectedDaily);
                    calculatedDurationInput.value = duration + ' {{ __('general.days') }}';
                    durationHiddenInput.value = duration;
                } else {
                    calculatedDurationInput.value = '0 {{ __('general.days') }}';
                    durationHiddenInput.value = 0;
                }
            }

            totalQuantityInput.addEventListener('input', calculateDuration);
            expectedQuantityInput.addEventListener('input', calculateDuration);

            // Initial calculation
            calculateDuration();
        });
    </script>

@endsection
