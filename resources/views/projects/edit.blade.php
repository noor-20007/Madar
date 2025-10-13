@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('projects.index') }}" class="text-muted text-decoration-none">
            {{ __('general.projects') }}
        </a>
    </li>
@endsection

@section('title', __('general.edit_project'))

@section('content')
    <div class="card modern-card">
        <div class="card-header gradient-header text-white">
            <h5 class="mb-0"><i class="fas fa-edit me-2"></i>{{ __('general.edit_project') }}: {{ $project->name }}</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('projects.update', $project) }}" method="POST" id="projectForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="prevent_enter_submission" value="1">

                {{-- Basic Project Info --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-folder-open me-1"></i>{{ __('general.project_name') }}</label>
                        <input type="text" name="name" class="form-control rounded-pill shadow-sm"
                            value="{{ old('name', $project->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-user-tie me-1"></i>{{ __('general.client') }}</label>
                        <select name="client_id" class="form-select rounded-pill shadow-sm" required>
                            <option value="">{{ __('general.select_client') }}</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id) == $client->id)>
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
                            <option value="pending" {{ old('status', $project->status) == 'pending' ? 'selected' : '' }}>
                                {{ __('general.status_pending') }}
                            </option>
                            <option value="active" {{ old('status', $project->status) == 'active' ? 'selected' : '' }}>
                                {{ __('general.status_active') }}
                            </option>
                            <option value="completed"
                                {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>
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
                                    {{ old('project_type_id', $project->project_type_id) == $type->id ? 'selected' : '' }}>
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
                            value="{{ old('start_date', $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-calendar-check me-1"></i>{{ __('general.end_date') }}</label>
                        <input type="date" name="end_date" id="end_date" class="form-control rounded-pill shadow-sm"
                            value="{{ old('end_date', $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '') }}"
                            readonly>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-align-left me-1"></i>{{ __('general.description') }}</label>
                    <textarea name="description" class="form-control shadow-sm rounded-3" rows="3">{{ old('description', $project->description) }}</textarea>
                </div>

                {{-- Work Settings --}}
                <div class="divider my-4"></div>
                <div class="row mb-4">
                    {{-- عدد أيام العمل في الأسبوع --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-primary">
                            {{ __('general.working_days_per_week') }}
                        </label>
                        <input type="number" name="working_days" id="working_days"
                            class="form-control rounded-pill shadow-sm" min="1" max="7"
                            value="{{ old('working_days', $project->working_days) }}">
                        <small class="text-muted">{{ __('general.working_days_hint') }}</small>
                    </div>

                    {{-- عدد ساعات العمل اليومية --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-primary">
                            {{ __('general.daily_work_hours') }}
                        </label>
                        <input type="number" name="daily_work_hours" id="daily_work_hours"
                            class="form-control rounded-pill shadow-sm" min="1" max="24"
                            value="{{ old('daily_work_hours', $project->daily_work_hours) }}">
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
                                    // إصلاح مشكلة أيام الإجازة - استخدام القيمة المخزنة أو القديمة
                                    $weeklyHolidays = old('weekly_holidays', $project->weekly_holidays ?? '');
                                    $holidaysArray = is_array($weeklyHolidays)
                                        ? $weeklyHolidays
                                        : ($weeklyHolidays
                                            ? explode(',', $weeklyHolidays)
                                            : []);
                                    $holidaysArray = array_map('strval', $holidaysArray); // تحويل جميع القيم لـ string للمقارنة
                                @endphp

                                {{-- الأيام --}}
                                @foreach ([
            'sunday' => '0',
            'monday' => '1',
            'tuesday' => '2',
            'wednesday' => '3',
            'thursday' => '4',
            'friday' => '5',
            'saturday' => '6',
        ] as $dayName => $dayValue)
                                    <div class="col-4">
                                        <div class="form-check">
                                            <input class="form-check-input weekly-holiday-checkbox" type="checkbox"
                                                value="{{ $dayValue }}" id="holiday_{{ $dayName }}"
                                                {{ in_array($dayValue, $holidaysArray) ? 'checked' : '' }}>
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
                            value="{{ $weeklyHolidays }}">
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

                {{-- Work Items Selection with Select2 --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary d-flex align-items-center">
                        <i class="fas fa-list-check me-2"></i>
                        {{ __('general.select_items_for_project') }}
                        <span class="badge bg-info ms-2 small">{{ __('general.searchable') }}</span>
                    </label>

                    {{-- Select2 Dropdown --}}
                    <select id="workItemSelect2" class="form-select select2-search-enabled" style="width: 100%;">
                        <option value="">{{ __('general.search_work_items') }}</option>
                    </select>
                    
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ __('general.click_to_search_items') }} • 
                        <span class="text-primary">{{ __('general.live_search') }}</span> • 
                        25 {{ __('general.items_per_page') }}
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
                        <tbody id="selected-items-container" class="sortable-table">
                            {{-- Items will be loaded here by JavaScript --}}
                        </tbody>
                    </table>
                </div>

                {{-- Working Zone and Employees --}}
                <div class="divider my-4"></div>
                <div class="mb-4">
                    <label for="working_zone" class="form-label fw-semibold text-primary"><i
                            class="fas fa-map-marker-alt me-1"></i>{{ __('general.working_zone') }}</label>
                    <input type="text" class="form-control rounded-pill shadow-sm" id="working_zone"
                        name="working_zone" value="{{ old('working_zone', $project->working_zone) }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-users me-1"></i>{{ __('general.employees') }}</label>
                    <div class="border rounded-3 p-3 bg-light shadow-sm" style="max-height: 220px; overflow-y: auto;">
                        @foreach ($employees as $employee)
                            <div class="form-check py-2">
                                <input class="form-check-input" type="checkbox" name="employees[]"
                                    id="employee_{{ $employee->id }}" value="{{ $employee->id }}"
                                    @if (in_array($employee->id, old('employees', $project->employees->pluck('id')->toArray()))) checked @endif>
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

                {{-- الأزرار --}}
                <div class="text-end mt-4">
                    <!-- زر الحفظ العادي -->
                    <button type="submit" name="save_type" value="normal" class="btn btn-gradient me-2 px-4">
                        <i class="fas fa-save me-1"></i> {{ __('general.save_changes') }}
                    </button>

                    <!-- زر حفظ كمسودة -->
                    <button type="submit" name="save_as_draft" value="1"
                        class="btn btn-outline-warning me-2 px-4">
                        <i class="fas fa-file-alt me-1"></i> {{ __('general.update_draft') }}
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
            const projectItems = @json($project->items);
            const container = document.getElementById('selected-items-container');
            const templateCheckboxes = document.querySelectorAll('.template-checkbox');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const weeklyHolidaysInput = document.getElementById('weekly_holidays_input');
            const weeklyHolidayCheckboxes = document.querySelectorAll('.weekly-holiday-checkbox');
            let currentTemplateId = null;
            let itemsLoaded = false;
            let itemCounter = 0; // Counter for unique IDs

            // Initialize Select2 for Work Items with AJAX
            const $select2 = $('#workItemSelect2').select2({
                placeholder: '🔍 {{ __("general.search_work_items") }}',
                allowClear: true,
                width: '100%',
                dir: '{{ app()->getLocale() == "ar" ? "rtl" : "ltr" }}',
                dropdownCssClass: 'select2-searchable-dropdown',
                containerCssClass: 'select2-searchable-container',
                closeOnSelect: true,
                language: {
                    searching: function() {
                        return '<i class="fas fa-spinner fa-spin"></i> {{ __("general.searching") }}...';
                    },
                    inputTooShort: function() {
                        return '{{ __("general.type_to_search") }}';
                    },
                    noResults: function() {
                        return '<i class="fas fa-times-circle"></i> {{ __("general.no_results_found") }}';
                    },
                    loadingMore: function() {
                        return '<i class="fas fa-spinner fa-spin"></i> {{ __("general.loading_more") }}...';
                    }
                },
                ajax: {
                    url: '{{ route("work-items.search") }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term || '',
                            page: params.page || 1
                        };
                    },
                    processResults: function (data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.results,
                            pagination: {
                                more: data.pagination.more
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                minimumResultsForSearch: 0, // Force search box to always show
                templateResult: formatWorkItem,
                templateSelection: formatWorkItemSelection,
                escapeMarkup: function(markup) { return markup; }
            });

            console.log('✅ Select2 initialized for work items with search enabled');

            function formatWorkItem(item) {
                if (item.loading) return item.text;
                if (!item.name) return item.text;
                return $(
                    '<div class="select2-result-item">' +
                        '<div class="fw-bold">' + item.name + ' <span class="badge bg-secondary">' + item.unit + '</span></div>' +
                        '<div class="text-muted small">' + item.category + '</div>' +
                    '</div>'
                );
            }

            function formatWorkItemSelection(item) {
                return item.text || item.name + ' (' + item.unit + ')';
            }

            $('#workItemSelect2').on('select2:select', function (e) {
                var data = e.params.data;
                if (!workItems.find(i => i.id == data.id)) {
                    workItems.push({
                        id: data.id,
                        name: data.name,
                        unit: data.unit,
                        category_id: data.category_id,
                        description: data.description
                    });
                }
                // Add item to table (unique ID will be generated automatically)
                addItemToContainer(data.id, '', null, null, null);
                $(this).val(null).trigger('change');
            });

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
            function addItemToContainer(itemId, quantity = '', fallback = null, source = null, existingData =
                null, uniqueId = null) {
                if (!itemId) return;
                
                // Always generate unique ID to allow duplicates (except for existing project items)
                if (!existingData && !uniqueId) {
                    itemCounter++;
                }
                const rowId = uniqueId || (existingData ? itemId : ('item_' + itemCounter + '_' + Date.now() + '_' + itemId));

                const item = workItems.find(i => i.id == itemId) || fallback;
                if (!item) return;

                const name = item?.name || `Item #${itemId}`;
                const unit = item?.unit || '';
                const expectedDaily = existingData?.estimated_daily_qty || item?.expected_quantity_per_day || 0;
                const baseDuration = existingData?.duration || item?.duration || 0;
                const itemPredecessor = existingData?.predecessor || item?.predecessor_id || '';
                const itemLag = existingData?.lag || item?.lag || 0;
                const itemDependencyType = existingData?.dependency_type || item?.dependency_type || 'end_to_start';
                const itemNotes = existingData?.notes || '';
                const itemTotalQuantity = existingData?.total_quantity || quantity || item?.total_quantity || '0';

                const row = document.createElement('tr');
                row.dataset.itemId = rowId;
                if (source) row.dataset.templateSource = source;

                const rowCount = container.querySelectorAll('tr[data-item-id]').length;

                row.innerHTML = `
                    <td class="drag-handle text-center" style="cursor: move;">
                        <i class="fas fa-grip-vertical text-muted"></i>
                        <input type="hidden" class="item-order" name="items[${rowId}][item_order]" value="${existingData?.item_order || rowCount}">
                    </td>
                    <td>
                        <input type="hidden" name="items[${rowId}][work_item_id]" value="${itemId}">
                        <div class="fw-semibold">${name}</div>
                        <small class="text-muted">${__('general.base_duration')}: ${baseDuration} ${__('general.days')}</small>
                    </td>
                    <td>
                        <textarea name="items[${rowId}][notes]"
                                  class="form-control form-control-sm notes-textarea"
                                  rows="2"
                                  placeholder="${__('general.notes_placeholder')}">${itemNotes}</textarea>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${rowId}][total_quantity]"
                               class="form-control form-control-sm total-quantity"
                               value="${itemTotalQuantity}" >
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${rowId}][estimated_daily_qty]"
                               class="form-control form-control-sm estimated-daily-qty"
                               value="${expectedDaily}">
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
                                ${__('general.after_end')}
                            </option>
                            <option value="start_to_start" ${itemDependencyType === 'start_to_start' ? 'selected' : ''}>
                                ${__('general.after_start')}
                            </option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1"
                               name="items[${rowId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${itemLag}"
                               placeholder="${__('general.positive_or_negative')}">
                        <small class="text-muted">${__('general.positive_or_negative')}</small>
                    </td>

                    <td>
                        <input type="date" name="items[${rowId}][start_date]"
                               class="form-control form-control-sm item-start-date-input"
                               value="${existingData?.start_date ? new Date(existingData.start_date).toISOString().split('T')[0] : ''}">
                        <div class="calculated-start-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <input type="date" name="items[${rowId}][end_date]"
                               class="form-control form-control-sm item-end-date-input"
                               value="${existingData?.end_date ? new Date(existingData.end_date).toISOString().split('T')[0] : ''}">
                        <div class="calculated-end-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success duplicate-item" title="${__('general.duplicate')}">
                                <i class="fas fa-copy"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger remove-item" title="${__('general.remove')}">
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

                // Set initial predecessor if exists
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

                // Set calculated duration
                const totalQty = parseFloat(itemTotalQuantity) || 0;
                const estimatedQty = parseFloat(expectedDaily) || 0;
                let duration = baseDuration;

                if (totalQty > 0 && estimatedQty > 0) {
                    duration = Math.ceil(totalQty / estimatedQty);
                }

                const durationInput = row.querySelector('.duration-input');
                durationInput.value = duration;
                row.dataset.calculatedDuration = duration;

                // Update calculated duration display
                const calculatedDisplay = row.querySelector('.calculated-duration');
                if (calculatedDisplay) {
                    calculatedDisplay.textContent =
                        `${__('general.calculated')}: ${duration} ${__('general.days')}`;
                }

                // trigger calculation for this row
                calculateAllDatesAndDurations();

                return row;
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
                            `${__('general.calculated')}: ${duration} ${__('general.days')}`;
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

                row.querySelector('.duplicate-item').addEventListener('click', function() {
                    duplicateItem(itemId, actualRowId);
                });

                // Remove item functionality
                row.querySelector('.remove-item').addEventListener('click', function() {

                    row.remove();
                    updatePredecessorsDropdowns();
                    calculateAllDatesAndDurations();
                });

                updateDuration();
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

                // Get values from original row
                const originalTotalQty = originalRow.querySelector('.total-quantity').value;
                const originalEstimatedQty = originalRow.querySelector('.estimated-daily-qty').value;
                const originalDuration = originalRow.querySelector('.duration-input').value;
                const originalNotes = originalRow.querySelector('.notes-textarea').value;
                const originalLag = originalRow.querySelector('.lag-input').value;

                const row = document.createElement('tr');
                row.dataset.itemId = newItemId;

                const rowCount = container.querySelectorAll('tr[data-item-id]').length;

                row.innerHTML = `
                    <td class="drag-handle text-center" style="cursor: move;">
                        <i class="fas fa-grip-vertical text-muted"></i>
                        <input type="hidden" class="item-order" name="items[${newItemId}][item_order]" value="${rowCount}">
                    </td>
                    <td>
                        <input type="hidden" name="items[${newItemId}][work_item_id]" value="${itemId}">
                        <div class="fw-semibold">${name}</div>
                        <small class="text-muted">${__('general.base_duration')}: ${originalDuration} ${__('general.days')}</small>
                    </td>
                    <td>
                        <textarea name="items[${newItemId}][notes]"
                                  class="form-control form-control-sm notes-textarea"
                                  rows="2"
                                  placeholder="${__('general.notes_placeholder')}">${originalNotes}</textarea>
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
                            <option value="end_to_start">${__('general.after_end')}</option>
                            <option value="start_to_start">${__('general.after_start')}</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1"
                               name="items[${newItemId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${originalLag}"
                               placeholder="${__('general.positive_or_negative')}">
                        <small class="text-muted">${__('general.positive_or_negative')}</small>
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
                            <button type="button" class="btn btn-outline-success duplicate-item" title="${__('general.duplicate')}">
                                <i class="fas fa-copy"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger remove-item" title="${__('general.remove')}">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </td>
                `;

                container.appendChild(row);
                updatePredecessorsDropdowns();
                setupRowEventListeners(row, itemId, newItemId);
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
                                                        predecessorRow
                                                        ) {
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

            // تحميل العناصر الموجودة مسبقاً من المشروع
            projectItems.forEach(projectItem => {
                const item = workItems.find(i => i.id == projectItem.work_item_id);
                if (!item) return;

                addItemToContainer(projectItem.work_item_id, '', null, null, {
                    total_quantity: projectItem.total_quantity,
                    estimated_daily_qty: projectItem.estimated_daily_qty,
                    duration: projectItem.duration,
                    predecessor: projectItem.predecessor,
                    dependency_type: projectItem.dependency_type,
                    lag: projectItem.lag,
                    notes: projectItem.notes,
                    item_order: projectItem.item_order,
                    start_date: projectItem.start_date,
                    end_date: projectItem.end_date
                });

                // تحديد الـ checkbox المقابل
                const checkbox = document.querySelector(
                    `input[value="${projectItem.work_item_id}"].work-item-checkbox`);
                if (checkbox) {
                    checkbox.checked = true;
                    updateWorkItemStyle(checkbox);
                }
            });

            // Mark items as loaded
            itemsLoaded = true;

            // إعادة حساب التواريخ بعد تحميل العناصر
            setTimeout(() => {
                // Set predecessors after all items are loaded
                projectItems.forEach(projectItem => {
                    if (projectItem.predecessor) {
                        const row = document.querySelector(
                            `tr[data-item-id="${projectItem.work_item_id}"]`);
                        if (row) {
                            const predecessorSelect = row.querySelector('.predecessor-select');
                            if (predecessorSelect) {
                                // Wait for dropdown to be populated
                                setTimeout(() => {
                                    predecessorSelect.value = projectItem.predecessor;
                                }, 100);
                            }
                        }
                    }
                });

                updatePredecessorsDropdowns();
                calculateAllDatesAndDurations();
            }, 500);

            [startDateInput,
                document.querySelector('input[name="working_days"]'),
                document.querySelector('input[name="daily_work_hours"]')
            ].forEach(input => {
                if (input) {
                    input.addEventListener('change', calculateAllDatesAndDurations);
                }
            });

            // Note: Removed keydown prevention to allow form submission

            // Simple form submission - no validation blocks
            document.getElementById('projectForm').addEventListener('submit', function(e) {
                console.log('Form is submitting!');
                console.log('Action:', this.action);
                console.log('Method:', this.method);
                // Allow form to submit normally
            });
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
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 0.5rem 1rem rgba(37, 99, 235, 0.3);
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

        .work-items-container {
            background: #f8fafc !important;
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

        /* FORCE Search Box to be Visible and Prominent */
        .select2-search--dropdown {
            display: block !important; /* Force show */
            padding: 15px 10px !important;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%) !important;
            border-bottom: 3px solid #3b82f6 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05) inset;
        }

        .select2-search--dropdown .select2-search__field {
            display: block !important; /* Force show */
            width: 100% !important;
            border: 3px solid #3b82f6 !important;
            border-radius: 8px !important;
            padding: 12px 45px 12px 15px !important;
            font-size: 1rem !important;
            font-weight: 500 !important;
            background: #fff url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="%233b82f6" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>') no-repeat right 15px center !important;
            background-size: 22px !important;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1) !important;
        }

        .select2-search--dropdown .select2-search__field:focus {
            border-color: #2563eb !important;
            outline: none !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2) !important;
            transform: scale(1.01);
            transition: all 0.2s ease;
        }

        .select2-search--dropdown .select2-search__field::placeholder {
            color: #6b7280 !important;
            font-weight: 500 !important;
        }

        /* Add visual indicator */
        .select2-searchable-dropdown::before {
            content: '🔍 اكتب للبحث...';
            display: block;
            padding: 5px 10px;
            background: #dbeafe;
            color: #1e40af;
            font-size: 0.85rem;
            font-weight: 600;
            border-bottom: 1px solid #3b82f6;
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
