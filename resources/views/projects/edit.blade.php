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
                                    $weeklyHolidays = old('weekly_holidays', $project->weekly_holidays ?? '5,6');
                                    $holidaysArray = is_array($weeklyHolidays) ? $weeklyHolidays : explode(',', $weeklyHolidays);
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
                                    data-duration="{{ $item->duration ?? 0 }}"
                                    @if (in_array($item->id, $project->items->pluck('work_item_id')->toArray())) checked @endif>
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
                                <th>{{ __('general.predecessor') }}</th>
                                <th>{{ __('general.dependency_type') }}</th>
                                <th>{{ __('general.lag') }} ({{ __('general.days') }})</th>
                                <th>{{ __('general.start_date') }}</th>
                                <th>{{ __('general.end_date') }}</th>
                                <th>{{ __('general.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="selected-items-container">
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const workItems = @json($workItems);
            const projectItems = @json($project->items);
            const container = document.getElementById('selected-items-container');
            const templateSelect = document.getElementById('template_id');
            const templateHiddenInput = document.getElementById('template_id_input');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const weeklyHolidaysInput = document.getElementById('weekly_holidays_input');
            const weeklyHolidayCheckboxes = document.querySelectorAll('.weekly-holiday-checkbox');
            const workItemCheckboxes = document.querySelectorAll('.work-item-checkbox');
            let currentTemplateId = null;
            let itemsLoaded = false;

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
                               value="${quantity || item?.total_quantity || '0'}" >
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${itemId}][estimated_daily_qty]"
                               class="form-control form-control-sm estimated-daily-qty"
                               value="${expectedDaily || '0'}">
                    </td>
                    <td class="item-duration text-center fw-bold text-success">${baseDuration}</td>
                    <td>
                        <select name="items[${itemId}][predecessor]" class="form-select form-select-sm predecessor-select">
                            <option value="">{{ __('general.none') }}</option>
                        </select>
                    </td>
                    <td>
                        <select name="items[${itemId}][dependency_type]" class="form-select form-select-sm dependency-type-select">
                            <option value="end_to_start" ${itemDependencyType === 'end_to_start' ? 'selected' : ''}>
                                {{ __('general.after_end') }}
                            </option>
                            <option value="start_to_start" ${itemDependencyType === 'start_to_start' ? 'selected' : ''}>
                                {{ __('general.after_start') }}
                            </option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1"
                               name="items[${itemId}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${itemLag || '0'}"
                               placeholder="{{ __('general.positive_or_negative') }}">
                        <small class="text-muted">{{ __('general.positive_or_negative') }}</small>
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

                    row.querySelector('.item-duration').textContent = duration;
                    row.dataset.calculatedDuration = duration;
                }

                function handleDateChange() {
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
                predecessorSelect.addEventListener('change', calculateAllDatesAndDurations);
                dependencyTypeSelect.addEventListener('change', calculateAllDatesAndDurations);
                lagInput.addEventListener('input', calculateAllDatesAndDurations);
                startDateInput.addEventListener('change', handleDateChange);
                endDateInput.addEventListener('change', calculateAllDatesAndDurations);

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
                    predecessorSelect.innerHTML = '<option value="">{{ __('general.none') }}</option>';

                    allRows.forEach(otherRow => {
                        const otherItemId = otherRow.dataset.itemId;
                        if (otherItemId !== currentItemId) {
                            const itemName = otherRow.querySelector('td:first-child .fw-semibold')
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
                        lag, // هذا lag للبند الحالي
                        startDate: startDateInput.value ? new Date(startDateInput.value) : null,
                        endDate: endDateInput.value ? new Date(endDateInput.value) : null,
                        calculated: false
                    });
                });

                // Build dependency graph - هنا بيكون الـ lag للبند الحالي هو اللي بيأثر على البند اللي بعده
                const dependencyGraph = new Map();
                itemsData.forEach((data, itemId) => {
                    if (data.predecessorId && itemsData.has(data.predecessorId)) {
                        if (!dependencyGraph.has(data.predecessorId)) {
                            dependencyGraph.set(data.predecessorId, []);
                        }
                        dependencyGraph.get(data.predecessorId).push({
                            successorId: itemId,
                            dependencyType: data.dependencyType,
                            lag: itemsData.get(data.predecessorId).lag // ✅ التصحيح: استخدام lag الخاص بالـ predecessor (البند السابق)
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

                                    // ✅ تحديد نوع العلاقة
                                    if (successorInfo.dependencyType === 'start_to_start') {
                                        baseDate = currentItem.startDate;
                                    } else { // end_to_start
                                        baseDate = currentItem.endDate;
                                    }

                                    if (baseDate) {
                                        // ✅ التصحيح: استخدام lag من successorInfo (اللي هو lag البند السابق)
                                        successor.startDate = new Date(baseDate);
                                        successor.startDate.setDate(successor.startDate.getDate() +
                                            successorInfo.lag);

                                        // اضبطها على يوم عمل لو وقعت في إجازة
                                        successor.startDate = adjustToWorkingDay(successor.startDate,
                                            weeklyHolidays);

                                        // end date = start date + duration - 1 أيام عمل
                                        successor.endDate = calculateWorkingEndDate(successor.startDate,
                                            successor.duration, weeklyHolidays);

                                        successor.calculated = true;
                                        updateDateDisplay(successor);

                                        // ✅ تحذير لو التاريخ قبل بداية المشروع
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
                    document.querySelectorAll(`tr[data-template-source="template-${currentTemplateId}"]`)
                        .forEach(el => {
                            const itemId = el.dataset.itemId;
                            const checkbox = document.querySelector(
                                `input[value="${itemId}"].work-item-checkbox`);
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
                            dependency_type: item.dependency_type || 'end_to_start'
                        }, `template-${templateId}`);
                        const checkbox = document.querySelector(
                            `input[value="${item.work_item_id}"].work-item-checkbox`);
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

            // تحميل العناصر الموجودة مسبقاً من المشروع
            projectItems.forEach(projectItem => {
                const item = workItems.find(i => i.id == projectItem.work_item_id);
                if (!item) return;

                const row = document.createElement('tr');
                row.dataset.itemId = projectItem.work_item_id;

                row.innerHTML = `
                    <td>
                        <input type="hidden" name="items[${projectItem.work_item_id}][work_item_id]" value="${projectItem.work_item_id}">
                        <div class="fw-semibold">${item.name}</div>
                        <small class="text-muted">Base Duration: ${item.duration || 0} days</small>
                    </td>
                    <td><span class="badge bg-light text-dark">${item.unit}</span></td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${projectItem.work_item_id}][total_quantity]"
                               class="form-control form-control-sm total-quantity"
                               value="${projectItem.total_quantity || 0}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0"
                               name="items[${projectItem.work_item_id}][estimated_daily_qty]"
                               class="form-control form-control-sm estimated-daily-qty"
                               value="${projectItem.estimated_daily_qty || 0}">
                    </td>
                    <td class="item-duration text-center fw-bold text-success">${item.duration || 0}</td>
                    <td>
                        <select name="items[${projectItem.work_item_id}][predecessor]" class="form-select form-select-sm predecessor-select">
                            <option value="">{{ __('general.none') }}</option>
                        </select>
                    </td>
                    <td>
                        <select name="items[${projectItem.work_item_id}][dependency_type]" class="form-select form-select-sm dependency-type-select">
                            <option value="end_to_start" ${(projectItem.dependency_type || 'end_to_start') === 'end_to_start' ? 'selected' : ''}>
                                {{ __('general.after_end') }}
                            </option>
                            <option value="start_to_start" ${(projectItem.dependency_type || 'end_to_start') === 'start_to_start' ? 'selected' : ''}>
                                {{ __('general.after_start') }}
                            </option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="1"
                               name="items[${projectItem.work_item_id}][lag]"
                               class="form-control form-control-sm lag-input"
                               value="${projectItem.lag || 0}"
                               placeholder="{{ __('general.positive_or_negative') }}">
                        <small class="text-muted">{{ __('general.positive_or_negative') }}</small>
                    </td>
                    <td>
                        <input type="date" name="items[${projectItem.work_item_id}][start_date]"
                               class="form-control form-control-sm item-start-date-input"
                               value="${projectItem.start_date ? new Date(projectItem.start_date).toISOString().split('T')[0] : ''}">
                        <div class="calculated-start-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <input type="date" name="items[${projectItem.work_item_id}][end_date]"
                               class="form-control form-control-sm item-end-date-input"
                               value="${projectItem.end_date ? new Date(projectItem.end_date).toISOString().split('T')[0] : ''}">
                        <div class="calculated-end-date small text-muted mt-1"></div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                `;

                container.appendChild(row);

                // Set initial calculated duration
                const totalQty = parseFloat(projectItem.total_quantity) || 0;
                const estimatedQty = parseFloat(projectItem.estimated_daily_qty) || 0;
                let duration = 0;

                if (totalQty > 0 && estimatedQty > 0) {
                    duration = Math.ceil(totalQty / estimatedQty);
                } else {
                    duration = item.duration || 0;
                }

                row.querySelector('.item-duration').textContent = duration;
                row.dataset.calculatedDuration = duration;

                // Add event listeners
                setupRowEventListeners(row, projectItem.work_item_id);

                // تحديد الـ checkbox المقابل
                const checkbox = document.querySelector(`input[value="${projectItem.work_item_id}"].work-item-checkbox`);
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
                        const row = document.querySelector(`tr[data-item-id="${projectItem.work_item_id}"]`);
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

            document.getElementById('projectForm').addEventListener('submit', function(e) {
                const isDraft = e.submitter && e.submitter.name === 'save_as_draft';

                if (isDraft) {
                    // للمسودة نتأكد فقط من وجود اسم المشروع
                    const projectName = document.querySelector('input[name="name"]').value;
                    if (!projectName.trim()) {
                        e.preventDefault();
                        alert('{{ __('general.project_name_required') }}');
                        return false;
                    }
                    return true; // نسمح بالحفظ
                }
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

        .calculated-start-date,
        .calculated-end-date {
            font-size: 0.7rem;
        }

        /* Weekly holidays checkboxes styling */
        .weekly-holiday-checkbox {
            margin-right: 0.25rem;
        }

        .form-check-label.small {
            font-size: 0.8rem;
        }
    </style>
@endsection
