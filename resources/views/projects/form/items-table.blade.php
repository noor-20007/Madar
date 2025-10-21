{{-- Selected Items Table Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>
            {{ __('general.selected_items') }}
        </h5>
        <small class="text-white-50">
            <i class="fas fa-grip-vertical me-1"></i>
            {{ __('general.drag_to_reorder') }}
        </small>
    </div>
    <div class="card-body">
        {{-- Filter Bar & View Toggle --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-filter"></i>
                    </span>
                    <input type="text" 
                           id="items-filter"
                           class="form-control" 
                           placeholder="{{ __('general.filter_items') }}">
                    <button type="button" 
                            id="reset-filter" 
                            class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="col-md-6 text-end">
                <div class="btn-group" role="group" aria-label="View mode">
                    <button type="button" 
                            class="btn btn-outline-primary active" 
                            id="flat-view-btn"
                            title="عرض عادي">
                        <i class="fas fa-list"></i> عرض عادي
                    </button>
                    <button type="button" 
                            class="btn btn-outline-primary" 
                            id="grouped-view-btn"
                            title="عرض حسب الفئات">
                        <i class="fas fa-layer-group"></i> حسب الفئات
                    </button>
                </div>
            </div>
        </div>

        {{-- Items Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="selected-items-table">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" id="selectAllItems" class="form-check-input">
                        </th>
                        <th style="width: 40px;" class="text-center">
                            <i class="fas fa-grip-vertical"></i>
                        </th>
                        <th style="width: 50px;" class="text-center">#</th>
                        <th style="min-width: 300px;">{{ __('general.item_name') }}</th>
                        <th style="min-width: 200px;">المشروع الفرعي</th>
                        <th style="min-width: 350px;">{{ __('general.notes') }}</th>
                        <th style="width: 120px;">{{ __('general.total_quantity') }}</th>
                        <th style="width: 120px;">{{ __('general.estimated_daily_qty') }}</th>
                        <th style="width: 100px;">{{ __('general.estimated_duration') }}</th>
                        <th style="width: 150px;">{{ __('general.predecessor') }}</th>
                        <th style="width: 150px;">{{ __('general.dependency_type') }}</th>
                        <th style="width: 100px;">{{ __('general.lag') }}</th>
                        <th style="width: 140px;">{{ __('general.start_date') }}</th>
                        <th style="width: 140px;">{{ __('general.end_date') }}</th>
                        <th style="width: 100px;" class="text-center">{{ __('general.actions') }}</th>
                    </tr>
                </thead>
                <tbody id="selected-items-container" class="sortable-table">
                    {{-- Items will be inserted here dynamically --}}
                </tbody>
            </table>
        </div>

        {{-- Empty State --}}
        <div id="empty-state" class="text-center py-5 d-none">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted">{{ __('general.no_items_selected') }}</p>
            <small class="text-muted">{{ __('general.search_items_to_add') }}</small>
        </div>
    </div>
</div>

