{{-- Templates Selection Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-layer-group me-2"></i>
            {{ __('general.select_templates') }}
            <span class="badge bg-light text-dark ms-2">{{ __('general.optional') }}</span>
        </h5>
    </div>
    <div class="card-body">
        @if($templates && $templates->count() > 0)
            <div class="list-group" style="max-height: 400px; overflow-y: auto;">
                @foreach ($templates as $template)
                    <div class="list-group-item">
                        <div class="form-check">
                            <input class="form-check-input template-checkbox" 
                                   type="checkbox"
                                   id="template_{{ $template['id'] }}" 
                                   value="{{ $template['id'] }}"
                                   data-template='@json($template)'>
                            <label class="form-check-label w-100" for="template_{{ $template['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <i class="fas fa-file-alt me-1"></i>
                                            {{ $template['name'] }}
                                        </h6>
                                        @if ($template['description'])
                                            <p class="mb-0 text-muted small">{{ $template['description'] }}</p>
                                        @endif
                                    </div>
                                    <span class="badge bg-primary rounded-pill">
                                        {{ $template['items_count'] ?? 0 }} {{ __('general.items') }}
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
            <small class="form-text text-muted d-block mt-2">
                <i class="fas fa-info-circle me-1"></i>
                {{ __('general.multiple_template_selection_hint') }}
            </small>
        @else
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle me-2"></i>
                {{ __('general.no_templates_available') }}
            </div>
        @endif
    </div>
</div>

