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
        @php
            $templatesCollection = is_array($templates) ? collect($templates) : $templates;
        @endphp
        
        @if($templatesCollection && $templatesCollection->count() > 0)
            <div class="list-group" style="max-height: 400px; overflow-y: auto;">
                @foreach ($templatesCollection as $template)
                    @php
                        $templateArray = is_array($template) ? $template : $template->toArray();
                        $templateId = $templateArray['id'] ?? ($template->id ?? '');
                        $templateName = $templateArray['name'] ?? ($template->name ?? '');
                        $templateDesc = $templateArray['description'] ?? ($template->description ?? '');
                        $templateCount = $templateArray['items_count'] ?? 0;
                        $templateType = $templateArray['type'] ?? 'template';
                    @endphp
                    
                    <div class="list-group-item">
                        <div class="form-check">
                            <input class="form-check-input template-checkbox" 
                                   type="checkbox"
                                   id="template_{{ $templateId }}" 
                                   value="{{ $templateId }}"
                                   data-template='@json($templateArray)'>
                            <label class="form-check-label w-100" for="template_{{ $templateId }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            @if($templateType === 'draft')
                                                <i class="fas fa-file-alt me-1 text-warning"></i>
                                            @else
                                                <i class="fas fa-layer-group me-1 text-primary"></i>
                                            @endif
                                            {{ $templateName }}
                                        </h6>
                                        @if ($templateDesc)
                                            <p class="mb-0 text-muted small">{{ $templateDesc }}</p>
                                        @endif
                                    </div>
                                    <span class="badge {{ $templateType === 'draft' ? 'bg-warning' : 'bg-primary' }} rounded-pill">
                                        {{ $templateCount }} {{ __('general.items') }}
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

