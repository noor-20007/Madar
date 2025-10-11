@extends('layouts.app')

@section('title', __('general.create'))

@section('content')
    <div class="card modern-card">
        <div class="card-header gradient-header text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>{{ __('general.create') }}</h5>
        </div>
        <div class="card-body p-4" style="overflow: visible !important;">
            <form action="{{ route('projects.store') }}" method="POST" id="projectForm" style="overflow: visible !important;">
                @csrf
                <input type="hidden" name="prevent_enter_submission" value="1">

                {{-- Basic Project Info --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-folder-open me-1"></i>{{ __('general.project_name') }}</label>
                        <input type="text" name="name" class="form-control rounded-pill shadow-sm"
                            value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-user-tie me-1"></i>{{ __('general.client') }}</label>
                        <select name="client_id" class="form-select rounded-pill shadow-sm" required>
                            <option value="">{{ __('general.select_client') }}</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-3 mb-4">
                    <div class="flex-fill">
                        <label for="status" class="form-label fw-semibold text-primary"><i
                                class="fas fa-tasks me-1"></i>{{ __('general.status') }}</label>
                        <select name="status" id="status" class="form-select rounded-pill shadow-sm">
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>
                                {{ __('general.status_pending') }}
                            </option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                {{ __('general.status_active') }}
                            </option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                {{ __('general.status_completed') }}
                            </option>
                        </select>
                    </div>
                    <div class="flex-fill">
                        <label for="project_type_id" class="form-label fw-semibold text-primary">
                            <i class="fas fa-diagram-project me-1"></i>{{ __('general.project__type') }}
                        </label>
                        <select name="project_type_id" id="project_type_id" class="form-select rounded-pill shadow-sm">
                            <option value="">{{ __('general.select_project_type') }}</option>
                            @foreach ($projectTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('project_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_type_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-calendar-alt me-1"></i>{{ __('general.start_date') }}</label>
                        <input type="date" name="start_date" id="start_date" class="form-control rounded-pill shadow-sm"
                            value="{{ old('start_date') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-calendar-check me-1"></i>{{ __('general.end_date') }}</label>
                        <input type="date" name="end_date" id="end_date" class="form-control rounded-pill shadow-sm"
                            value="{{ old('end_date') }}" readonly>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-align-left me-1"></i>{{ __('general.description') }}</label>
                    <textarea name="description" class="form-control shadow-sm rounded-3" rows="3">{{ old('description') }}</textarea>
                </div>

                {{-- Work Settings --}}
                <div class="row mb-4">
                    {{-- عدد أيام العمل في الأسبوع --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-primary">
                            {{ __('general.working_days_per_week') }}
                        </label>
                        <input type="number" name="working_days" id="working_days"
                            class="form-control rounded-pill shadow-sm" min="1" max="7"
                            value="{{ old('working_days') }}">
                        <small class="text-muted">{{ __('general.working_days_hint') }}</small>
                    </div>

                    {{-- عدد ساعات العمل اليومية --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-primary">
                            {{ __('general.daily_work_hours') }}
                        </label>
                        <input type="number" name="daily_work_hours" id="daily_work_hours"
                            class="form-control rounded-pill shadow-sm" min="1" max="24"
                            value="{{ old('daily_work_hours') }}">
                        <small class="text-muted">{{ __('general.daily_work_hours_hint') }}</small>
                    </div>

                    {{-- أيام العطلات الأسبوعية --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-primary">
                            {{ __('general.weekly_holidays') }}
                        </label>
                        <div class="border rounded-3 p-3 bg-light shadow-sm">
                            <div class="row g-2">
                                @php
                                    $oldHolidays = old('weekly_holidays', '');
                                    $holidaysArray = is_array($oldHolidays)
                                        ? $oldHolidays
                                        : ($oldHolidays
                                            ? explode(',', $oldHolidays)
                                            : []);
                                @endphp

                                {{-- الأيام --}}
                                @foreach ([
            'sunday' => 0,
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
        ] as $dayName => $dayValue)
                                    <div class="col-4">
                                        <div class="form-check">
                                            <input class="form-check-input weekly-holiday-checkbox" type="checkbox"
                                                value="{{ $dayValue }}" id="holiday_{{ $dayName }}"
                                                {{ in_array((string) $dayValue, $holidaysArray) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="holiday_{{ $dayName }}">
                                                {{ __('general.' . $dayName) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- hidden input اللي بيتبعت فعلياً --}}
                        <input type="hidden" name="weekly_holidays" id="weekly_holidays_input"
                            value="{{ old('weekly_holidays', '') }}">
                        <small class="text-muted">{{ __('general.weekly_holidays_hint') }}</small>
                    </div>
                </div>

                {{-- Template Selection --}}
                <div class="divider my-4"></div>
                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-layer-group me-1"></i>{{ __('general.select_templates') }}</label>
                    <div class="border rounded-3 p-3 bg-light shadow-sm" style="max-height: 200px; overflow-y: auto;">
                        @foreach ($templates as $template)
                            <div class="form-check py-2">
                                <input class="form-check-input template-checkbox" type="checkbox"
                                    id="template_{{ $template['id'] }}" value="{{ $template['id'] }}"
                                    data-template='@json($template)'>
                                <label class="form-check-label" for="template_{{ $template['id'] }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">{{ $template['name'] }}</span>
                                        <small class="text-muted">{{ count($template['items']) }} items</small>
                                    </div>
                                    @if ($template['description'])
                                        <small class="text-muted d-block">{{ $template['description'] }}</small>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <small class="text-muted d-block mt-1">{{ __('general.multiple_template_selection_hint') }}</small>
                </div>

                {{-- Dynamic Search Component --}}
                <div class="mb-4" style="overflow: visible !important;">
                    <label class="form-label fw-semibold text-primary d-flex align-items-center">
                        <i class="fas fa-list-check me-2"></i>
                        {{ __('general.select_items_for_project') }}
                        <span class="badge bg-success ms-2 small">
                            <i class="fas fa-search me-1"></i>{{ __('general.live_search') }}
                        </span>
                    </label>

                    {{-- Search Input with Dropdown --}}
                    <div class="position-relative" style="z-index: 100000 !important; overflow: visible !important;">
                        <input type="text" 
                               id="workItemSearch" 
                               class="form-control form-control-lg search-input"
                               placeholder="🔍 {{ __('general.search_work_items') }}"
                               autocomplete="off">
                        <div class="search-icon">
                            <i class="fas fa-search"></i>
                                        </div>
                        <div id="searchLoading" class="search-loading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>

                        {{-- Results Dropdown (inside position-relative) --}}
                        <div id="searchResults" class="search-results-dropdown" style="display: none;">
                            <div class="search-results-header">
                                <span class="results-count">0 نتائج</span>
                                <button type="button" class="btn-close-results" onclick="closeSearchResults()">
                                    <i class="fas fa-times"></i>
                                </button>
                                            </div>
                            <div id="searchResultsList" class="search-results-list">
                                {{-- Dynamic content will be inserted here --}}
                                    </div>
                            <div class="search-results-footer">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('general.click_to_add_item') }}
                                </small>
                            </div>
                    </div>
                    </div>
                    
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-keyboard me-1"></i>
                        {{ __('general.type_to_search_items') }} • 
                        <span class="text-success">{{ __('general.instant_results') }}</span>
                    </small>
                </div>

                {{-- Selected Items Container with Drag & Drop --}}
                <div class="mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">{{ __('general.selected_items') }}</h6>
                        <small class="text-muted">{{ __('general.drag_to_reorder') }}</small>
                    </div>
                    <table class="table table-bordered table-striped align-middle shadow-sm" id="selected-items-table">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th>{{ __('general.item_name') }}</th>
                                <th>{{ __('general.notes') }}</th>
                                <th>{{ __('general.total_quantity') }}</th>
                                <th>{{ __('general.estimated_daily_qty') }}</th>
                                <th>{{ __('general.estimated_duration') }}</th>
                                <th>{{ __('general.predecessor') }}</th>
                                <th>{{ __('general.dependency_type') }}</th>
                                <th>{{ __('general.lag') }} ({{ __('general.days') }})</th>

                                <th>{{ __('general.start_date') }}</th>
                                <th>{{ __('general.end_date') }}</th>
                                <th>{{ __('general.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="selected-items-container" class="sortable-table"></tbody>
                    </table>
                </div>

                {{-- Working Zone and Employees --}}
                <div class="divider my-4"></div>
                <div class="mb-4">
                    <label for="working_zone" class="form-label fw-semibold text-primary"><i
                            class="fas fa-map-marker-alt me-1"></i>{{ __('general.working_zone') }}</label>
                    <input type="text" class="form-control rounded-pill shadow-sm" id="working_zone"
                        name="working_zone" value="{{ old('working_zone') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-users me-1"></i>{{ __('general.employees') }}</label>
                    <div class="border rounded-3 p-3 bg-light shadow-sm" style="max-height: 220px; overflow-y: auto;">
                        @foreach ($employees as $employee)
                            <div class="form-check py-2">
                                <input class="form-check-input" type="checkbox" name="employees[]"
                                    id="employee_{{ $employee->id }}" value="{{ $employee->id }}"
                                    {{ in_array($employee->id, old('employees', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="employee_{{ $employee->id }}">
                                    {{ $employee->name }}
                                    @if ($employee->position)
                                        <small class="text-muted">({{ $employee->position }})</small>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <small class="text-muted">{{ __('general.select_multiple_by_clicking') }}</small>
                </div>

                <div class="text-end mt-4">
                    <!-- زر الحفظ العادي -->
                    <button type="submit" name="save_type" value="normal" class="btn btn-gradient me-2 px-4">
                        <i class="fas fa-save me-1"></i> {{ __('general.save') }}
                    </button>

                    <!-- زر حفظ كمسودة -->
                    <button type="submit" name="save_as_draft" value="1"
                        class="btn btn-outline-warning me-2 px-4">
                        <i class="fas fa-file-alt me-1"></i> {{ __('general.save_as_draft') }}
                    </button>

                    <!-- زر حفظ كقالب -->
                    <button type="button" class="btn btn-outline-info me-2 px-4" data-bs-toggle="modal"
                        data-bs-target="#saveAsTemplateModal">
                        <i class="fas fa-layer-group me-1"></i> {{ __('general.save_as_template') }}
                    </button>

                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const workItems = @json($workItems);
            const container = document.getElementById('selected-items-container');
            const templateCheckboxes = document.querySelectorAll('.template-checkbox');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const weeklyHolidaysInput = document.getElementById('weekly_holidays_input');
            const weeklyHolidayCheckboxes = document.querySelectorAll('.weekly-holiday-checkbox');
            let currentTemplateId = null;

            // Dynamic Search Component for Work Items
            const searchInput = document.getElementById('workItemSearch');
            const searchResults = document.getElementById('searchResults');
            const searchResultsList = document.getElementById('searchResultsList');
            const searchLoading = document.getElementById('searchLoading');
            const resultsCount = document.querySelector('.results-count');
            
            let searchTimeout;
            let currentPage = 1;
            let hasMoreResults = false;

            // Initialize search functionality
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                // Clear previous timeout
                clearTimeout(searchTimeout);
                
                if (query.length >= 0) { // Search even with empty query
                    // Show loading
                    searchLoading.style.display = 'block';
                    searchResults.style.display = 'block';
                    
                    // Debounce search
                    searchTimeout = setTimeout(() => {
                        performSearch(query);
                    }, 300);
                } else {
                    hideSearchResults();
                }
            });

            // Focus events
            searchInput.addEventListener('focus', function() {
                if (this.value.trim() && searchResultsList.children.length > 0) {
                    searchResults.style.display = 'block';
                }
            });

            // Click outside to close
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    hideSearchResults();
                }
            });

            // Search function
            function performSearch(query, page = 1) {
                currentPage = page;
                
                // Show dropdown immediately
                searchResults.style.display = 'block';
                searchLoading.style.display = 'block';
                
                const url = `{{ route("work-items.search") }}?q=${encodeURIComponent(query)}&page=${page}`;
                
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        searchLoading.style.display = 'none';
                        searchResults.style.display = 'block';
                        
                        if (page === 1) {
                            searchResultsList.innerHTML = '';
                        }
                        
                        if (data.results && data.results.length > 0) {
                            data.results.forEach(item => {
                                const resultItem = createResultItem(item);
                                searchResultsList.appendChild(resultItem);
                            });
                            
                            resultsCount.textContent = `${searchResultsList.children.length} نتائج`;
                            hasMoreResults = data.pagination && data.pagination.more;
                            
                            // Add load more button if needed
                            if (hasMoreResults && page === 1) {
                                addLoadMoreButton();
                            }
                        } else {
                            searchResultsList.innerHTML = `
                                <div class="no-results">
                                    <i class="fas fa-search me-2"></i>
                                    لم يتم العثور على نتائج
                                    <br><small class="text-muted">جرب البحث بـ: حديد، خرسانة، طوب، إلخ...</small>
                                </div>
                            `;
                            resultsCount.textContent = '0 نتائج';
                        }
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        searchLoading.style.display = 'none';
                        searchResults.style.display = 'block';
                        searchResultsList.innerHTML = `
                            <div class="error-results">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                خطأ في البحث
                                <br><small>تحقق من اتصال الإنترنت</small>
                            </div>
                        `;
                    });
            }

            // Create result item
            function createResultItem(item) {
                const div = document.createElement('div');
                div.className = 'search-result-item';
                
                // Escape special characters for onclick
                const safeName = (item.name || '').replace(/'/g, "\\'").replace(/"/g, '\\"');
                const safeUnit = (item.unit || '').replace(/'/g, "\\'").replace(/"/g, '\\"');
                const safeDescription = (item.description || '').replace(/'/g, "\\'").replace(/"/g, '\\"');
                
                div.innerHTML = `
                    <div class="result-content">
                        <div class="result-name">
                            <strong>${item.name}</strong>
                            <span class="badge bg-secondary ms-2">${item.unit}</span>
                        </div>
                        <div class="result-category">
                            <i class="fas fa-folder me-1"></i>
                            ${item.category}
                        </div>
                        ${item.description ? `<div class="result-description">${item.description}</div>` : ''}
                    </div>
                    <div class="result-actions">
                        <button type="button" class="btn btn-sm btn-primary add-item-btn" 
                                data-id="${item.id}" 
                                data-name="${safeName}" 
                                data-unit="${safeUnit}" 
                                data-category-id="${item.category_id || ''}" 
                                data-description="${safeDescription}">
                            <i class="fas fa-plus"></i> إضافة
                        </button>
                    </div>
                `;
                
                // Add click event listener
                const addBtn = div.querySelector('.add-item-btn');
                addBtn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const unit = this.getAttribute('data-unit');
                    const categoryId = this.getAttribute('data-category-id');
                    const description = this.getAttribute('data-description');
                    addWorkItem(id, name, unit, categoryId, description);
                });
                
                return div;
            }

            // Add load more button
            function addLoadMoreButton() {
                const loadMoreBtn = document.createElement('div');
                loadMoreBtn.className = 'load-more-container';
                loadMoreBtn.innerHTML = `
                    <button type="button" class="btn btn-outline-primary load-more-btn" onclick="loadMoreResults()">
                        <i class="fas fa-plus-circle me-1"></i>
                        عرض المزيد
                    </button>
                `;
                searchResultsList.appendChild(loadMoreBtn);
            }

            // Load more results
            window.loadMoreResults = function() {
                const query = searchInput.value.trim();
                if (query && hasMoreResults) {
                    currentPage++;
                    performSearch(query, currentPage);
                }
            };

            // Add work item to table
            window.addWorkItem = function(id, name, unit, categoryId, description) {
                // Add to workItems array if not exists
                if (!workItems.find(i => i.id == id)) {
                    workItems.push({
                        id: id,
                        name: name,
                        unit: unit,
                        category_id: categoryId,
                        description: description
                    });
                }
                
                // Add item to table
                addItemToContainer(id);
                
                // Clear search
                searchInput.value = '';
                hideSearchResults();
                
                // Show success message
                showSuccessMessage(`تم إضافة العنصر: ${name}`);
            };

            // Close search results
            window.closeSearchResults = function() {
                hideSearchResults();
            };

            function hideSearchResults() {
                searchResults.style.display = 'none';
                searchResultsList.innerHTML = '';
                resultsCount.textContent = '0 نتائج';
            }

            function showSuccessMessage(message) {
                // Create temporary success message
                const successDiv = document.createElement('div');
                successDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
                successDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                successDiv.innerHTML = `
                    <i class="fas fa-check-circle me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
                `;
                document.body.appendChild(successDiv);
                
                // Auto remove after 3 seconds
                setTimeout(() => {
                    if (successDiv.parentElement) {
                        successDiv.remove();
                    }
                }, 3000);
            }

            // Dynamic Search Component initialized

            // Initialize Sortable for drag & drop
            const sortable = new Sortable(container, {
                handle: '.drag-handle',
                animation: 150,
                onEnd: function(evt) {
                    updateItemOrders();
                    calculateAllDatesAndDurations();
                }
            });

            // Update item orders after drag & drop
            function updateItemOrders() {
                const rows = container.querySelectorAll('tr[data-item-id]');
                rows.forEach((row, index) => {
                    const orderInput = row.querySelector('.item-order');
                    if (orderInput) {
                        orderInput.value = index;
                    }
                });
            }

            // Update weekly holidays from checkboxes
            function updateWeeklyHolidays() {
                const selectedHolidays = Array.from(weeklyHolidayCheckboxes)
                    .filter(checkbox => checkbox.checked)
                    .map(checkbox => checkbox.value);
                weeklyHolidaysInput.value = selectedHolidays.join(',');
                calculateAllDatesAndDurations();
            }

            // Initialize weekly holidays
            weeklyHolidayCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateWeeklyHolidays);
            });

            // إضافة بند للجدول مع حساب التواريخ التلقائي
            function addItemToContainer(itemId, quantity = '', fallback = null, source = null) {
                if (!itemId) return;
                if (document.querySelector(`tr[data-item-id="${itemId}"]`)) return;

                const item = workItems.find(i => i.id == itemId) || fallback;
                if (!item) return;

                const name = item?.name || `Item #${itemId}`;
                const unit = item?.unit || '';
                const expectedDaily = item?.expected_quantity_per_day || 0;
                const baseDuration = item?.duration || 0;
                const itemPredecessor = item?.predecessor_id || '';
                const itemLag = item?.lag || 0;
                const itemDependencyType = item?.dependency_type || 'end_to_start';

                const row = document.createElement('tr');
                row.dataset.itemId = itemId;
                if (source) row.dataset.templateSource = source;

                const rowCount = container.querySelectorAll('tr[data-item-id]').length;

                row.innerHTML = `
                    <td class="drag-handle text-center" style="cursor: move;">
                        <i class="fas fa-grip-vertical text-muted"></i>
                        <input type="hidden" class="item-order" name="items[${itemId}][item_order]" value="${rowCount}">
                    </td>
                    <td>
                        <input type="hidden" name="items[${itemId}][work_item_id]" value="${itemId}">
                        <div class="fw-semibold">${name}</div>
                        <small class="text-muted">المدة الأساسية: ${baseDuration} أيام</small>
                    </td>
                                    <td>
                        <textarea name="items[${itemId}][notes]"
                                  class="form-control form-control-sm notes-textarea"
                                  rows="2"
                                  placeholder="أضف ملاحظات...">${item?.notes || ''}</textarea>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${itemId}][total_quantity]"
                               class="form-control form-control-sm total-quantity"
                               value="${quantity || item?.total_quantity || '0'}" >
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${itemId}][estimated_daily_qty]"
                               class="form-control form-control-sm estimated-daily-qty"
                               value="${expectedDaily || '0'}">
                    </td>
                    <td>
                        <input type="number" step="1" min="0"
                               name="items[${itemId}][duration]"
                               class="form-control form-control-sm duration-input"
                               value="${baseDuration}">
                        <div class="calculated-duration small text-muted mt-1"></div>
                    </td>
                    <td>
                        <select name="items[${itemId}][predecessor]" class="form-select form-select-sm predecessor-select">
                            <option value="">{{ __('general.none') }}</option>
                        </select>
                    </td>
                    <td>
                        <select name="items[${itemId}][dependency_type]" class="form-select form-select-sm dependency-type-select">
                            <option value="end_to_start" ${itemDependencyType === 'end_to_start' ? 'selected' : ''}>
                                بعد الانتهاء
                            </option>
                            <option value="start_to_start" ${itemDependencyType === 'start_to_start' ? 'selected' : ''}>
                                بعد البداية
                            </option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1"
                               name="items[${itemId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${itemLag || '0'}"
                               placeholder="رقم موجب أو سالب">
                        <small class="text-muted">رقم موجب أو سالب</small>
                    </td>

                    <td>
                        <input type="date" name="items[${itemId}][start_date]"
                               class="form-control form-control-sm item-start-date-input" >
                        <div class="calculated-start-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <input type="date" name="items[${itemId}][end_date]"
                               class="form-control form-control-sm item-end-date-input" >
                        <div class="calculated-end-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success duplicate-item" title="نسخ">
                                <i class="fas fa-copy"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger remove-item" title="حذف">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </td>
                `;

                container.appendChild(row);

                // Update predecessors dropdown for all items
                updatePredecessorsDropdowns();

                // Add event listeners
                setupRowEventListeners(row, itemId);

                // Set initial predecessor if exists in work item data
                if (itemPredecessor) {
                    const predecessorSelect = row.querySelector('.predecessor-select');
                    setTimeout(() => {
                        const option = predecessorSelect.querySelector(
                            `option[value="${itemPredecessor}"]`);
                        if (option) {
                            predecessorSelect.value = itemPredecessor;
                        }
                    }, 100);
                }

                // Set initial dependency type
                const dependencyTypeSelect = row.querySelector('.dependency-type-select');
                dependencyTypeSelect.value = itemDependencyType;

                // Set initial start date
                const startDateInput = row.querySelector('.item-start-date-input');
                const projectStartDate = document.getElementById('start_date').value;
                if (projectStartDate) {
                    startDateInput.value = projectStartDate;
                } else {
                    const tomorrow = new Date();
                    tomorrow.setDate(tomorrow.getDate() + 1);
                    startDateInput.value = tomorrow.toISOString().split('T')[0];
                }

                // trigger calculation for this row
                calculateAllDatesAndDurations();

                return row;
            }

            function setupRowEventListeners(row, itemId) {
                const totalQtyInput = row.querySelector('.total-quantity');
                const estimatedQtyInput = row.querySelector('.estimated-daily-qty');
                const durationInput = row.querySelector('.duration-input');
                const predecessorSelect = row.querySelector('.predecessor-select');
                const dependencyTypeSelect = row.querySelector('.dependency-type-select');
                const lagInput = row.querySelector('.lag-input');
                const startDateInput = row.querySelector('.item-start-date-input');
                const endDateInput = row.querySelector('.item-end-date-input');

                function updateDuration() {
                    const totalQty = parseFloat(totalQtyInput.value) || 0;
                    const estimatedQty = parseFloat(estimatedQtyInput.value) || 0;
                    let duration = 0;

                    if (totalQty > 0 && estimatedQty > 0) {
                        duration = Math.ceil(totalQty / estimatedQty);
                    } else {
                        const originalItem = workItems.find(i => i.id == itemId);
                        duration = originalItem?.duration || 0;
                    }

                    durationInput.value = duration;
                    row.dataset.calculatedDuration = duration;

                    // Update calculated duration display
                    const calculatedDisplay = row.querySelector('.calculated-duration');
                    if (calculatedDisplay) {
                        calculatedDisplay.textContent =
                            `محسوبة: ${duration} أيام`;
                    }
                }

                function handleDateChange() {
                    calculateAllDatesAndDurations();
                }

                function handleDurationChange() {
                    const manualDuration = parseInt(durationInput.value) || 0;
                    row.dataset.calculatedDuration = manualDuration;
                    calculateAllDatesAndDurations();
                }

                totalQtyInput.addEventListener('input', () => {
                    updateDuration();
                    calculateAllDatesAndDurations();
                });
                estimatedQtyInput.addEventListener('input', () => {
                    updateDuration();
                    calculateAllDatesAndDurations();
                });
                durationInput.addEventListener('input', handleDurationChange);
                predecessorSelect.addEventListener('change', calculateAllDatesAndDurations);
                dependencyTypeSelect.addEventListener('change', calculateAllDatesAndDurations);
                lagInput.addEventListener('input', calculateAllDatesAndDurations);
                startDateInput.addEventListener('change', handleDateChange);
                endDateInput.addEventListener('change', calculateAllDatesAndDurations);

                // Duplicate item functionality
                row.querySelector('.duplicate-item').addEventListener('click', function(e) {
                    e.preventDefault();
                    duplicateItem(itemId);
                });

                // Remove item functionality
                row.querySelector('.remove-item').addEventListener('click', function(e) {
                    e.preventDefault();
                    const checkbox = document.querySelector(`input[value="${itemId}"].work-item-checkbox`);
                    if (checkbox) {
                        checkbox.checked = false;
                        updateWorkItemStyle(checkbox);
                    }
                    row.remove();
                    updatePredecessorsDropdowns();
                    calculateAllDatesAndDurations();
                });

                updateDuration();
            }

            // Duplicate item function
            function duplicateItem(itemId) {
                const originalRow = document.querySelector(`tr[data-item-id="${itemId}"]`);
                if (!originalRow) return;

                const originalItem = workItems.find(i => i.id == itemId);
                if (!originalItem) return;

                // Create new item ID (temporary for form)
                const newItemId = 'dup_' + Date.now() + '_' + itemId;

                const name = originalItem.name + ' - نسخة';
                const unit = originalItem.unit;
                const expectedDaily = originalItem.expected_quantity_per_day || 0;
                const baseDuration = originalItem.duration || 0;

                const row = document.createElement('tr');
                row.dataset.itemId = newItemId;

                const rowCount = container.querySelectorAll('tr[data-item-id]').length;

                // Get values from original row
                const originalTotalQty = originalRow.querySelector('.total-quantity').value;
                const originalEstimatedQty = originalRow.querySelector('.estimated-daily-qty').value;
                const originalDuration = originalRow.querySelector('.duration-input').value;
                const originalNotes = originalRow.querySelector('.notes-textarea').value;

                row.innerHTML = `
                    <td class="drag-handle text-center" style="cursor: move;">
                        <i class="fas fa-grip-vertical text-muted"></i>
                        <input type="hidden" class="item-order" name="items[${newItemId}][item_order]" value="${rowCount}">
                    </td>
                    <td>
                        <input type="hidden" name="items[${newItemId}][work_item_id]" value="${itemId}">
                        <div class="fw-semibold">${name}</div>
                        <small class="text-muted">المدة الأساسية: ${baseDuration} أيام</small>
                    </td>
                    <td><span class="badge bg-light text-dark">${unit}</span></td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${newItemId}][total_quantity]"
                               class="form-control form-control-sm total-quantity"
                               value="${originalTotalQty}" >
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${newItemId}][estimated_daily_qty]"
                               class="form-control form-control-sm estimated-daily-qty"
                               value="${originalEstimatedQty}">
                    </td>
                    <td>
                        <input type="number" step="1" min="0"
                               name="items[${newItemId}][duration]"
                               class="form-control form-control-sm duration-input"
                               value="${originalDuration}">
                        <div class="calculated-duration small text-muted mt-1"></div>
                    </td>
                    <td>
                        <select name="items[${newItemId}][predecessor]" class="form-select form-select-sm predecessor-select">
                            <option value="">{{ __('general.none') }}</option>
                        </select>
                    </td>
                    <td>
                        <select name="items[${newItemId}][dependency_type]" class="form-select form-select-sm dependency-type-select">
                            <option value="end_to_start">بعد الانتهاء</option>
                            <option value="start_to_start">بعد البداية</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1"
                               name="items[${newItemId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="0"
                               placeholder="رقم موجب أو سالب">
                        <small class="text-muted">رقم موجب أو سالب</small>
                    </td>
                    <td>
                        <textarea name="items[${newItemId}][notes]"
                                  class="form-control form-control-sm notes-textarea"
                                  rows="2"
                                  placeholder="أضف ملاحظات...">${originalNotes}</textarea>
                    </td>
                    <td>
                        <input type="date" name="items[${newItemId}][start_date]"
                               class="form-control form-control-sm item-start-date-input" >
                        <div class="calculated-start-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <input type="date" name="items[${newItemId}][end_date]"
                               class="form-control form-control-sm item-end-date-input" >
                        <div class="calculated-end-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success duplicate-item" title="نسخ">
                                <i class="fas fa-copy"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger remove-item" title="حذف">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </td>
                `;

                container.appendChild(row);
                updatePredecessorsDropdowns();
                setupRowEventListeners(row, newItemId);
                calculateAllDatesAndDurations();
            }

            // Helper function for translations in JavaScript
            function __(key) {
                const translations = {
                    'general.base_duration': 'Base Duration',
                    'general.days': 'days',
                    'general.calculated': 'Calculated',
                    'general.duplicate': 'Duplicate',
                    'general.remove': 'Remove',
                    'general.after_end': 'After End',
                    'general.after_start': 'After Start',
                    'general.positive_or_negative': 'Positive or negative',
                    'general.notes_placeholder': 'Add notes...',
                    'general.copy': 'Copy'
                };
                return translations[key] || key;
            }

            // ... (rest of the existing JavaScript functions remain the same, but updated to use the new structure)
            // Note: The calculateAllDatesAndDurations, updatePredecessorsDropdowns, and other existing functions
            // should be updated to work with the new table structure and duplicate items

            function updatePredecessorsDropdowns() {
                const allRows = container.querySelectorAll('tr[data-item-id]');
                allRows.forEach(currentRow => {
                    const currentItemId = currentRow.dataset.itemId;
                    const predecessorSelect = currentRow.querySelector('.predecessor-select');
                    const currentValue = predecessorSelect.value;
                    predecessorSelect.innerHTML = '<option value="">{{ __('general.none') }}</option>';

                    allRows.forEach(otherRow => {
                        const otherItemId = otherRow.dataset.itemId;
                        if (otherItemId !== currentItemId) {
                            const itemName = otherRow.querySelector('td:nth-child(2) .fw-semibold')
                                .textContent;
                            const option = document.createElement('option');
                            option.value = otherItemId;
                            option.textContent = itemName;
                            if (currentValue === otherItemId) {
                                option.selected = true;
                            }
                            predecessorSelect.appendChild(option);
                        }
                    });
                });
            }

            function calculateAllDatesAndDurations() {
                const projectStartDate = new Date(startDateInput.value);
                if (!projectStartDate || isNaN(projectStartDate)) {
                    container.querySelectorAll('tr[data-item-id]').forEach(row => {
                        row.querySelector('.item-start-date-input').value = '';
                        row.querySelector('.item-end-date-input').value = '';
                        row.querySelector('.calculated-start-date').textContent = '';
                        row.querySelector('.calculated-end-date').textContent = '';
                    });
                    return;
                }

                const weeklyHolidays = weeklyHolidaysInput.value.split(',').map(val => parseInt(val)).filter(val =>
                    !isNaN(val));

                const allRows = Array.from(container.querySelectorAll('tr[data-item-id]'));
                const itemsData = new Map();

                // First pass: collect all item data
                allRows.forEach(row => {
                    const itemId = row.dataset.itemId;
                    const predecessorId = row.querySelector('.predecessor-select').value;
                    const dependencyType = row.querySelector('.dependency-type-select').value;
                    const lag = parseInt(row.querySelector('.lag-input').value) || 0;
                    let duration = parseInt(row.dataset.calculatedDuration) || 0;
                    if (duration === 0) {
                        const durationInput = row.querySelector('.duration-input');
                        duration = parseInt(durationInput?.value) || 0;
                    }
                    if (duration === 0) {
                        const originalItem = workItems.find(i => i.id == itemId);
                        duration = originalItem?.duration || 1;
                    }

                    const startDateInput = row.querySelector('.item-start-date-input');
                    const endDateInput = row.querySelector('.item-end-date-input');

                    itemsData.set(itemId, {
                        row,
                        duration,
                        predecessorId,
                        dependencyType,
                        lag,
                        startDate: startDateInput.value ? new Date(startDateInput.value) : null,
                        endDate: endDateInput.value ? new Date(endDateInput.value) : null,
                        calculated: false
                    });
                });

                // Build dependency graph
                const dependencyGraph = new Map();
                itemsData.forEach((data, itemId) => {
                    if (data.predecessorId && itemsData.has(data.predecessorId)) {
                        if (!dependencyGraph.has(data.predecessorId)) {
                            dependencyGraph.set(data.predecessorId, []);
                        }
                        dependencyGraph.get(data.predecessorId).push({
                            successorId: itemId,
                            dependencyType: data.dependencyType,
                            lag: data.lag
                        });
                    }
                });

                // Calculate dates starting from independent items
                function calculateIndependentItems() {
                    itemsData.forEach((data, itemId) => {
                        if (!data.predecessorId) {
                            // Independent item - start from project start date
                            if (!data.startDate || data.startDate < projectStartDate) {
                                data.startDate = new Date(projectStartDate);
                            }
                            data.endDate = calculateWorkingEndDate(data.startDate, data.duration,
                                weeklyHolidays);
                            data.calculated = true;
                            updateDateDisplay(data);
                        }
                    });
                }

                function calculateDependentItems() {
                    const queue = Array.from(itemsData.keys()).filter(itemId => !itemsData.get(itemId)
                        .predecessorId);
                    const visited = new Set(queue);

                    while (queue.length > 0) {
                        const currentItemId = queue.shift();
                        const currentItem = itemsData.get(currentItemId);

                        if (dependencyGraph.has(currentItemId)) {
                            const successors = dependencyGraph.get(currentItemId);

                            successors.forEach(successorInfo => {
                                const successorId = successorInfo.successorId;
                                const successor = itemsData.get(successorId);

                                if (!visited.has(successorId)) {
                                    let baseDate;

                                    if (successorInfo.dependencyType === 'start_to_start') {
                                        baseDate = currentItem.startDate;
                                    } else { // end_to_start
                                        baseDate = currentItem.endDate;
                                    }

                                    if (baseDate) {
                                        successor.startDate = new Date(baseDate);
                                        successor.startDate.setDate(successor.startDate.getDate() +
                                            successorInfo.lag);

                                        // Adjust to working day
                                        successor.startDate = adjustToWorkingDay(successor.startDate,
                                            weeklyHolidays);

                                        successor.endDate = calculateWorkingEndDate(successor.startDate,
                                            successor.duration, weeklyHolidays);

                                        successor.calculated = true;
                                        updateDateDisplay(successor);

                                        if (successor.startDate < projectStartDate) {
                                            console.warn(
                                                `Item ${successorId} start date is before project start date`
                                            );
                                        }
                                    }

                                    visited.add(successorId);
                                    queue.push(successorId);
                                }
                            });
                        }
                    }
                }

                calculateIndependentItems();
                calculateDependentItems();

                // Calculate project end date based on all items
                calculateProjectEndDate();
            }

            function calculateProjectEndDate() {
                const allRows = container.querySelectorAll('tr[data-item-id]');
                let maxEndDate = null;

                allRows.forEach(row => {
                    const endDateInput = row.querySelector('.item-end-date-input');
                    if (endDateInput && endDateInput.value) {
                        const endDate = new Date(endDateInput.value);
                        if (!maxEndDate || endDate > maxEndDate) {
                            maxEndDate = endDate;
                        }
                    }
                });

                if (maxEndDate) {
                    endDateInput.value = maxEndDate.toISOString().split('T')[0];
                }
            }

            function adjustToWorkingDay(date, weeklyHolidays) {
                const adjustedDate = new Date(date);
                while (weeklyHolidays.includes(adjustedDate.getDay())) {
                    adjustedDate.setDate(adjustedDate.getDate() + 1);
                }
                return adjustedDate;
            }

            function calculateWorkingEndDate(startDate, durationDays, weeklyHolidays) {
                if (durationDays <= 0) return new Date(startDate);

                let remainingDays = durationDays;
                let currentDate = new Date(startDate);

                // Start date counts as day 1
                remainingDays--;

                while (remainingDays > 0) {
                    currentDate.setDate(currentDate.getDate() + 1);
                    if (!weeklyHolidays.includes(currentDate.getDay())) {
                        remainingDays--;
                    }
                }

                return currentDate;
            }

            function updateDateDisplay(itemData) {
                if (itemData.startDate) {
                    const startInput = itemData.row.querySelector('.item-start-date-input');
                    const calculatedStartDisplay = itemData.row.querySelector('.calculated-start-date');
                    if (startInput) {
                        startInput.value = itemData.startDate.toISOString().split('T')[0];
                    }
                    if (calculatedStartDisplay) {
                        calculatedStartDisplay.textContent =
                            `Calculated: ${itemData.startDate.toLocaleDateString('en-CA')}`;
                    }
                }
                if (itemData.endDate) {
                    const endInput = itemData.row.querySelector('.item-end-date-input');
                    const calculatedEndDisplay = itemData.row.querySelector('.calculated-end-date');
                    if (endInput) {
                        endInput.value = itemData.endDate.toISOString().split('T')[0];
                    }
                    if (calculatedEndDisplay) {
                        calculatedEndDisplay.textContent =
                            `Calculated: ${itemData.endDate.toLocaleDateString('en-CA')}`;
                    }
                }
            }

            // Event listeners for templates
            templateCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const templateId = this.value;

                    if (this.checked) {
                        // Load template data via AJAX
                        fetch(`/project-templates/${templateId}/data`)
                            .then(response => response.json())
                            .then(templateData => {
                                // Apply template project settings
                                if (templateData.status) document.querySelector(
                                    'select[name="status"]').value = templateData.status;
                                if (templateData.project_type_id) document.querySelector(
                                        'select[name="project_type_id"]').value = templateData
                                    .project_type_id;
                                if (templateData.working_days) document.querySelector(
                                        'input[name="working_days"]').value = templateData
                                    .working_days;
                                if (templateData.daily_work_hours) document.querySelector(
                                        'input[name="daily_work_hours"]').value = templateData
                                    .daily_work_hours;
                                if (templateData.weekly_holidays) {
                                    document.getElementById('weekly_holidays_input').value =
                                        templateData.weekly_holidays;
                                    // Update checkboxes
                                    const holidays = templateData.weekly_holidays.split(',');
                                    weeklyHolidayCheckboxes.forEach(cb => {
                                        cb.checked = holidays.includes(cb.value);
                                    });
                                }
                                if (templateData.working_zone) document.querySelector(
                                        'input[name="working_zone"]').value = templateData
                                    .working_zone;

                                // Load template items
                                const categories = templateData.categories || [];
                                categories.forEach(category => {
                                    const items = category.items || [];
                                    items.forEach(item => {
                                        if (!document.querySelector(
                                                `tr[data-item-id="${item.work_item_id}"]`
                                                )) {
                                            // Create item row with template data
                                            const row = addItemToContainer(item
                                                .work_item_id, '', null,
                                                `template-${templateId}`);
                                            if (row) {
                                                // Fill in template values
                                                row.querySelector(
                                                        '.total-quantity')
                                                    .value = item
                                                    .default_quantity || 0;
                                                row.querySelector(
                                                        '.estimated-daily-qty')
                                                    .value = item
                                                    .estimated_daily_qty || 0;
                                                row.querySelector(
                                                        '.duration-input')
                                                    .value = item.duration || 0;
                                                row.querySelector('.lag-input')
                                                    .value = item.lag || 0;
                                                row.querySelector(
                                                        '.notes-textarea')
                                                    .value = item.notes || '';
                                                row.querySelector(
                                                        '.dependency-type-select'
                                                        ).value = item
                                                    .dependency_type ||
                                                    'end_to_start';

                                                // Mark checkbox as selected
                                                const workItemCheckbox =
                                                    document.querySelector(
                                                        `input[value="${item.work_item_id}"].work-item-checkbox`
                                                        );
                                                if (workItemCheckbox) {
                                                    workItemCheckbox.checked =
                                                        true;
                                                    updateWorkItemStyle(
                                                        workItemCheckbox);
                                                }
                                            }
                                        }
                                    });
                                });

                                // Update predecessors after all items are loaded
                                setTimeout(() => {
                                    categories.forEach(category => {
                                        category.items.forEach(item => {
                                            if (item.predecessor) {
                                                const row = document
                                                    .querySelector(
                                                        `tr[data-item-id="${item.work_item_id}"]`
                                                        );
                                                if (row) {
                                                    const
                                                        predecessorSelect =
                                                        row
                                                        .querySelector(
                                                            '.predecessor-select'
                                                            );
                                                    // Find predecessor by work_item_id
                                                    const
                                                        predecessorRow =
                                                        Array.from(
                                                            document
                                                            .querySelectorAll(
                                                                'tr[data-item-id]'
                                                                ))
                                                        .find(r => r
                                                            .querySelector(
                                                                'input[name*="[work_item_id]"]'
                                                                )
                                                            .value ==
                                                            item
                                                            .predecessor
                                                            );
                                                    if (
                                                        predecessorRow) {
                                                        predecessorSelect
                                                            .value =
                                                            predecessorRow
                                                            .dataset
                                                            .itemId;
                                                    }
                                                }
                                            }
                                        });
                                    });
                                    updatePredecessorsDropdowns();
                                    calculateAllDatesAndDurations();
                                }, 100);
                            })
                            .catch(error => {
                                console.error('Error loading template:', error);
                                alert('خطأ في تحميل القالب');
                            });
                    } else {
                        // Remove template items
                        document.querySelectorAll(
                                `tr[data-template-source="template-${templateId}"]`)
                            .forEach(el => {
                                const itemId = el.dataset.itemId;
                                const workItemCheckbox = document.querySelector(
                                    `input[value="${itemId}"].work-item-checkbox`);
                                if (workItemCheckbox) {
                                    workItemCheckbox.checked = false;
                                    updateWorkItemStyle(workItemCheckbox);
                                }
                                el.remove();
                            });
                        updatePredecessorsDropdowns();
                        calculateAllDatesAndDurations();
                    }
                });
            });

            [startDateInput,
                document.querySelector('input[name="working_days"]'),
                document.querySelector('input[name="daily_work_hours"]')
            ].forEach(input => {
                if (input) {
                    input.addEventListener('change', calculateAllDatesAndDurations);
                }
            });

            // Prevent form submission on Enter key
            document.getElementById('projectForm').addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && e.target.type !== 'submit') {
                    e.preventDefault();
                    return false;
                }
            });


            document.getElementById('projectForm').addEventListener('submit', function(e) {
                // Check which button was clicked
                const clickedButton = e.submitter;
                const isDraft = clickedButton && clickedButton.getAttribute('name') === 'save_as_draft';

                console.log('Form submitted, isDraft:', isDraft);
                console.log('Clicked button:', clickedButton);

                // For draft, only require project name
                if (isDraft) {
                    const projectName = document.querySelector('input[name="name"]').value;
                    if (!projectName.trim()) {
                        e.preventDefault();
                        alert('{{ __('general.project_name_required') }}');
                        return false;
                    }
                    // Allow draft submission without further validation
                    return true;
                }

                // For normal save, validate everything
                const checkedEmployees = document.querySelectorAll('input[name="employees[]"]:checked');
                if (checkedEmployees.length === 0) {
                    e.preventDefault();
                    alert('{{ __('general.select_at_least_one_employee') }}');
                    return false;
                }

                const selectedItems = container.querySelectorAll('tr[data-item-id]');
                if (selectedItems.length === 0) {
                    e.preventDefault();
                    alert('{{ __('general.select_at_least_one_work_item') }}');
                    return false;
                }

                let hasInvalidDates = false;
                let hasDateBeforeProjectStart = false;

                selectedItems.forEach(row => {
                    const startDateInput = row.querySelector('.item-start-date-input');
                    const endDateInput = row.querySelector('.item-end-date-input');
                    const projectStartDate = new Date(document.getElementById('start_date').value);
                    const itemStartDate = new Date(startDateInput.value);

                    if (!startDateInput || !startDateInput.value || !endDateInput || !endDateInput
                        .value) {
                        hasInvalidDates = true;
                    }

                    if (itemStartDate < projectStartDate) {
                        hasDateBeforeProjectStart = true;
                    }
                });

                if (hasInvalidDates) {
                    e.preventDefault();
                    alert('{{ __('general.please_set_dates_for_all_items') }}');
                    return false;
                }

                if (hasDateBeforeProjectStart) {
                    const proceed = confirm(
                        '{{ __('general.some_items_start_before_project_start_date_continue') }}');
                    if (!proceed) {
                        e.preventDefault();
                        return false;
                    }
                }
            });
        });
    </script>

    <!-- Save as Template Modal -->
    <div class="modal fade" id="saveAsTemplateModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('general.save_as_template') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('general.template_name') }}</label>
                        <input type="text" class="form-control" id="modal_template_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('general.description') }}</label>
                        <textarea class="form-control" id="modal_template_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('general.cancel') }}</button>
                    <button type="button" class="btn btn-primary"
                        onclick="saveCurrentAsTemplate()">{{ __('general.save_template') }}</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function saveCurrentAsTemplate() {
            const templateName = document.getElementById('modal_template_name').value;
            const templateDescription = document.getElementById('modal_template_description').value;

            if (!templateName.trim()) {
                alert('{{ __('general.template_name_required') }}');
                return;
            }

            const selectedItems = document.querySelectorAll('#selected-items-container tr[data-item-id]');
            if (selectedItems.length === 0) {
                alert('{{ __('general.select_at_least_one_work_item') }}');
                return;
            }

            // Collect current form data
            const formData = new FormData();
            formData.append('_token', document.querySelector('input[name="_token"]').value);
            formData.append('name', templateName);
            formData.append('description', templateDescription);
            formData.append('status', document.querySelector('select[name="status"]').value || 'active');
            formData.append('project_type_id', document.querySelector('select[name="project_type_id"]').value || '');
            formData.append('working_days', document.querySelector('input[name="working_days"]').value || '6');
            formData.append('daily_work_hours', document.querySelector('input[name="daily_work_hours"]').value || '8');
            formData.append('weekly_holidays', document.getElementById('weekly_holidays_input').value || '');
            formData.append('working_zone', document.querySelector('input[name="working_zone"]').value || '');

            // Collect items with proper indexing
            selectedItems.forEach((row, index) => {
                const workItemId = row.querySelector('input[name*="[work_item_id]"]').value;
                const defaultQuantity = row.querySelector('.total-quantity').value || '0';
                const estimatedDailyQty = row.querySelector('.estimated-daily-qty').value || '0';
                const duration = row.querySelector('.duration-input').value || '0';
                const predecessor = row.querySelector('.predecessor-select').value || '';
                const dependencyType = row.querySelector('.dependency-type-select').value || 'end_to_start';
                const lag = row.querySelector('.lag-input').value || '0';
                const notes = row.querySelector('.notes-textarea').value || '';
                const itemOrder = row.querySelector('.item-order').value || index;

                formData.append(`items[${index}][work_item_id]`, workItemId);
                formData.append(`items[${index}][default_quantity]`, defaultQuantity);
                formData.append(`items[${index}][estimated_daily_qty]`, estimatedDailyQty);
                formData.append(`items[${index}][duration]`, duration);
                formData.append(`items[${index}][predecessor]`, predecessor);
                formData.append(`items[${index}][dependency_type]`, dependencyType);
                formData.append(`items[${index}][lag]`, lag);
                formData.append(`items[${index}][notes]`, notes);
                formData.append(`items[${index}][item_order]`, itemOrder);
            });

            fetch('{{ route('project-templates.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    alert('{{ __('general.template_created_successfully') }}');
                    document.getElementById('modal_template_name').value = '';
                    document.getElementById('modal_template_description').value = '';
                    const modal = bootstrap.Modal.getInstance(document.getElementById('saveAsTemplateModal'));
                    modal.hide();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('{{ __('general.error_occurred') }}');
                });
        }
    </script>

    <style>
        .modern-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .gradient-header {
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            padding: 1rem 1.5rem;
        }

        .divider {
            border-top: 2px dashed #e5e7eb;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
            border: none;
            border-radius: 2rem;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 0.5rem 1rem rgba(37, 99, 235, 0.3);
        }

        /* Force visible overflow for search dropdown */
        .card, .card-body, form, .mb-4, .position-relative {
            overflow: visible !important;
        }

        .form-control,
        .form-select {
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
            border-color: #3b82f6;
        }

        /* Select2 Custom Styles */
        .select2-container--default .select2-selection--single {
            height: 45px;
            border: 2px solid #3b82f6;
            border-radius: 0.5rem;
            background: #fff;
            transition: all 0.3s ease;
        }

        .select2-container--default .select2-selection--single:hover {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 41px;
            padding-left: 15px;
            padding-right: 35px;
            color: #374151;
            font-size: 0.95rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #9ca3af;
            font-weight: 500;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 41px;
            right: 10px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #3b82f6 transparent transparent transparent;
        }

        .select2-dropdown {
            border: 2px solid #3b82f6;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Dynamic Search Component Styles */
        .search-input {
            border: 2px solid #3b82f6 !important;
            border-radius: 0.75rem !important;
            padding: 12px 50px 12px 20px !important;
            font-size: 1.1rem !important;
            font-weight: 500 !important;
            background: #fff !important;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.1) !important;
            transition: all 0.3s ease !important;
        }

        .search-input:focus {
            border-color: #2563eb !important;
            outline: none !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15) !important;
            transform: translateY(-1px);
        }

        .search-input::placeholder {
            color: #9ca3af !important;
            font-style: italic !important;
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #3b82f6;
            font-size: 1.2rem;
            pointer-events: none;
        }

        .search-loading {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #3b82f6;
            font-size: 1.2rem;
        }

        .search-results-dropdown {
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            right: 0 !important;
            background: #fff !important;
            border: 2px solid #3b82f6 !important;
            border-top: none !important;
            border-radius: 0 0 0.75rem 0.75rem !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
            z-index: 99999 !important;
            max-height: 400px !important;
            overflow-y: auto !important;
        }

        .search-results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-bottom: 1px solid #3b82f6;
            font-weight: 600;
            color: #1e40af;
        }

        .btn-close-results {
            background: none;
            border: none;
            color: #6b7280;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .btn-close-results:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .search-results-list {
            max-height: 320px;
            overflow-y: auto;
        }

        .search-result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .search-result-item:hover {
            background: #f8fafc;
            border-left: 4px solid #3b82f6;
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .result-content {
            flex: 1;
        }

        .result-name {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .result-category {
            font-size: 0.85rem;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .result-description {
            font-size: 0.8rem;
            color: #9ca3af;
            font-style: italic;
        }

        .result-actions {
            margin-left: 15px;
        }

        .add-item-btn {
            background: #3b82f6 !important;
            border: none !important;
            padding: 6px 12px !important;
            font-size: 0.85rem !important;
            border-radius: 0.5rem !important;
            transition: all 0.2s ease !important;
        }

        .add-item-btn:hover {
            background: #2563eb !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }

        .load-more-container {
            text-align: center;
            padding: 15px;
            border-top: 1px solid #f3f4f6;
            background: #f8fafc;
        }

        .load-more-btn {
            background: none !important;
            border: 2px solid #3b82f6 !important;
            color: #3b82f6 !important;
            padding: 8px 20px !important;
            border-radius: 0.5rem !important;
            transition: all 0.2s ease !important;
        }

        .load-more-btn:hover {
            background: #3b82f6 !important;
            color: #fff !important;
            transform: translateY(-1px);
        }

        .no-results, .error-results {
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-style: italic;
        }

        .error-results {
            color: #dc2626;
        }

        .search-results-footer {
            padding: 8px 15px;
            background: #f8fafc;
            border-top: 1px solid #f3f4f6;
            text-align: center;
            color: #6b7280;
        }

        .select2-result-item {
            padding: 0.5rem 0;
        }

        .select2-results__option {
            padding: 0.75rem 1rem;
            transition: background 0.2s ease;
        }

        .select2-results__option--highlighted {
            background: #dbeafe !important;
            color: #1e40af !important;
        }

        .select2-results__option--selected {
            background: #3b82f6 !important;
            color: white !important;
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background: #f3f4f6;
        }

        /* Search indicator animation */
        .select2-search-enabled {
            position: relative;
        }

        .select2-search-enabled::before {
            content: '\f002';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            right: 45px;
            top: 50%;
            transform: translateY(-50%);
            color: #3b82f6;
            font-size: 1.1rem;
            pointer-events: none;
            z-index: 1;
        }

        #selected-items-table {
            font-size: 0.875rem;
        }

        #selected-items-table th {
            white-space: nowrap;
            font-size: 0.8rem;
        }

        #selected-items-table .form-control-sm,
        #selected-items-table .form-select-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.775rem;
        }

        .item-duration {
            min-width: 60px;
        }

        .item-start-date,
        .item-end-date {
            min-width: 100px;
            font-size: 0.75rem;
        }

        .calculated-start-date,
        .calculated-end-date {
            font-size: 0.7rem;
        }

        .drag-handle {
            cursor: move;
            color: #6c757d;
        }

        .sortable-table tr {
            cursor: move;
        }

        .sortable-table tr.sortable-ghost {
            opacity: 0.4;
        }

        .notes-textarea {
            resize: vertical;
            min-height: 60px;
        }

        .weekly-holiday-checkbox {
            margin-right: 0.25rem;
        }

        .form-check-label.small {
            font-size: 0.8rem;
        }

        .nav-tabs .nav-link.active {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
        }
    </style>
@endsection
