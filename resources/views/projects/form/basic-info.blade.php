{{-- Basic Project Information Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-info-circle me-2"></i>
            {{ __('general.basic_info') }}
        </h5>
    </div>
    <div class="card-body">
        {{-- Project Name & Client --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="project-name-input" class="form-label fw-bold">
                    <i class="fas fa-folder-open me-1"></i>
                    {{ __('general.project_name') }}
                    <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="project-name-input"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', optional($project)->name) }}" 
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="client-id-select" class="form-label fw-bold">
                    <i class="fas fa-user-tie me-1"></i>
                    {{ __('general.client') }}
                    <span class="text-danger">*</span>
                </label>
                <select name="client_id" 
                        id="client-id-select"
                        class="form-select @error('client_id') is-invalid @enderror" 
                        required>
                    <option value="">{{ __('general.select_client') }}</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" 
                                @selected(old('client_id', optional($project)->client_id) == $client->id)>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Status & Project Type --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="status" class="form-label fw-bold">
                    <i class="fas fa-tasks me-1"></i>
                    {{ __('general.status') }}
                </label>
                <select name="status" 
                        id="status" 
                        class="form-select @error('status') is-invalid @enderror">
                    <option value="pending" @selected(old('status', optional($project)->status ?: 'pending') == 'pending')>
                        {{ __('general.status_pending') }}
                    </option>
                    <option value="active" @selected(old('status', optional($project)->status) == 'active')>
                        {{ __('general.status_active') }}
                    </option>
                    <option value="completed" @selected(old('status', optional($project)->status) == 'completed')>
                        {{ __('general.status_completed') }}
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="project_type_id" class="form-label fw-bold">
                    <i class="fas fa-diagram-project me-1"></i>
                    {{ __('general.project__type') }}
                </label>
                <select name="project_type_id" 
                        id="project_type_id" 
                        class="form-select @error('project_type_id') is-invalid @enderror">
                    <option value="">{{ __('general.select_project_type') }}</option>
                    @foreach ($projectTypes as $type)
                        <option value="{{ $type->id }}"
                                @selected(old('project_type_id', optional($project)->project_type_id) == $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('project_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Start Date & End Date --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="start_date" class="form-label fw-bold">
                    <i class="fas fa-calendar-alt me-1"></i>
                    {{ __('general.start_date') }}
                </label>
                <input type="date" 
                       name="start_date" 
                       id="start_date" 
                       class="form-control @error('start_date') is-invalid @enderror"
                       value="{{ old('start_date', ($project && $project->start_date) ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}">
                @error('start_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="end_date" class="form-label fw-bold">
                    <i class="fas fa-calendar-check me-1"></i>
                    {{ __('general.end_date') }}
                </label>
                <input type="date" 
                       name="end_date" 
                       id="end_date" 
                       class="form-control @error('end_date') is-invalid @enderror"
                       value="{{ old('end_date', ($project && $project->end_date) ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '') }}"
                       readonly>
                <small class="form-text text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ __('general.auto_calculated') }}
                </small>
                @error('end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label for="description" class="form-label fw-bold">
                <i class="fas fa-align-left me-1"></i>
                {{ __('general.description') }}
            </label>
            <textarea name="description" 
                      id="description"
                      class="form-control @error('description') is-invalid @enderror" 
                      rows="3"
                      maxlength="1000"
                      placeholder="{{ __('general.description_placeholder') }}">{{ old('description', optional($project)->description) }}</textarea>
            <div class="form-text text-end">
                <span id="char-count">0</span> / 1000
            </div>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

