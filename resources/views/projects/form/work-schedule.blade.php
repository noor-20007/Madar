{{-- Work Schedule Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-clock me-2"></i>
            {{ __('general.work_schedule') }}
        </h5>
    </div>
    <div class="card-body">
        {{-- Working Days & Daily Hours --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="working_days" class="form-label fw-bold">
                    <i class="fas fa-calendar-week me-1"></i>
                    {{ __('general.working_days_per_week') }}
                </label>
                <input type="number" 
                       name="working_days" 
                       id="working_days"
                       class="form-control @error('working_days') is-invalid @enderror" 
                       min="1" 
                       max="7"
                       value="{{ old('working_days', optional($project)->working_days ?? 5) }}">
                <small class="form-text text-muted">{{ __('general.working_days_hint') }}</small>
                @error('working_days')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="daily_work_hours" class="form-label fw-bold">
                    <i class="fas fa-business-time me-1"></i>
                    {{ __('general.daily_work_hours') }}
                </label>
                <input type="number" 
                       name="daily_work_hours" 
                       id="daily_work_hours"
                       class="form-control @error('daily_work_hours') is-invalid @enderror" 
                       min="1" 
                       max="24"
                       value="{{ old('daily_work_hours', optional($project)->daily_work_hours ?? 8) }}">
                <small class="form-text text-muted">{{ __('general.daily_work_hours_hint') }}</small>
                @error('daily_work_hours')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Weekly Holidays --}}
        <div class="mb-3">
            <label class="form-label fw-bold">
                <i class="fas fa-umbrella-beach me-1"></i>
                {{ __('general.weekly_holidays') }}
            </label>
            
            @php
                $oldHolidays = old('weekly_holidays', optional($project)->weekly_holidays ?? '');
                $holidaysArray = is_array($oldHolidays) 
                    ? $oldHolidays 
                    : ($oldHolidays ? explode(',', $oldHolidays) : []);
                
                $daysOfWeek = [
                    'sunday' => 0,
                    'monday' => 1,
                    'tuesday' => 2,
                    'wednesday' => 3,
                    'thursday' => 4,
                    'friday' => 5,
                    'saturday' => 6,
                ];
            @endphp

            <div class="row g-2">
                @foreach ($daysOfWeek as $dayName => $dayValue)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="form-check">
                            <input class="form-check-input holiday-checkbox" 
                                   type="checkbox"
                                   id="holiday-{{ $dayName }}"
                                   value="{{ $dayValue }}"
                                   @checked(in_array((string)$dayValue, $holidaysArray))>
                            <label class="form-check-label" for="holiday-{{ $dayName }}">
                                {{ __('general.' . $dayName) }}
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>

            <input type="hidden" name="weekly_holidays" id="weekly-holidays-input">
            <small class="form-text text-muted d-block mt-2">
                {{ __('general.weekly_holidays_hint') }}
            </small>
        </div>
    </div>
</div>

