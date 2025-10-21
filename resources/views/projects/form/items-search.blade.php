{{-- Items Search Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="fas fa-search me-2"></i>
            {{ __('general.select_items_for_project') }}
        </h5>
    </div>
    <div class="card-body">
        {{-- Search Input --}}
        <div class="mb-3" style="position: relative;">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" 
                       id="work-item-search"
                       class="form-control" 
                       placeholder="{{ __('general.search_work_items') }}"
                       autocomplete="off">
                <span class="input-group-text" id="search-loading" style="display: none;">
                    <span class="spinner-border spinner-border-sm" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </span>
                </span>
            </div>
            
            {{-- Search Results Dropdown --}}
            <div id="search-results" 
                 class="list-group position-absolute w-100 shadow-lg" 
                 style="display: none; z-index: 1000; max-height: 400px; overflow-y: auto;">
                <div class="list-group-item bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-bold" id="results-count">0 {{ __('general.results') }}</span>
                    <button type="button" class="btn-close btn-sm" id="close-search"></button>
                </div>
                <div id="search-results-list"></div>
                <div class="list-group-item bg-light text-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ __('general.click_to_add_item') }}
                    </small>
                </div>
            </div>
        </div>

        <small class="form-text text-muted">
            <i class="fas fa-keyboard me-1"></i>
            {{ __('general.type_to_search_items') }}
        </small>
    </div>
</div>

