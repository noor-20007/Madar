{{-- Location and Employees Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-map-marker-alt me-2"></i>
            {{ __('general.location_and_team') }}
        </h5>
    </div>
    <div class="card-body">
        {{-- Working Zone --}}
        <div class="mb-4">
            <label for="working_zone" class="form-label fw-bold">
                <i class="fas fa-map-marked-alt me-1"></i>
                {{ __('general.working_zone') }}
            </label>
            <input type="text" 
                   name="working_zone" 
                   id="working_zone"
                   class="form-control @error('working_zone') is-invalid @enderror"
                   value="{{ old('working_zone', optional($project)->working_zone) }}"
                   placeholder="{{ __('general.working_zone_placeholder') }}">
            @error('working_zone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Employees Selection --}}
        <div class="mb-3">
            <label class="form-label fw-bold">
                <i class="fas fa-users me-1"></i>
                {{ __('general.employees') }}
            </label>

            @if($employees && $employees->count() > 0)
                <div class="row g-3">
                    @foreach ($employees as $employee)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100">
                                <div class="card-body p-2">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="checkbox"
                                               name="employees[]"
                                               id="employee-{{ $employee->id }}"
                                               value="{{ $employee->id }}"
                                               @checked(in_array($employee->id, old('employees', optional($project)->employees ? $project->employees->pluck('id')->toArray() : [])))>
                                        <label class="form-check-label w-100" for="employee-{{ $employee->id }}">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 35px; height: 35px; font-size: 0.9rem;">
                                                    {{ strtoupper(substr($employee->name, 0, 2)) }}
                                                </div>
                                                <div class="flex-grow-1 small">
                                                    <div class="fw-bold">{{ $employee->name }}</div>
                                                    @if($employee->position)
                                                        <div class="text-muted" style="font-size: 0.75rem;">
                                                            {{ $employee->position }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <small class="form-text text-muted d-block mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ __('general.select_multiple_by_clicking') }}
                </small>
            @else
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ __('general.no_employees_available') }}
                </div>
            @endif

            @error('employees')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

