@extends('layouts.app')

@section('title', __('general.create'))

@section('content')
    <div class="card modern-card">
        <div class="card-header gradient-header text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>{{ __('general.create') }}</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('projects.store') }}" method="POST" id="projectForm">
                @csrf

                {{-- Basic Project Info --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-folder-open me-1"></i>{{ __('general.project_name') }}</label>
                        <input type="text" name="name" class="form-control rounded-pill shadow-sm"
                            value="{{ old('name', $project->name ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-user-tie me-1"></i>{{ __('general.client') }}</label>
                        <select name="client_id" class="form-select rounded-pill shadow-sm" required>
                            <option value="">{{ __('general.select_client') }}</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id ?? '') == $client->id)>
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
                            <option value="pending"
                                {{ old('status', $project->status ?? '') == 'pending' ? 'selected' : '' }}>
                                {{ __('general.status_pending') }}
                            </option>
                            <option value="active"
                                {{ old('status', $project->status ?? '') == 'active' ? 'selected' : '' }}>
                                {{ __('general.status_active') }}
                            </option>
                            <option value="completed"
                                {{ old('status', $project->status ?? '') == 'completed' ? 'selected' : '' }}>
                                {{ __('general.status_completed') }}
                            </option>
                        </select>
                    </div>
                    <div class="flex-fill">
                        <label for="project_type_id" class="form-label fw-semibold text-primary">
                            <i class="fas fa-diagram-project me-1"></i>{{ __('general.project__type') }}
                        </label>
                        <select name="project_type_id" id="project_type_id" class="form-select rounded-pill shadow-sm"
                            required>
                            <option value="">{{ __('general.select_project_type') }}</option>
                            @foreach ($projectTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('project_type_id', $project->project_type_id ?? '') == $type->id ? 'selected' : '' }}>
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
                            value="{{ old('start_date', $project->start_date ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-calendar-check me-1"></i>{{ __('general.end_date') }}</label>
                        <input type="date" name="end_date" id="end_date" class="form-control rounded-pill shadow-sm"
                            value="{{ old('end_date', $project->end_date ?? '') }}" readonly>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-align-left me-1"></i>{{ __('general.description') }}</label>
                    <textarea name="description" class="form-control shadow-sm rounded-3" rows="3">{{ old('description', $project->description ?? '') }}</textarea>
                </div>

                {{-- Work Settings --}}
                <div class="divider my-4"></div>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label
                            class="form-label fw-semibold text-primary">{{ __('general.working_days_per_week') }}</label>
                        <input type="number" name="working_days" id="working_days"
                            class="form-control rounded-pill shadow-sm" min="1" max="7" required>
                        <small class="text-muted">{{ __('general.working_days_hint') }}</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-primary">{{ __('general.daily_work_hours') }}</label>
                        <input type="number" name="daily_work_hours" id="daily_work_hours"
                            class="form-control rounded-pill shadow-sm" min="1" max="24" required>
                        <small class="text-muted">{{ __('general.daily_work_hours_hint') }}</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-primary">{{ __('general.holidays') }}</label>
                        <input type="number" name="holidays" id="holidays" class="form-control rounded-pill shadow-sm"
                            min="0">
                        <small class="text-muted">{{ __('general.holidays_hint') }}</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-clock me-1"></i>{{ __('general.shift') }}</label>
                        <input type="number" name="shift" id="shift" class="form-control rounded-pill shadow-sm"
                            min="1" value="{{ old('shift', $project->shift ?? 1) }}" required>
                        <small class="text-muted">{{ __('general.enter_shift_number') }}</small>
                    </div>
                </div>

                {{-- Template Selection --}}
                <div class="divider my-4"></div>
                <div class="mb-4">
                    <label for="template_id" class="form-label fw-semibold text-primary"><i
                            class="fas fa-layer-group me-1"></i>{{ __('general.select_template') }}</label>
                    <select id="template_id" class="form-select rounded-pill shadow-sm">
                        <option value="">-- {{ __('general.select') }} --</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template['id'] }}" data-items='@json($template['items'])'>
                                {{ $template['name'] }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="template_id" id="template_id_input">
                    <small class="text-muted d-block mt-1">{{ __('general.template_selection_hint') }}</small>
                </div>

                {{-- Work Items Selection --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-list-check me-1"></i>{{ __('general.select_items_for_project') }}</label>
                    <div class="border rounded-3 p-3 bg-light shadow-sm work-items-container"
                        style="max-height: 300px; overflow-y: auto;">
                        @foreach ($workItems as $item)
                            <div class="form-check py-2 work-item-option" data-item-id="{{ $item->id }}">
                                <input class="form-check-input work-item-checkbox" type="checkbox"
                                    id="work_item_{{ $item->id }}" value="{{ $item->id }}"
                                    data-unit="{{ $item->unit }}" data-name="{{ $item->name }}"
                                    data-expected-daily="{{ $item->expected_quantity_per_day ?? 0 }}"
                                    data-duration="{{ $item->duration ?? 0 }}">
                                <label class="form-check-label" for="work_item_{{ $item->id }}">
                                    <div class="d-flex justify-content-between">
                                        <span>{{ $item->name }} ({{ $item->unit }})</span>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <small class="text-muted">{{ __('general.select_multiple_items') }}</small>
                </div>

                {{-- Selected Items Container --}}
                <div class="mt-3">
                    <table class="table table-bordered table-striped align-middle shadow-sm" id="selected-items-table">
                        <thead class="table-primary">
                            <tr>
                                <th>{{ __('general.item_name') }}</th>
                                <th>{{ __('general.unit') }}</th>
                                <th>{{ __('general.total_quantity') }}</th>
                                <th>{{ __('general.estimated_daily_qty') }}</th>
                                <th>{{ __('general.estimated_duration') }} </th>
                                <th>{{ __('general.shift') }}</th>
                                <th>{{ __('general.predecessor') }}</th>
                                <th>{{ __('general.lag') }}</th>
                                <th>{{ __('general.start_date') }}</th>
                                <th>{{ __('general.end_date') }}</th>
                                <th>{{ __('general.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="selected-items-container"></tbody>
                    </table>
                </div>

                {{-- Working Zone and Employees --}}
                <div class="divider my-4"></div>
                <div class="mb-4">
                    <label for="working_zone" class="form-label fw-semibold text-primary"><i
                            class="fas fa-map-marker-alt me-1"></i>{{ __('general.working_zone') }}</label>
                    <input type="text" class="form-control rounded-pill shadow-sm" id="working_zone"
                        name="working_zone" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-primary"><i
                            class="fas fa-users me-1"></i>{{ __('general.employees') }}</label>
                    <div class="border rounded-3 p-3 bg-light shadow-sm" style="max-height: 220px; overflow-y: auto;">
                        @foreach ($employees as $employee)
                            <div class="form-check py-2">
                                <input class="form-check-input" type="checkbox" name="employees[]"
                                    id="employee_{{ $employee->id }}" value="{{ $employee->id }}">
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
                    <button type="submit" class="btn btn-gradient me-2 px-4">
                        <i class="fas fa-save me-1"></i> {{ __('general.save') }}
                    </button>
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const workItems = @json($workItems);
            const container = document.getElementById('selected-items-container');
            const templateSelect = document.getElementById('template_id');
            const templateHiddenInput = document.getElementById('template_id_input');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const shiftInput = document.getElementById('shift');
            const workItemCheckboxes = document.querySelectorAll('.work-item-checkbox');
            let currentTemplateId = null;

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
                const itemShift = item?.shift || 1;

                const row = document.createElement('tr');
                row.dataset.itemId = itemId;
                row.dataset.itemPredecessorId = itemPredecessor;
                row.dataset.itemLag = itemLag;
                if (source) row.dataset.templateSource = source;

                row.innerHTML = `
                    <td>
                        <input type="hidden" name="items[${itemId}][work_item_id]" value="${itemId}">
                        <div class="fw-semibold">${name}</div>
                        <small class="text-muted">Base Duration: ${baseDuration} days</small>
                    </td>
                    <td><span class="badge bg-light text-dark">${unit}</span></td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${itemId}][total_quantity]"
                               class="form-control form-control-sm total-quantity"
                               value="${quantity || item?.total_quantity || ''}" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0.01"
                               name="items[${itemId}][estimated_daily_qty]"
                               class="form-control form-control-sm estimated-daily-qty"
                               value="${expectedDaily}">
                    </td>
                    <td class="item-duration text-center fw-bold text-success">${baseDuration}</td>
                    <td>
                        <input type="number" step="1" min="1"
                               name="items[${itemId}][shift]"
                               class="form-control form-control-sm item-shift-input"
                               value="${itemShift}">
                        <small class="text-muted d-block mt-1">{{ __('general.enter_shift_number') }}</small>
                    </td>
                    <td>
                        <select name="items[${itemId}][predecessor]" class="form-select form-select-sm predecessor-select">
                            <option value="">{{ __('general.none') }}</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1" min="0"
                               name="items[${itemId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${itemLag}">
                    </td>
                    <td>
                        <input type="date" name="items[${itemId}][start_date]"
                               class="form-control form-control-sm item-start-date-input" required>
                    </td>
                    <td class="item-end-date text-center fw-bold text-danger">-</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item">
                            <i class="fas fa-times"></i>
                        </button>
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
                        const option = predecessorSelect.querySelector(`option[value="${itemPredecessor}"]`);
                        if (option) {
                            predecessorSelect.value = itemPredecessor;
                        }
                    }, 100);
                }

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
                const predecessorSelect = row.querySelector('.predecessor-select');
                const lagInput = row.querySelector('.lag-input');
                const shiftInput = row.querySelector('.item-shift-input');
                const startDateInput = row.querySelector('.item-start-date-input');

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
                    row.querySelector('.item-duration').textContent = duration;
                    row.dataset.calculatedDuration = duration;
                }

                totalQtyInput.addEventListener('input', () => { updateDuration(); calculateAllDatesAndDurations(); });
                estimatedQtyInput.addEventListener('input', () => { updateDuration(); calculateAllDatesAndDurations(); });
                predecessorSelect.addEventListener('change', calculateAllDatesAndDurations);
                lagInput.addEventListener('input', calculateAllDatesAndDurations);
                shiftInput.addEventListener('input', calculateAllDatesAndDurations);
                startDateInput.addEventListener('change', calculateAllDatesAndDurations);

                updateDuration();

                row.querySelector('.remove-item').addEventListener('click', function() {
                    const checkbox = document.querySelector(`input[value="${itemId}"].work-item-checkbox`);
                    if (checkbox) {
                        checkbox.checked = false;
                        updateWorkItemStyle(checkbox);
                    }
                    row.remove();
                    updatePredecessorsDropdowns();
                    calculateAllDatesAndDurations();
                });
            }

            function updatePredecessorsDropdowns() {
                const allRows = container.querySelectorAll('tr[data-item-id]');
                allRows.forEach(currentRow => {
                    const currentItemId = currentRow.dataset.itemId;
                    const predecessorSelect = currentRow.querySelector('.predecessor-select');
                    const currentValue = predecessorSelect.value;
                    predecessorSelect.innerHTML = '<option value="">{{ __("general.none") }}</option>';
                    allRows.forEach(otherRow => {
                        const otherItemId = otherRow.dataset.itemId;
                        if (otherItemId !== currentItemId) {
                            const itemName = otherRow.querySelector('td:first-child .fw-semibold').textContent;
                            const option = document.createElement('option');
                            option.value = otherItemId;
                            option.textContent = itemName;
                            if (currentValue === otherItemId) {
                                option.selected = true;
                            }
                            predecessorSelect.appendChild(option);
                        }
                    });
                    const originalPredecessorId = currentRow.dataset.itemPredecessorId;
                    if (originalPredecessorId && !currentValue) {
                        const option = predecessorSelect.querySelector(`option[value="${originalPredecessorId}"]`);
                        if (option) {
                            predecessorSelect.value = originalPredecessorId;
                        }
                    }
                });
            }

            function calculateAllDatesAndDurations() {
                const projectStartDate = new Date(startDateInput.value);
                if (!projectStartDate || isNaN(projectStartDate)) {
                    container.querySelectorAll('tr[data-item-id]').forEach(row => {
                        row.querySelector('.item-start-date-input').value = '';
                        row.querySelector('.item-end-date').textContent = '-';
                    });
                    return;
                }

                const workingDaysPerWeek = parseInt(document.querySelector('input[name="working_days"]').value) || 5;
                const holidays = parseInt(document.querySelector('input[name="holidays"]').value) || 0;
                const shift = parseInt(shiftInput.value) || 1;

                const allRows = Array.from(container.querySelectorAll('tr[data-item-id]'));
                const itemsData = new Map();

                allRows.forEach(row => {
                    const itemId = row.dataset.itemId;
                    const predecessorId = row.querySelector('.predecessor-select').value;
                    const lag = parseInt(row.querySelector('.lag-input').value) || 0;
                    const itemShift = parseInt(row.querySelector('.item-shift-input').value) || 1;
                    let duration = parseInt(row.dataset.calculatedDuration) || 0;
                    if (duration === 0) {
                        const originalItem = workItems.find(i => i.id == itemId);
                        duration = originalItem?.duration || 1;
                    }
                    itemsData.set(itemId, {
                        row,
                        duration,
                        predecessorId,
                        lag,
                        shift: itemShift,
                        startDate: null,
                        endDate: null,
                        calculated: false
                    });
                });

                function calculateItemDates(itemId, visited = new Set(), visiting = new Set()) {
                    if (visiting.has(itemId)) return itemsData.get(itemId);
                    if (visited.has(itemId)) return itemsData.get(itemId);
                    const itemData = itemsData.get(itemId);
                    if (!itemData) return null;

                    visiting.add(itemId);

                    let itemStartDate = new Date(projectStartDate);
                    const startInput = itemData.row.querySelector('.item-start-date-input');
                    if (startInput && startInput.value) {
                        itemStartDate = new Date(startInput.value);
                    }
                    if (itemData.predecessorId && itemsData.has(itemData.predecessorId)) {
                        const predecessor = calculateItemDates(itemData.predecessorId, visited, visiting);
                        if (predecessor && predecessor.endDate) {
                            itemStartDate = new Date(predecessor.endDate);
                            itemStartDate.setDate(itemStartDate.getDate() + itemData.lag + 1);
                        }
                    }

                    itemStartDate = adjustToWorkingDay(itemStartDate, workingDaysPerWeek);
                    const itemEndDate = calculateWorkingEndDate(itemStartDate, itemData.duration, workingDaysPerWeek, holidays, itemData.shift);

                    itemData.startDate = itemStartDate;
                    itemData.endDate = itemEndDate;
                    itemData.calculated = true;
                    visiting.delete(itemId);
                    visited.add(itemId);

                    updateDateDisplay(itemData);
                    updateHiddenDateInputs(itemData.row, itemId, itemStartDate, itemEndDate);

                    return itemData;
                }

                itemsData.forEach((_, itemId) => {
                    calculateItemDates(itemId);
                });

                // Calculate project end date based on all items
                calculateProjectEndDate();
            }

            function calculateProjectEndDate() {
                const allRows = container.querySelectorAll('tr[data-item-id]');
                let maxEndDate = null;

                allRows.forEach(row => {
                    const endDateText = row.querySelector('.item-end-date').textContent;
                    if (endDateText && endDateText !== '-') {
                        const endDate = new Date(endDateText);
                        if (!maxEndDate || endDate > maxEndDate) {
                            maxEndDate = endDate;
                        }
                    }
                });

                if (maxEndDate) {
                    endDateInput.value = maxEndDate.toISOString().split('T')[0];
                }
            }

            function adjustToWorkingDay(date, workingDaysPerWeek) {
                const workDaysMap = getWorkDaysMap(workingDaysPerWeek);
                const adjustedDate = new Date(date);
                while (!workDaysMap[adjustedDate.getDay()]) {
                    adjustedDate.setDate(adjustedDate.getDate() + 1);
                }
                return adjustedDate;
            }

            function calculateWorkingEndDate(startDate, durationDays, workingDaysPerWeek, holidays, shift) {
                if (durationDays <= 0) return new Date(startDate);
                const workDaysMap = getWorkDaysMap(workingDaysPerWeek);
                let remainingDays = durationDays;
                let currentDate = new Date(startDate);
                let remainingHolidays = holidays;
                while (remainingDays > 0) {
                    const dayOfWeek = currentDate.getDay();
                    if (workDaysMap[dayOfWeek]) {
                        if (remainingHolidays > 0) {
                            remainingHolidays--;
                        } else {
                            remainingDays--;
                        }
                    }
                    if (remainingDays > 0) {
                        currentDate.setDate(currentDate.getDate() + 1);
                    }
                }

                // Add shift days to the end date
                currentDate.setDate(currentDate.getDate() + shift - 1);

                return currentDate;
            }

            function getWorkDaysMap(workingDaysPerWeek) {
                const workDaysMap = {};
                const dayOrder = [6, 0, 1, 2, 3, 4, 5];
                for (let i = 0; i < 7; i++) {
                    workDaysMap[dayOrder[i]] = i < workingDaysPerWeek;
                }
                return workDaysMap;
            }

            function updateDateDisplay(itemData) {
                if (itemData.startDate) {
                    const startInput = itemData.row.querySelector('.item-start-date-input');
                    if (startInput) {
                        startInput.value = itemData.startDate.toISOString().split('T')[0];
                    }
                }
                if (itemData.endDate) {
                    itemData.row.querySelector('.item-end-date').textContent =
                        itemData.endDate.toLocaleDateString('ar-EG');
                }
            }

            function updateHiddenDateInputs(row, itemId, startDate, endDate) {
                row.querySelectorAll(`input[name="items[${itemId}][end_date]"]`).forEach(el => el.remove());
                if (endDate) {
                    const endInput = document.createElement('input');
                    endInput.type = 'hidden';
                    endInput.name = `items[${itemId}][end_date]`;
                    endInput.value = endDate.toISOString().split('T')[0];
                    row.appendChild(endInput);
                }
            }

            function updateWorkItemStyle(checkbox) {
                const workItemOption = checkbox.closest('.work-item-option');
                if (checkbox.checked) {
                    workItemOption.classList.add('selected-item');
                } else {
                    workItemOption.classList.remove('selected-item');
                }
            }

            // Event listeners
            workItemCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateWorkItemStyle(this);
                    if (this.checked) {
                        addItemToContainer(this.value);
                    } else {
                        const row = document.querySelector(`tr[data-item-id="${this.value}"]`);
                        if (row && !row.dataset.templateSource) {
                            row.remove();
                            updatePredecessorsDropdowns();
                        }
                    }
                });
            });

            templateSelect.addEventListener('change', function() {
                const templateId = this.value;
                templateHiddenInput.value = templateId || '';
                if (currentTemplateId) {
                    document.querySelectorAll(`tr[data-template-source="template-${currentTemplateId}"]`).forEach(el => {
                        const itemId = el.dataset.itemId;
                        const checkbox = document.querySelector(`input[value="${itemId}"].work-item-checkbox`);
                        if (checkbox) {
                            checkbox.checked = false;
                            updateWorkItemStyle(checkbox);
                        }
                        el.remove();
                    });
                }
                if (!templateId) {
                    currentTemplateId = null;
                    updatePredecessorsDropdowns();
                    calculateAllDatesAndDurations();
                    return;
                }
                try {
                    const selectedOption = this.options[this.selectedIndex];
                    const items = JSON.parse(selectedOption.getAttribute('data-items'));
                    items.forEach(item => {
                        addItemToContainer(item.work_item_id, item.default_quantity || '', {
                            name: item.name || `Item #${item.work_item_id}`,
                            unit: item.unit || '',
                            expected_quantity_per_day: item.expected_quantity_per_day || 0,
                            duration: item.duration || 0,
                            predecessor_id: item.predecessor_id || '',
                            lag: item.lag || 0,
                            shift: item.shift || 1
                        }, `template-${templateId}`);
                        const checkbox = document.querySelector(`input[value="${item.work_item_id}"].work-item-checkbox`);
                        if (checkbox) {
                            checkbox.checked = true;
                            updateWorkItemStyle(checkbox);
                        }
                    });
                    currentTemplateId = templateId;
                    updatePredecessorsDropdowns();
                } catch (e) {
                    console.error('Error loading template:', e);
                }
            });

            [startDateInput,
             document.querySelector('input[name="working_days"]'),
             document.querySelector('input[name="daily_work_hours"]'),
             document.querySelector('input[name="holidays"]'),
             shiftInput
            ].forEach(input => {
                if (input) {
                    input.addEventListener('change', calculateAllDatesAndDurations);
                }
            });

            document.getElementById('projectForm').addEventListener('submit', function(e) {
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
                selectedItems.forEach(row => {
                    const startDateInput = row.querySelector('.item-start-date-input');
                    if (!startDateInput || !startDateInput.value) {
                        hasInvalidDates = true;
                    }
                });
                if (hasInvalidDates) {
                    e.preventDefault();
                    alert('{{ __('general.please_set_start_dates_for_all_items') }}');
                    return false;
                }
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

        .work-item-option {
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            margin: 0.25rem 0;
            padding: 0.5rem !important;
        }

        .work-item-option:hover {
            background-color: #e2e8f0;
        }

        .work-item-option.selected-item {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe) !important;
            border: 1px solid #3b82f6;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1);
        }

        .work-item-option.selected-item label {
            color: #1e40af;
            font-weight: 600;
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
    </style>
@endsection
