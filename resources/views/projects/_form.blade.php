{{-- CSRF Token (if not already included in parent form) --}}
@if(!isset($csrfIncluded))
    @csrf
@endif

{{-- Basic Project Info --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-folder-open me-1"></i>{{ __('general.project_name') }}</label>
                        <input type="text" name="name" class="form-control rounded-pill shadow-sm"
                            value="{{ old('name', optional($project)->name) }}" required id="project-name-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-user-tie me-1"></i>{{ __('general.client') }}</label>
                        <select required name="client_id" class="form-select rounded-pill shadow-sm" id="client-id-select">
                            <option value="">{{ __('general.select_client') }}</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', optional($project)->client_id) == $client->id)>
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
                            <option value="pending" {{ old('status', optional($project)->status ?: 'pending') == 'pending' ? 'selected' : '' }}>
                                {{ __('general.status_pending') }}
                            </option>
                            <option value="active" {{ old('status', optional($project)->status) == 'active' ? 'selected' : '' }}>
                                {{ __('general.status_active') }}
                            </option>
                            <option value="completed" {{ old('status', optional($project)->status) == 'completed' ? 'selected' : '' }}>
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
                                    {{ old('project_type_id', optional($project)->project_type_id) == $type->id ? 'selected' : '' }}>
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
                            value="{{ old('start_date', ($project && $project->start_date) ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-calendar-check me-1"></i>{{ __('general.end_date') }}</label>
                        <input type="date" name="end_date" id="end_date" class="form-control rounded-pill shadow-sm"
                            value="{{ old('end_date', ($project && $project->end_date) ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '') }}">
                        <small class="text-muted">يتم الحساب تلقائياً من البنود</small>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-align-left me-1"></i>{{ __('general.description') }}</label>
                    <textarea name="description" class="form-control shadow-sm rounded-3" rows="3">{{ old('description', optional($project)->description) }}</textarea>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary">
                            {{ __('general.working_days_per_week') }}
                        </label>
                        <input type="number" name="working_days" id="working_days"
                            class="form-control rounded-pill shadow-sm" min="1" max="7"
                            value="{{ old('working_days', optional($project)->working_days) }}">
                        <small class="text-muted">{{ __('general.working_days_hint') }}</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary">
                            {{ __('general.daily_work_hours') }}
                        </label>
                        <input type="number" name="daily_work_hours" id="daily_work_hours"
                            class="form-control rounded-pill shadow-sm" min="1" max="24"
                            value="{{ old('daily_work_hours', optional($project)->daily_work_hours) }}">
                        <small class="text-muted">{{ __('general.daily_work_hours_hint') }}</small>
                    </div>
                </div>

                {{-- أيام العطلات الأسبوعية --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary">
                        {{ __('general.weekly_holidays') }}
                    </label>
                    <div class="border rounded-3 p-3 bg-light shadow-sm">
                        <div class="row g-3">
                            @php
                                $oldHolidays = old('weekly_holidays', optional($project)->weekly_holidays);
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
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="form-check form-check-lg">
                                        <input class="form-check-input weekly-holiday-checkbox fs-5" type="checkbox"
                                            value="{{ $dayValue }}" id="holiday_{{ $dayName }}"
                                            style="width: 1.5em; height: 1.5em; cursor: pointer;"
                                            {{ in_array((string) $dayValue, $holidaysArray) ? 'checked' : '' }}>
                                        <label class="form-check-label fs-6 fw-normal" for="holiday_{{ $dayName }}" style="cursor: pointer; padding-top: 0.2em;">
                                            {{ __('general.' . $dayName) }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <input type="hidden" name="weekly_holidays" id="weekly_holidays_input"
                        value="{{ old('weekly_holidays', '') }}">
                    <small class="text-muted">{{ __('general.weekly_holidays_hint') }}</small>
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
                                        <small class="text-muted">{{ $template['items_count'] ?? 0 }} items</small>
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

                <div class="mb-4" style="overflow: visible !important;">
                    <label class="form-label fw-semibold text-primary d-flex align-items-center">
                        <i class="fas fa-list-check me-2"></i>
                        {{ __('general.select_items_for_project') }}

                    </label>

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

                        <div id="searchResults" class="search-results-dropdown" style="display: none;">
                            <div class="search-results-header">
                                <span class="results-count">0 نتائج</span>
                                <button type="button" class="btn-close-results" onclick="closeSearchResults()">
                                    <i class="fas fa-times"></i>
                                </button>
                                            </div>
                            <div id="searchResultsList" class="search-results-list">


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
                    </small>
                </div>

                <div class="mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">{{ __('general.selected_items') }}</h6>
                        <small class="text-muted">{{ __('general.drag_to_reorder') }}</small>
                    </div>
                    
                    {{-- مربع البحث في البنود --}}
                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="position-relative flex-grow-1">
                                <input type="text" id="itemsSearchInput" class="form-control items-search-input" placeholder="ابحث في البنود (الاسم، الوحدة، الفئة)..." autocomplete="off">
                                <div class="items-search-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <div id="itemsSearchCounter" class="items-search-counter" style="display: none;">
                                    <span class="badge bg-primary">0</span>
                                </div>
                            </div>
                            <button type="button" id="resetItemsSearch" class="btn btn-outline-secondary" title="مسح البحث">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <table class="table table-bordered " id="selected-items-table">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 30px;">
                                    <input type="checkbox" id="selectAllItems" class="form-check-input" title="تحديد الكل">
                                </th>
                                <th style="width: 50px;">#</th>
                                <th>{{ __('general.item_name') }}</th>
                                <th style="width: 500px;">{{ __('general.notes              ') }}</th>
                                <th >{{ __('general.total_quantity') }}</th>
                                <th>{{ __('general.estimated_daily_qty') }}</th>
                                <th>{{ __('general.estimated_duration') }}</th>
                                <th>{{ __('general.predecessor') }}</th>
                                <th>{{ __('general.dependency_type') }}</th>
                                <th>{{ __('general.lag') }}</th>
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
                        name="working_zone" value="{{ old('working_zone', optional($project)->working_zone) }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-users me-1"></i>{{ __('general.employees') }}</label>
                    <div class="border rounded-3 p-3 bg-light shadow-sm" style="max-height: 220px; overflow-y: auto;">
                        @foreach ($employees as $employee)
                            <div class="form-check py-2">
                                <input class="form-check-input" type="checkbox" name="employees[]"
                                    id="employee_{{ $employee->id }}" value="{{ $employee->id }}"
                                    {{ in_array($employee->id, old('employees', optional($project)->employees ? $project->employees->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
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
                    <button type="submit" form="projectForm" name="save_type" value="normal" class="btn btn-gradient me-2 px-4">
                        <i class="fas fa-save me-1"></i> {{ __('general.save') }}
                    </button>

                    <button type="submit" form="projectForm" name="save_as_draft" value="1" class="btn btn-outline-warning me-2 px-4">
                        <i class="fas fa-file-alt me-1"></i> {{ __('general.save_as_draft') }}
                    </button>



                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-times me-1"></i> {{ __('general.close') }}
                    </a>
                </div>

    <script src="https://raw.githack.com/SortableJS/Sortable/master/Sortable.js"></script>
    
    <style>
    .selected-for-drag {
        background-color: #e3f2fd !important;
        border: 2px solid #2196f3 !important;
        box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
    }
    
    .selected-for-drag td {
        background-color: transparent;
    }
    
    .sortable-ghost {
        opacity: 0.4;
    }
    
    .sortable-chosen {
        background-color: #f5f5f5;
    }
    
    .item-select-checkbox {
        transform: scale(1.2);
    }
    
    #selectAllItems {
        transform: scale(1.2);
    }
    
    .item-number {
        font-weight: bold;
        font-size: 0.9rem;
        min-width: 30px;
        display: inline-block;
    }
    
    .drag-handle {
        user-select: none;
    }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const workItems = @json($workItems);
            const project = @json(isset($project) ? $project : null);
            const projectItems = @json($projectItems ?? []);
            const container = document.getElementById('selected-items-container');
            const templateCheckboxes = document.querySelectorAll('.template-checkbox');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const weeklyHolidaysInput = document.getElementById('weekly_holidays_input');
            const weeklyHolidayCheckboxes = document.querySelectorAll('.weekly-holiday-checkbox');
            let currentTemplateId = null;
            let itemCounter = 0; // Counter for unique IDs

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
                                data-category="${item.category || ''}"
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
                    const category = this.getAttribute('data-category');
                    const description = this.getAttribute('data-description');
                    addWorkItem(id, name, unit, categoryId, category, description);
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
            window.addWorkItem = function(id, name, unit, categoryId, category, description) {
                // Add to workItems array if not exists
                if (!workItems.find(i => i.id == id)) {
                    workItems.push({
                        id: id,
                        name: name,
                        unit: unit,
                        category_id: categoryId,
                        category: category,
                        description: description
                    });
                }

                // Add item to table (unique ID will be generated automatically)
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

            // Initialize Items Search Functionality
            const itemsSearchInput = document.getElementById('itemsSearchInput');
            const itemsSearchCounter = document.getElementById('itemsSearchCounter');
            const resetItemsSearchBtn = document.getElementById('resetItemsSearch');
            
            if (itemsSearchInput) {
                itemsSearchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();
                    const rows = container.querySelectorAll('tr[data-item-id]');
                    let visibleCount = 0;
                    
                    rows.forEach(row => {
                        const itemName = row.querySelector('td:nth-child(3) .fw-semibold')?.textContent?.toLowerCase() || '';
                        const itemCategory = row.querySelector('td:nth-child(3) small:nth-child(2)')?.textContent?.toLowerCase() || '';
                        const itemUnit = row.querySelector('td:nth-child(3) small:nth-child(3)')?.textContent?.toLowerCase() || '';
                        
                        const matchesSearch = itemName.includes(searchTerm) || 
                                            itemCategory.includes(searchTerm) || 
                                            itemUnit.includes(searchTerm);
                        
                        if (matchesSearch || searchTerm === '') {
                            row.style.display = '';
                            visibleCount++;
                        } else {
                            row.style.display = 'none';
                        }
                    });
                    
                    // Update counter
                    if (searchTerm && itemsSearchCounter) {
                        itemsSearchCounter.style.display = 'block';
                        itemsSearchCounter.querySelector('.badge').textContent = visibleCount;
                    } else if (itemsSearchCounter) {
                        itemsSearchCounter.style.display = 'none';
                    }
                    
                    // Update item numbers for visible items only
                    updateVisibleItemNumbers();
                });
            }
            
            // Reset search functionality
            if (resetItemsSearchBtn) {
                resetItemsSearchBtn.addEventListener('click', function() {
                    itemsSearchInput.value = '';
                    const rows = container.querySelectorAll('tr[data-item-id]');
                    rows.forEach(row => {
                        row.style.display = '';
                    });
                    if (itemsSearchCounter) {
                        itemsSearchCounter.style.display = 'none';
                    }
                    updateVisibleItemNumbers();
                    itemsSearchInput.focus();
                });
            }
            
            // Update numbers for visible items only
            function updateVisibleItemNumbers() {
                const visibleRows = Array.from(container.querySelectorAll('tr[data-item-id]')).filter(row => row.style.display !== 'none');
                visibleRows.forEach((row, index) => {
                    const numberBadge = row.querySelector('.item-number');
                    if (numberBadge) {
                        numberBadge.textContent = index + 1;
                    }
                });
            }

            // Initialize Sortable for drag & drop with multi-select support
            const sortable = Sortable.create(container, {
                handle: '.drag-handle',
                animation: 150,
                multiDrag: true,
                selectedClass: 'selected-for-drag',
                fallbackTolerance: 3,
                avoidImplicitDeselect: false,
                onEnd: function(evt) {
                    updateItemOrders();
                    calculateAllDatesAndDurations();
                },
                onSelect: function(evt) {
                    const checkbox = evt.item.querySelector('.item-select-checkbox');
                    if (checkbox) checkbox.checked = true;
                    evt.item.classList.add('selected-for-drag');
                },
                onDeselect: function(evt) {
                    const checkbox = evt.item.querySelector('.item-select-checkbox');
                    if (checkbox) checkbox.checked = false;
                    evt.item.classList.remove('selected-for-drag');
                }
            });
            
            // Select all functionality
            document.getElementById('selectAllItems').addEventListener('change', function() {
                const checkboxes = container.querySelectorAll('.item-select-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = this.checked;
                    updateRowSelection(cb);
                });
            });
            
            // Update row selection styling
            function updateRowSelection(checkbox) {
                const row = checkbox.closest('tr');
                if (checkbox.checked) {
                    row.classList.add('selected-for-drag');
                    // Force Sortable to recognize selection
                    if (sortable && sortable.select) {
                        sortable.select(row);
                    }
                } else {
                    row.classList.remove('selected-for-drag');
                    // Force Sortable to deselect
                    if (sortable && sortable.deselect) {
                        sortable.deselect(row);
                    }
                }
            }

            // Update item orders and numbers after drag & drop
            function updateItemOrders() {
                const rows = container.querySelectorAll('tr[data-item-id]');
                rows.forEach((row, index) => {
                    const orderInput = row.querySelector('.item-order');
                    const numberBadge = row.querySelector('.item-number');
                    if (orderInput) {
                        orderInput.value = index;
                    }
                    if (numberBadge) {
                        numberBadge.textContent = index + 1;
                    }
                });
                // Update predecessor dropdowns with new numbers
                updatePredecessorsDropdowns();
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
            // Function to detect duplicates and suggest auto-numbering
            function getDuplicateCount(itemId) {
                const existingRows = container.querySelectorAll('tr[data-item-id]');
                let count = 0;
                existingRows.forEach(row => {
                    const workItemInput = row.querySelector('input[name*="[work_item_id]"]');
                    if (workItemInput && workItemInput.value == itemId) {
                        count++;
                    }
                });
                return count;
            }

            function getSuggestedLabel(itemId, itemName) {
                const duplicateCount = getDuplicateCount(itemId);
                if (duplicateCount === 0) return ''; // First occurrence, no label needed

                // Auto-suggest labels based on count
                const suggestions = [
                    'الأول', 'الثاني', 'الثالث', 'الرابع', 'الخامس',
                    'السادس', 'السابع', 'الثامن', 'التاسع', 'العاشر'
                ];

                if (duplicateCount < suggestions.length) {
                    return suggestions[duplicateCount];
                }
                return `#${duplicateCount + 1}`;
            }

            function addItemToContainer(itemId, quantity = '', fallback = null, source = null, uniqueId = null) {
                if (!itemId) return;

                // Always generate unique ID to allow duplicates
                itemCounter++;
                const rowId = uniqueId || ('item_' + itemCounter + '_' + Date.now() + '_' + itemId);

                const item = workItems.find(i => i.id == itemId) || fallback;
                if (!item) return;

                const name = item?.name || `Item #${itemId}`;
                const unit = item?.unit || '';
                const category = item?.category || '';
                const expectedDaily = item?.expected_quantity_per_day || 0;
                const baseDuration = item?.duration || 0;
                const itemPredecessor = item?.predecessor_id || '';
                const itemLag = item?.lag || 0;
                const itemDependencyType = item?.dependency_type || 'end_to_start';

                // Auto-suggest label for duplicates
                const suggestedLabel = getSuggestedLabel(itemId, name);
                const isDuplicate = getDuplicateCount(itemId) > 0;

                const row = document.createElement('tr');
                row.dataset.itemId = rowId;
                row.dataset.workItemId = itemId; // Store work_item_id for duplicate detection
                if (source) row.dataset.templateSource = source;

                // Add visual indicator for duplicates
                if (isDuplicate) {
                    row.classList.add('duplicate-item-row');
                }

                const rowCount = container.querySelectorAll('tr[data-item-id]').length;

                // Prepare duplicate badge
                const duplicateBadge = isDuplicate ?
                    `<span class="badge bg-warning text-dark ms-2" title="بند مكرر"><i class="fas fa-clone"></i> ${suggestedLabel}</span>` : '';

                row.innerHTML = `
                    <td class="drag-handle text-center" style="cursor: move;">
                        <input type="checkbox" class="item-select-checkbox form-check-input me-2" data-row-id="${rowId}">
                        <i class="fas fa-grip-vertical text-muted"></i>
                        <input type="hidden" class="item-order" name="items[${rowId}][item_order]" value="${rowCount}">
                    </td>
                    <td class="text-center">
                        <span class="badge bg-primary item-number">${rowCount + 1}</span>
                    </td>
                    <td style="width: 200px;">
                        <input type="hidden" name="items[${rowId}][work_item_id]" value="${itemId}">
                        <div class="fw-semibold">
                            ${name}
                            ${duplicateBadge}
                        </div>
                        ${category ? `<small class="text-muted d-block"><i class="fas fa-folder me-1"></i>${category}</small>` : ''}
                        ${unit ? `<small class="text-muted d-block"><i class="fas fa-ruler me-1"></i>${unit}</small>` : ''}
                    </td>
                    <td style="width: 500px;">
                        <textarea name="items[${rowId}][notes]"
                                  class="form-control form-control-sm notes-textarea"
                                  rows="4"
                                  placeholder="أضف ملاحظات...">${item?.notes || ''}</textarea>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${rowId}][total_quantity]"
                               class="form-control form-control-sm total-quantity"
                               value="${quantity || item?.total_quantity || '0'}" >
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${rowId}][estimated_daily_qty]"
                               class="form-control form-control-sm estimated-daily-qty"
                               value="${expectedDaily || '0'}">
                    </td>
                    <td>
                        <input type="number" step="1" min="0"
                               name="items[${rowId}][duration]"
                               class="form-control form-control-sm duration-input"
                               value="${baseDuration}">
                        <div class="calculated-duration small text-muted mt-1"></div>
                    </td>
                    <td>
                        <select name="items[${rowId}][predecessor]" class="form-select form-select-sm predecessor-select">
                            <option value="">{{ __('general.none') }}</option>
                        </select>
                    </td>
                    <td>
                        <select name="items[${rowId}][dependency_type]" class="form-select form-select-sm dependency-type-select">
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
                               name="items[${rowId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${itemLag || '0'}"
                               placeholder="رقم موجب أو سالب">
                        <small class="text-muted">رقم موجب أو سالب</small>
                    </td>

                    <td>
                        <input type="date" name="items[${rowId}][start_date]"
                               class="form-control form-control-sm item-start-date-input" >
                        <div class="calculated-start-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <input type="date" name="items[${rowId}][end_date]"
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
                setupRowEventListeners(row, itemId, rowId);
                
                // Add checkbox event listener
                const checkbox = row.querySelector('.item-select-checkbox');
                checkbox.addEventListener('change', function() {
                    updateRowSelection(this);
                    updateSelectAllState();
                    
                    // Sync with Sortable selection
                    if (this.checked) {
                        sortable.select(row);
                    } else {
                        sortable.deselect(row);
                    }
                });
                
                // Update all numbers after adding new item
                updateAllItemNumbers();

                // Trigger initial duration calculation
                setTimeout(() => {
                    const totalQtyInput = row.querySelector('.total-quantity');
                    const estimatedQtyInput = row.querySelector('.estimated-daily-qty');
                    if (totalQtyInput && estimatedQtyInput) {
                        totalQtyInput.dispatchEvent(new Event('input'));
                    }
                }, 100);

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
                    const startDate = new Date(projectStartDate);
                    startDate.setDate(startDate.getDate() + 1);
                    startDateInput.value = startDate.toISOString().split('T')[0];
                } else {
                    const tomorrow = new Date();
                    tomorrow.setDate(tomorrow.getDate() + 1);
                    startDateInput.value = tomorrow.toISOString().split('T')[0];
                }

                // trigger calculation for this row
                calculateAllDatesAndDurations();

                // Show notification for duplicate items
                if (isDuplicate) {
                    showDuplicateNotification(name, suggestedLabel);
                }

                return row;
            }

            // Update select all checkbox state
            function updateSelectAllState() {
                const allCheckboxes = container.querySelectorAll('.item-select-checkbox');
                const checkedCheckboxes = container.querySelectorAll('.item-select-checkbox:checked');
                const selectAllCheckbox = document.getElementById('selectAllItems');
                
                if (allCheckboxes.length === 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                } else if (checkedCheckboxes.length === allCheckboxes.length) {
                    selectAllCheckbox.checked = true;
                    selectAllCheckbox.indeterminate = false;
                } else if (checkedCheckboxes.length > 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = true;
                } else {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                }
            }
            
            // Update all item numbers when items are added/removed
            function updateAllItemNumbers() {
                updateItemOrders();
            }
            
            // Show notification for duplicate items
            function showDuplicateNotification(itemName, suggestedLabel) {
                const notification = document.createElement('div');
                notification.className = 'alert alert-warning alert-dismissible fade show position-fixed';
                notification.style.cssText = 'top: 80px; right: 20px; z-index: 9999; max-width: 400px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);';
                notification.innerHTML = `
                    <strong><i class="fas fa-exclamation-triangle me-2"></i>بند مكرر!</strong>
                    <p class="mb-1">تم إضافة "${itemName}" مرة أخرى.</p>
                    <small class="d-block">تم اقتراح التسمية: <strong>"${suggestedLabel}"</strong></small>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(notification);

                // Auto-dismiss after 5 seconds
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => notification.remove(), 150);
                }, 5000);
            }

            // Update duplicate badges after adding/removing items
            function updateDuplicateBadges(workItemId) {
                const allRows = container.querySelectorAll('tr[data-item-id]');
                const suggestions = ['الأول', 'الثاني', 'الثالث', 'الرابع', 'الخامس',
                    'السادس', 'السابع', 'الثامن', 'التاسع', 'العاشر'];

                // Find all rows with this work_item_id
                const matchingRows = Array.from(allRows).filter(row =>
                    row.dataset.workItemId == workItemId
                );

                // Update each row
                matchingRows.forEach((row, index) => {
                    const nameDiv = row.querySelector('td:nth-child(2) .fw-semibold');
                    const labelInput = row.querySelector('.item-label-input');
                    const existingBadge = nameDiv.querySelector('.badge');

                    if (matchingRows.length > 1) {
                        // Multiple items - show badges
                        row.classList.add('duplicate-item-row');
                        const suggestedLabel = index < suggestions.length ? suggestions[index] : `#${index + 1}`;

                        if (existingBadge) {
                            existingBadge.textContent = suggestedLabel;
                        } else {
                            const badge = document.createElement('span');
                            badge.className = 'badge bg-warning text-dark ms-2';
                            badge.title = 'بند مكرر';
                            badge.innerHTML = `<i class="fas fa-clone"></i> ${suggestedLabel}`;
                            nameDiv.appendChild(badge);
                        }

                        // Update suggested label in input if empty
                        if (!labelInput.value) {
                            labelInput.value = suggestedLabel;
                        }
                    } else {
                        // Single item - remove duplicate styling
                        row.classList.remove('duplicate-item-row');
                        if (existingBadge) {
                            existingBadge.remove();
                        }
                    }
                });
            }

            function setupRowEventListeners(row, itemId, rowId = null) {
                const actualRowId = rowId || itemId;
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

                    console.log('Updating duration:', { totalQty, estimatedQty, itemId });

                    if (totalQty > 0 && estimatedQty > 0) {
                        duration = Math.ceil(totalQty / estimatedQty);
                    } else {
                        const originalItem = workItems.find(i => i.id == itemId);
                        duration = originalItem?.duration || 1;
                    }

                    console.log('Calculated duration:', duration);

                    durationInput.value = duration;
                    row.dataset.calculatedDuration = duration;

                    // Update calculated duration display
                    const calculatedDisplay = row.querySelector('.calculated-duration');
                    if (calculatedDisplay) {
                        calculatedDisplay.textContent = `محسوبة: ${duration} أيام`;
                    }

                    // Trigger date recalculation
                    calculateAllDatesAndDurations();
                }

                function handleDateChange() {
                    calculateAllDatesAndDurations();
                }

                function handleDurationChange() {
                    const manualDuration = parseInt(durationInput.value) || 0;
                    row.dataset.calculatedDuration = manualDuration;
                    calculateAllDatesAndDurations();
                }

                totalQtyInput.addEventListener('input', updateDuration);
                estimatedQtyInput.addEventListener('input', updateDuration);
                totalQtyInput.addEventListener('change', updateDuration);
                estimatedQtyInput.addEventListener('change', updateDuration);
                durationInput.addEventListener('input', handleDurationChange);
                predecessorSelect.addEventListener('change', calculateAllDatesAndDurations);
                dependencyTypeSelect.addEventListener('change', calculateAllDatesAndDurations);
                lagInput.addEventListener('input', calculateAllDatesAndDurations);
                startDateInput.addEventListener('change', handleDateChange);
                endDateInput.addEventListener('change', calculateAllDatesAndDurations);

                // Duplicate item functionality

                row.querySelector('.duplicate-item').addEventListener('click', function() {
                    duplicateItem(itemId, actualRowId);
                });

                // Remove item functionality
                row.querySelector('.remove-item').addEventListener('click', function() {
                    const workItemId = row.dataset.workItemId;
                    row.remove();
                    updatePredecessorsDropdowns();
                    calculateAllDatesAndDurations();

                    // Update duplicate badges for remaining items of same type
                    updateDuplicateBadges(workItemId);
                });

                // Initial duration calculation
                updateDuration();
                console.log('Initial duration set for item:', itemId);
            }

            // Duplicate item function
            function duplicateItem(itemId, rowId) {
                const originalRow = document.querySelector(`tr[data-item-id="${rowId}"]`);
                if (!originalRow) return;

                const originalItem = workItems.find(i => i.id == itemId);
                if (!originalItem) return;

                // Create new item ID (temporary for form)
                itemCounter++;
                const newItemId = 'dup_' + itemCounter + '_' + Date.now() + '_' + itemId;

                const name = originalItem.name;
                const unit = originalItem.unit;
                const category = originalItem.category || '';
                const expectedDaily = originalItem.expected_quantity_per_day || 0;
                const baseDuration = originalItem.duration || 0;

                // Get values from original row
                const originalTotalQty = originalRow.querySelector('.total-quantity').value;
                const originalEstimatedQty = originalRow.querySelector('.estimated-daily-qty').value;
                const originalDuration = originalRow.querySelector('.duration-input').value;
                const originalNotes = originalRow.querySelector('.notes-textarea').value;
                const originalLag = originalRow.querySelector('.lag-input').value;
                const originalPredecessor = originalRow.querySelector('.predecessor-select').value;
                const originalDependencyType = originalRow.querySelector('.dependency-type-select').value;

                // Auto-suggest label for duplicates
                const suggestedLabel = getSuggestedLabel(itemId, name);
                const isDuplicate = getDuplicateCount(itemId) >= 0; // Always true for copies

                const row = document.createElement('tr');
                row.dataset.itemId = newItemId;
                row.dataset.workItemId = itemId; // Store work_item_id for duplicate detection

                // Add visual indicator for duplicates
                if (isDuplicate) {
                    row.classList.add('duplicate-item-row');
                }

                // Prepare duplicate badge
                const duplicateBadge = isDuplicate ?
                    `<span class="badge bg-warning text-dark ms-2" title="بند مكرر"><i class="fas fa-clone"></i> ${suggestedLabel}</span>` : '';

                row.innerHTML = `
                    <td class="drag-handle text-center" style="cursor: move;">
                        <input type="checkbox" class="item-select-checkbox form-check-input me-2" data-row-id="${newItemId}">
                        <i class="fas fa-grip-vertical text-muted"></i>
                        <input type="hidden" class="item-order" name="items[${newItemId}][item_order]" value="0">
                    </td>
                    <td class="text-center">
                        <span class="badge bg-primary item-number">1</span>
                    </td>
                    <td style="width: 200px;">
                        <input type="hidden" name="items[${newItemId}][work_item_id]" value="${itemId}">
                        <div class="fw-semibold">
                            ${name}
                            ${duplicateBadge}
                        </div>
                        ${category ? `<small class="text-muted d-block"><i class="fas fa-folder me-1"></i>${category}</small>` : ''}
                        ${unit ? `<small class="text-muted d-block"><i class="fas fa-ruler me-1"></i>${unit}</small>` : ''}
                    </td>
                    <td style="width: 500px;">
                        <textarea name="items[${newItemId}][notes]"
                                  class="form-control form-control-sm notes-textarea"
                                  rows="4"
                                  placeholder="أضف ملاحظات...">${originalNotes}</textarea>
                    </td>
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
                            <option value="end_to_start" ${originalDependencyType === 'end_to_start' ? 'selected' : ''}>
                                بعد الانتهاء
                            </option>
                            <option value="start_to_start" ${originalDependencyType === 'start_to_start' ? 'selected' : ''}>
                                بعد البداية
                            </option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1"
                               name="items[${newItemId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${originalLag || '0'}"
                               placeholder="رقم موجب أو سالب">
                        <small class="text-muted">رقم موجب أو سالب</small>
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

                // Insert the new row right after the original row
                originalRow.insertAdjacentElement('afterend', row);
                
                // Update predecessors dropdown for all items
                updatePredecessorsDropdowns();
                
                // Set up event listeners for the new row
                setupRowEventListeners(row, itemId, newItemId);
                
                // Add checkbox event listener
                const checkbox = row.querySelector('.item-select-checkbox');
                checkbox.addEventListener('change', function() {
                    updateRowSelection(this);
                    updateSelectAllState();
                    
                    // Sync with Sortable selection
                    if (this.checked) {
                        sortable.select(row);
                    } else {
                        sortable.deselect(row);
                    }
                });
                
                // Update all item numbers after adding new item
                updateAllItemNumbers();
                
                // Set predecessor value if original had one
                setTimeout(() => {
                    if (originalPredecessor) {
                        const predecessorSelect = row.querySelector('.predecessor-select');
                        const option = predecessorSelect.querySelector(`option[value="${originalPredecessor}"]`);
                        if (option) {
                            predecessorSelect.value = originalPredecessor;
                        }
                    }
                }, 100);
                
                // Update duplicate badges for all items of this type
                updateDuplicateBadges(itemId);
                
                // Calculate dates and durations
                calculateAllDatesAndDurations();
                
                // Show notification for duplicate items
                showDuplicateNotification(name, suggestedLabel);
                
                return row;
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

                    allRows.forEach((otherRow, index) => {
                        const otherItemId = otherRow.dataset.itemId;
                        if (otherItemId !== currentItemId) {
                            const itemNameElement = otherRow.querySelector('td:nth-child(3) .fw-semibold');
                            const itemName = itemNameElement ? itemNameElement.textContent.trim() : `Item ${otherItemId}`;
                            const itemNumber = index + 1;
                            const option = document.createElement('option');
                            option.value = otherItemId;
                            option.textContent = `${itemNumber}. ${itemName}`;
                            predecessorSelect.appendChild(option);
                        }
                    });

                    // Restore the selected value
                    if (currentValue) {
                        predecessorSelect.value = currentValue;
                    }
                });
            }

            function calculateAllDatesAndDurations() {
                console.log('🔄 calculateAllDatesAndDurations called');
                const projectStartDate = new Date(startDateInput.value);
                console.log('📅 Project start date:', startDateInput.value, projectStartDate);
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
                console.log('📊 Calculating project end date...');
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
                    const formattedDate = maxEndDate.toISOString().split('T')[0];
                    console.log('✅ Project end date set to:', formattedDate);
                    endDateInput.value = formattedDate;
                } else {
                    console.log('⚠️ No max end date found');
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
                                console.log('🔍 Template data received:', templateData);
                                console.log('🔍 Categories:', templateData.categories);
                                templateData.categories.forEach(cat => {
                                    console.log(`Category: ${cat.category_name}`);
                                    cat.items.forEach(item => {
                                        console.log(`  Item: ${item.name}, predecessor: ${item.predecessor}`);
                                    });
                                });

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
                                        // Create item row with template data
                                        const row = addItemToContainer(item.work_item_id, '', null, `template-${templateId}`);
                                        if (row) {
                                            // Fill in template values
                                            row.querySelector('.total-quantity').value = item.default_quantity || 0;
                                            row.querySelector('.estimated-daily-qty').value = item.estimated_daily_qty || 0;
                                            row.querySelector('.duration-input').value = item.duration || 0;
                                            row.querySelector('.lag-input').value = item.lag || 0;
                                            row.querySelector('.notes-textarea').value = item.notes || '';
                                            row.querySelector('.dependency-type-select').value = item.dependency_type || 'end_to_start';
                                        }
                                    });
                                });

                                // Update predecessors after all items are loaded
                                setTimeout(() => {
                                    updatePredecessorsDropdowns();

                                    // Create mapping of work_item_id to row_id for this template
                                    const workItemToRowMap = new Map();

                                    // Build mapping from template rows
                                    document.querySelectorAll(`tr[data-template-source="template-${templateId}"]`).forEach(row => {
                                        const workItemInput = row.querySelector('input[name*="[work_item_id]"]');
                                        if (workItemInput) {
                                            workItemToRowMap.set(parseInt(workItemInput.value), row.dataset.itemId);
                                        }
                                    });

                                    console.log('Template mapping:', Array.from(workItemToRowMap.entries()));

                                    // Set predecessors using the mapping
                                    categories.forEach(category => {
                                        category.items.forEach(item => {
                                            if (item.predecessor) {
                                                console.log(`Setting predecessor for ${item.work_item_id}: ${item.predecessor}`);

                                                // Find current item row
                                                const currentRowId = workItemToRowMap.get(parseInt(item.work_item_id));
                                                const predecessorRowId = workItemToRowMap.get(parseInt(item.predecessor));

                                                console.log(`Current row: ${currentRowId}, Predecessor row: ${predecessorRowId}`);

                                                if (currentRowId && predecessorRowId) {
                                                    const currentRow = document.querySelector(`tr[data-item-id="${currentRowId}"]`);
                                                    if (currentRow) {
                                                        const predecessorSelect = currentRow.querySelector('.predecessor-select');
                                                        if (predecessorSelect) {
                                                            predecessorSelect.value = predecessorRowId;
                                                            console.log(`✅ Set predecessor: ${predecessorRowId}`);
                                                        }
                                                    }
                                                }
                                            }
                                        });
                                    });

                                    calculateAllDatesAndDurations();
                                }, 800);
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

            console.log('📌 Adding event listeners to project fields...');
            [startDateInput,
                document.querySelector('input[name="working_days"]'),
                document.querySelector('input[name="daily_work_hours"]')
            ].forEach(input => {
                if (input) {
                    console.log('✅ Adding event listener to:', input.name || input.id);
                    input.addEventListener('change', calculateAllDatesAndDurations);
                }
            });
            console.log('✅ Event listeners added successfully');

            // Load existing project items for edit mode
            if (project && projectItems && projectItems.length > 0) {
                console.log('Loading existing project items:', projectItems.length);
                console.log('🔍 DEBUG: Full projectItems data:', projectItems);
                console.log('🔍 DEBUG: Items with predecessors from PHP:', projectItems.filter(p => p.predecessor));

                projectItems.forEach(projectItem => {
                    const workItem = projectItem.work_item;
                    if (!workItem) return;

                    // Add work item to workItems array if not exists
                    if (!workItems.find(i => i.id == workItem.id)) {
                        workItems.push({
                            id: workItem.id,
                            name: workItem.name,
                            unit: workItem.unit,
                            category_id: workItem.category_id,
                            category: workItem.category ? workItem.category.name : '',
                            description: workItem.description
                        });
                    }

                    // Add item to container with existing data
                    const row = addItemToContainer(
                        workItem.id,
                        projectItem.total_quantity || 0,
                        null,
                        null,
                        `project_${projectItem.id}`  // Use project_item.id as unique ID
                    );

                    if (row) {
                        // Fill in the existing values
                        row.querySelector('.total-quantity').value = projectItem.total_quantity || 0;
                        row.querySelector('.estimated-daily-qty').value = projectItem.estimated_daily_qty || 0;
                        row.querySelector('.duration-input').value = projectItem.duration || 0;
                        row.querySelector('.notes-textarea').value = projectItem.notes || '';
                        row.querySelector('.lag-input').value = projectItem.lag || 0;

                        // Set dependency type
                        const dependencySelect = row.querySelector('.dependency-type-select');
                        if (dependencySelect) {
                            dependencySelect.value = projectItem.dependency_type || 'end_to_start';
                        }

                        // Set dates if available
                        if (projectItem.start_date) {
                            const startInput = row.querySelector('.item-start-date-input');
                            if (startInput) {
                                startInput.value = projectItem.start_date;
                            }
                        }

                        if (projectItem.end_date) {
                            const endInput = row.querySelector('.item-end-date-input');
                            if (endInput) {
                                endInput.value = projectItem.end_date;
                            }
                        }
                        
                        // Set predecessor directly when loading (not after timeout!)
                        if (projectItem.predecessor) {
                            console.log(`🎯 Setting predecessor for item ${projectItem.id}: ${projectItem.predecessor}`);
                            const predecessorSelect = row.querySelector('.predecessor-select');
                            if (predecessorSelect) {
                                // The predecessor value should match the row ID format
                                const predecessorRowId = `project_${projectItem.predecessor}`;
                                console.log(`Looking for predecessor option: ${predecessorRowId}`);
                                
                                // We need to set this after dropdowns are populated
                                // Store it temporarily in dataset
                                row.dataset.pendingPredecessor = predecessorRowId;
                            }
                        }
                    }
                });

                // After loading all items, set predecessors from stored pending values
                setTimeout(() => {
                    console.log('⏰ Timeout fired - starting predecessor restoration...');
                    updatePredecessorsDropdowns();
                    console.log('🔄 Setting predecessors for edit mode...');
                    
                    // Check if dropdowns are ready
                    const allDropdowns = document.querySelectorAll('.predecessor-select');
                    console.log(`📝 Total predecessor dropdowns found: ${allDropdowns.length}`);

                    // Set predecessor values from pendingPredecessor dataset
                    let successCount = 0;
                    let failCount = 0;
                    
                    const allRows = document.querySelectorAll('tr[data-item-id]');
                    allRows.forEach(row => {
                        const pendingPredecessor = row.dataset.pendingPredecessor;
                        if (pendingPredecessor) {
                            const currentRowId = row.dataset.itemId;
                            console.log(`🔍 Processing row ${currentRowId}, pending predecessor: ${pendingPredecessor}`);

                            const predecessorSelect = row.querySelector('.predecessor-select');
                            if (predecessorSelect) {
                                let option = predecessorSelect.querySelector(`option[value="${pendingPredecessor}"]`);

                                if (option) {
                                    console.log(`🎯 Found option! Setting value to: ${pendingPredecessor}`);
                                    predecessorSelect.value = pendingPredecessor;
                                    
                                    // Trigger change event to ensure any listeners are notified
                                    predecessorSelect.dispatchEvent(new Event('change', { bubbles: true }));
                                    
                                    // Verify the value was set
                                    const actualValue = predecessorSelect.value;
                                    console.log(`✅ Value after setting: ${actualValue} (expected: ${pendingPredecessor})`);
                                    
                                    if (actualValue === pendingPredecessor) {
                                        console.log(`✅ Successfully set predecessor for row ${currentRowId}: ${pendingPredecessor}`);
                                        successCount++;
                                        // Clear the pending value
                                        delete row.dataset.pendingPredecessor;
                                    } else {
                                        console.error(`❌ Value didn't stick! Expected ${pendingPredecessor} but got ${actualValue}`);
                                        failCount++;
                                    }
                                } else {
                                    console.error(`❌ Could not find option with value "${pendingPredecessor}" for row ${currentRowId}`);
                                    console.log('Available options:', Array.from(predecessorSelect.options).map(opt => ({
                                        value: opt.value,
                                        text: opt.text
                                    })));
                                    failCount++;
                                }
                            } else {
                                console.error(`❌ No predecessor select found for row ${currentRowId}`);
                                failCount++;
                            }
                        }
                    });

                    console.log(`📊 Predecessor restoration summary: ${successCount} successful, ${failCount} failed`);
                    
                    // Double-check all selects after a moment
                    setTimeout(() => {
                        console.log('🔍 Double-checking predecessor values...');
                        const rowsWithPending = document.querySelectorAll('tr[data-pending-predecessor]');
                        if (rowsWithPending.length > 0) {
                            console.warn(`⚠️ ${rowsWithPending.length} rows still have pending predecessors!`);
                            rowsWithPending.forEach(row => {
                                console.log(`  - Row ${row.dataset.itemId}: ${row.dataset.pendingPredecessor}`);
                            });
                        } else {
                            console.log('✅ All predecessors have been set successfully');
                        }
                    }, 500);
                    
                    calculateAllDatesAndDurations();
                }, 1500);
            }


        });
    </script>



    <script>
        // AGGRESSIVE Enter key prevention - MUST NOT submit form on Enter
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('projectForm');
            
            console.log('🔒 Enter key prevention script loaded, form:', form);
            
            if (!form) {
                console.error('❌ Form with id="projectForm" not found!');
                return;
            }
            
            // Helper function to move to next field
            function moveToNextField(currentElement) {
                const focusableElements = Array.from(form.querySelectorAll(
                    'input:not([type="hidden"]):not([disabled]):not([readonly]), ' +
                    'select:not([disabled]), ' +
                    'textarea:not([disabled]), ' +
                    'button:not([disabled])'
                ));
                
                const currentIndex = focusableElements.indexOf(currentElement);
                console.log('📍 Current field index:', currentIndex, 'Total fields:', focusableElements.length);
                
                const nextElement = focusableElements[currentIndex + 1];
                
                if (nextElement) {
                    console.log('➡️ Moving to next field:', nextElement.name || nextElement.id || nextElement.tagName);
                    
                    // Use setTimeout to ensure the focus happens after event is fully processed
                    setTimeout(() => {
                        nextElement.focus();
                        
                        // Select text in input fields (but not checkboxes/radios)
                        if (nextElement.tagName === 'INPUT' && 
                            nextElement.type !== 'checkbox' && 
                            nextElement.type !== 'radio' &&
                            nextElement.type !== 'button' &&
                            nextElement.type !== 'submit') {
                            try {
                                nextElement.select();
                            } catch(e) {
                                console.log('Cannot select text in:', nextElement.type);
                            }
                        }
                    }, 10);
                } else {
                    console.log('ℹ️ Already at last field');
                }
            }
            
            // Method 1: Block submission if not from a button
            form.addEventListener('submit', function(e) {
                const activeElement = document.activeElement;
                
                // Allow submission only if a button was clicked
                if (activeElement && 
                    activeElement.tagName !== 'BUTTON' &&
                    activeElement.type !== 'submit') {
                    console.log('⚠️ Blocking accidental Enter submission from:', activeElement);
                    e.preventDefault();
                    return false;
                }
                
                console.log('✅ Form submission allowed from button');
                return true;
            });
            
            // Method 2: Capture Enter at form level (HIGHEST PRIORITY)
            form.addEventListener('keydown', function(e) {
                // Check if Enter key was pressed
                if (e.key === 'Enter' || e.keyCode === 13) {
                    const target = e.target;
                    
                    console.log('🔑 Enter pressed on:', target.tagName, target.type, target.name || target.id);
                    
                    // Allow Enter ONLY in textareas
                    if (target.tagName === 'TEXTAREA') {
                        console.log('✅ Enter allowed in textarea');
                        return true;
                    }
                    
                    // Allow Enter on buttons
                    if (target.tagName === 'BUTTON' || target.type === 'submit') {
                        console.log('✅ Enter allowed on button');
                        return true;
                    }
                    
                    // BLOCK Enter for all other elements
                    console.log('🚫 Enter blocked - moving to next field');
                    
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    
                    // Move to next field
                    moveToNextField(target);
                    
                    return false;
                }
            }, true); // Use capture phase to catch event early
            
            // Method 3: Also prevent on keypress as backup
            form.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    const target = e.target;
                    
                    // Allow in textarea and buttons only
                    if (target.tagName === 'TEXTAREA' || 
                        target.tagName === 'BUTTON' || 
                        target.type === 'submit') {
                        return true;
                    }
                    
                    // Block everything else
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    return false;
                }
            }, true);
            
            console.log('✅ Enter key prevention fully activated - Press Enter in any field to test!');
        });
            
            // Handle required attributes based on save type
            const saveDraftBtn = document.querySelector('button[name="save_as_draft"]');
            const saveNormalBtn = document.querySelector('button[name="save_type"]');
            
            // Fields that should be required for normal save but not for draft
            const conditionalRequiredFields = [
                '#client-id-select',
                '#start_date',
                '#end_date',
                '#working_zone',
                '#project_type_id',
                '#working_days',
                '#daily_work_hours'
            ];
            
            // Function to set required attributes
            function setRequiredFields(isRequired) {
                conditionalRequiredFields.forEach(selector => {
                    const field = document.querySelector(selector);
                    if (field) {
                        if (isRequired) {
                            field.setAttribute('required', 'required');
                        } else {
                            field.removeAttribute('required');
                        }
                    }
                });
            }
            
            // When save draft button is clicked, remove required
            if (saveDraftBtn) {
                saveDraftBtn.addEventListener('click', function(e) {
                    console.log('Save as draft clicked - removing required attributes');
                    setRequiredFields(false);
                });
            }
            
            // When normal save button is clicked, add required
            if (saveNormalBtn) {
                saveNormalBtn.addEventListener('click', function(e) {
                    console.log('Normal save clicked - adding required attributes');
                    setRequiredFields(true);
                });
            }
            
            // Set initial state - project name is always required
            document.querySelector('#project-name-input').setAttribute('required', 'required');
            
            if (form) {
                console.log('Form found and event listener attached');

                form.addEventListener('submit', function(e) {
                    console.log('Form submission triggered');
                    
form.addEventListener('submit', e => {
    // Detect clicked button
    const clickedButton = e.submitter;
    const isDraftSave = clickedButton && clickedButton.getAttribute('name') === 'save_as_draft';
    console.log('Form submit detected:', isDraftSave ? 'Draft Save' : 'Final Save');

    // Optional debug before submit (only in dev mode)
    if (window.APP_DEBUG) {
        const allRows = document.querySelectorAll('tr[data-item-id]');
        console.log('=== PREDECESSOR DEBUG ===');
        allRows.forEach(row => {
            const itemId = row.dataset.itemId;
            const predecessorSelect = row.querySelector('.predecessor-select');
            if (predecessorSelect) {
                if (!predecessorSelect.hasAttribute('name')) {
                    const fixedName = `items[${itemId}][predecessor]`;
                    predecessorSelect.setAttribute('name', fixedName);
                    console.warn(`Fixed missing name for ${itemId}: ${fixedName}`);
                }
                console.log(`Row ${itemId}:`, {
                    name: predecessorSelect.getAttribute('name'),
                    value: predecessorSelect.value
                });
            }
        });
        console.log('=== END PREDECESSOR DEBUG ===');
    }
});


                    console.log('Is draft save:', isDraftSave);

                    // Basic validation - only for non-draft saves
                    if (!isDraftSave) {
                        const projectName = document.querySelector('input[name="name"]');
                        const clientId = document.querySelector('select[name="client_id"]');

                        if (!projectName || !projectName.value.trim()) {
                            e.preventDefault();
                            alert('يرجى إدخال اسم المشروع');
                            if (projectName) projectName.focus();
                            return false;
                        }

                        if (!clientId || !clientId.value) {
                            e.preventDefault();
                            alert('يرجى اختيار العميل');
                            if (clientId) clientId.focus();
                            return false;
                        }
                    } else {
                        // For draft save, only validate project name
                        const projectName = document.querySelector('input[name="name"]');
                        if (!projectName || !projectName.value.trim()) {
                            e.preventDefault();
                            alert('يرجى إدخال اسم المشروع');
                            if (projectName) projectName.focus();
                            return false;
                        }
                    }

                    console.log('Validation passed, showing loading state');

                    // Show loading state only for clicked button
                    const clickedButton = e.submitter;
                    if (clickedButton) {
                        clickedButton.disabled = true;
                        const originalText = clickedButton.innerHTML;
                        clickedButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الحفظ...';

                        // Restore button after 15 seconds as fallback
                        setTimeout(() => {
                            clickedButton.disabled = false;
                            clickedButton.innerHTML = originalText;
                        }, 15000);
                    }

                    return true;
                });

                // Add click handlers for individual buttons
                const saveBtn = document.getElementById('saveBtn');
                const saveDraftBtn = document.getElementById('saveDraftBtn');

                if (saveBtn) {
                    saveBtn.addEventListener('click', function(e) {
                        console.log('Save button clicked');
                        this.setAttribute('name', 'save_type');
                        this.setAttribute('value', 'normal');
                    });
                }

                if (saveDraftBtn) {
                    saveDraftBtn.addEventListener('click', function(e) {
                        console.log('Save draft button clicked');
                        this.setAttribute('name', 'save_as_draft');
                        this.setAttribute('value', '1');
                    });
                }
            } else {
                console.error('Form with ID "projectForm" not found!');
                console.log('Available forms:', document.querySelectorAll('form'));

                // Try to find any form and attach to it
                const anyForm = document.querySelector('form');
                if (anyForm) {
                    console.log('Found alternative form:', anyForm);
                    anyForm.id = 'projectForm'; // Set the ID
                    // Re-run the form setup
                    setTimeout(() => {
                        const form = document.getElementById('projectForm');
                        if (form) {
                            console.log('Form setup completed with alternative form');
                        }
                    }, 100);
                }
            }
        });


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
            font-weight: 600;
            min-width: 120px;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 0.5rem 1rem rgba(37, 99, 235, 0.3);
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-gradient:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-outline-warning:hover {
            transform: translateY(-2px);
        }

        .btn-outline-info:hover {
            transform: translateY(-2px);
        }

        .btn-outline-secondary:hover {
            transform: translateY(-2px);
        }

        /* Form validation styles */
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Button loading state */
        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
            min-height: 90px;
            max-height: 200px;
            width: 100% !important;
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

        /* Duplicate Items Styling */
        .duplicate-item-row {
            background-color: #fff3cd !important;
            border-left: 3px solid #ffc107 !important;
        }

        .duplicate-item-row:hover {
            background-color: #ffe69c !important;
        }

        .duplicate-item-row .badge {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        .auto-label-btn {
            border-color: #ffc107 !important;
            color: #ffc107 !important;
        }

        .auto-label-btn:hover {
            background-color: #ffc107 !important;
            color: white !important;
        }
        
        /* Items Search Styles */
        .items-search-input {
            padding-right: 45px !important;
            padding-left: 15px !important;
            border: 2px solid #e5e7eb !important;
            border-radius: 0.5rem !important;
            font-size: 0.95rem !important;
            transition: all 0.3s ease !important;
        }
        
        .items-search-input:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
            outline: none !important;
        }
        
        .items-search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            pointer-events: none;
        }
        
        .items-search-counter {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .items-search-counter .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
        }
    </style>
