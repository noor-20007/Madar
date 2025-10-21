{{-- Form Actions Section --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
            {{-- Primary Actions --}}
            <div class="d-flex flex-column flex-md-row gap-2">
                <button type="submit" 
                        name="save_type" 
                        value="normal" 
                        class="btn btn-primary btn-lg">
                    <i class="fas fa-save me-2"></i>
                    {{ __('general.save') }}
                </button>

                <button type="submit" 
                        name="save_as_draft" 
                        value="1" 
                        class="btn btn-warning btn-lg">
                    <i class="fas fa-file-alt me-2"></i>
                    {{ __('general.save_as_draft') }}
                </button>
            </div>

            {{-- Secondary Actions --}}
            <div class="d-flex gap-2">
                <a href="{{ route('projects.index') }}" 
                   class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-times me-2"></i>
                    {{ __('general.cancel') }}
                </a>
            </div>
        </div>
    </div>
</div>

