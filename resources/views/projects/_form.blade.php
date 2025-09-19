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
                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-primary"><i
                                class="fas fa-calendar-alt me-1"></i>{{ __('general.start_date') }}</label>
                        <input type="date" name="start_date" id="start_date" class="form-control rounded-pill shadow-sm"
                            value="{{ old('start_date', $project->start_date ?? '') }}" required>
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
                    <div class="col-md-4">
                        <label
                            class="form-label fw-semibold text-primary">{{ __('general.working_days_per_week') }}</label>
                        <input type="number" name="working_days" id="working_days"
                            class="form-control rounded-pill shadow-sm" min="1" max="7" required>
                        <small class="text-muted">{{ __('general.working_days_hint') }}</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-primary">{{ __('general.daily_work_hours') }}</label>
                        <input type="number" name="daily_work_hours" id="daily_work_hours"
                            class="form-control rounded-pill shadow-sm" min="1" max="24" required>
                        <small class="text-muted">{{ __('general.daily_work_hours_hint') }}</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-primary">{{ __('general.holidays') }}</label>
                        <input type="number" name="holidays" id="holidays" class="form-control rounded-pill shadow-sm"
                            min="0">
                        <small class="text-muted">{{ __('general.holidays_hint') }}</small>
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
                                    data-unit="{{ $item->unit }}" data-name="{{ $item->name }}">
                                <label class="form-check-label" for="work_item_{{ $item->id }}">
                                    {{ $item->name }} ({{ $item->unit }})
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
                                <th>{{ __('general.estimated_duration') }} ({{ __('general.days') }})</th>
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
            const workItemCheckboxes = document.querySelectorAll('.work-item-checkbox');
            let currentTemplateId = null;

            // إضافة بند للجدول
            function addItemToContainer(itemId, quantity = '', fallback = null, source = null) {
                if (!itemId) return;
                if (document.querySelector(`tr[data-item-id="${itemId}"]`)) return;

                const item = workItems.find(i => i.id == itemId) || fallback;
                if (!item) return;

                const name = item?.name || `Item #${itemId}`;
                const unit = item?.unit || '';

                const row = document.createElement('tr');
                row.dataset.itemId = itemId;
                if (source) row.dataset.templateSource = source;
                const expectedDaily = item?.expected_quantity_per_day || 0;

                row.innerHTML = `
    <td>
        <input type="hidden" name="items[${itemId}][work_item_id]" value="${itemId}">
        ${name}
    </td>
    <td>${unit}</td>
    <td>
        <input type="number" step="0.01" min="0"
               name="items[${itemId}][total_quantity]"
               class="form-control form-control-sm total-quantity"
               value="${quantity || ''}" required>
    </td>
    <td>
        <input type="number" step="0.01" min="0.01"
               name="items[${itemId}][estimated_daily_qty]"
               class="form-control form-control-sm estimated-daily-qty"
               value="${expectedDaily}">
    </td>
    <td class="item-duration text-center fw-bold">0</td>
    <td class="item-end-date text-center"></td>
    <td>
        <button type="button" class="btn btn-sm btn-outline-danger remove-item">
            <i class="fas fa-times"></i>
        </button>
    </td>
`;

                container.appendChild(row);
                row.querySelector('.total-quantity')
                    .addEventListener('input', () => calculateItemEndDate(row, itemId));

                row.querySelector('.estimated-daily-qty')
                    .addEventListener('input', () => calculateItemEndDate(row, itemId));
                const totalQtyInput = row.querySelector('.total-quantity');
                const estimatedQtyInput = row.querySelector('.estimated-daily-qty');
                const durationCell = row.querySelector('.item-duration');
                const endDateCell = row.querySelector('.item-end-date');

                function calculateItemEndDate() {
                    const totalQty = parseFloat(totalQtyInput.value) || 0;
                    const estimatedDaily = parseFloat(estimatedQtyInput.value) || 0;
                    const startDate = new Date(startDateInput.value);

                    if (totalQty > 0 && estimatedDaily > 0 && !isNaN(startDate)) {
                        const durationDays = Math.ceil(totalQty / estimatedDaily);
                        durationCell.textContent = durationDays;

                        // حساب تاريخ الانتهاء بناءً على أيام العمل
                        const workingDaysPerWeek = parseInt(document.querySelector('input[name="working_days"]')
                            .value) || 5;
                        const holidays = parseInt(document.querySelector('input[name="holidays"]').value) || 0;

                        const endDate = calculateEndDate(startDate, durationDays, workingDaysPerWeek, holidays);
                        endDateCell.textContent = endDate.toLocaleDateString('ar-EG');

                        // إضافة الحقل المخفي لتاريخ الانتهاء
                        let endDateInput = row.querySelector('input[name*="[end_date]"]');
                        if (!endDateInput) {
                            endDateInput = document.createElement('input');
                            endDateInput.type = 'hidden';
                            endDateInput.name = `items[${itemId}][end_date]`;
                            row.appendChild(endDateInput);
                        }
                        endDateInput.value = endDate.toISOString().split('T')[0];
                    } else {
                        durationCell.textContent = '0';
                        endDateCell.textContent = '';
                    }
                }

                totalQtyInput.addEventListener('input', calculateItemEndDate);
                estimatedQtyInput.addEventListener('input', calculateItemEndDate);

                row.querySelector('.remove-item').addEventListener('click', function() {
                    // إلغاء تحديد الـ checkbox المقابل
                    const checkbox = document.querySelector(`input[value="${itemId}"].work-item-checkbox`);
                    if (checkbox) {
                        checkbox.checked = false;
                        updateWorkItemStyle(checkbox);
                    }
                    row.remove();
                });

                return row;
            }

            // حساب تاريخ الانتهاء بناءً على أيام العمل
            function calculateEndDate(startDate, durationDays, workingDaysPerWeek, holidays) {
                let workDaysMap = getWorkDaysMap(workingDaysPerWeek);
                let remainingDays = durationDays;
                let currentDate = new Date(startDate);
                let remainingHolidays = holidays;

                while (remainingDays > 0) {
                    currentDate.setDate(currentDate.getDate() + 1);
                    const dayOfWeek = currentDate.getDay();

                    if (!workDaysMap[dayOfWeek]) continue;

                    if (remainingHolidays > 0) {
                        remainingHolidays--;
                        continue;
                    }

                    remainingDays--;
                }

                return currentDate;
            }

            // دالة مساعدة لتحديد أيام العمل
            function getWorkDaysMap(workingDaysPerWeek) {
                let workDaysMap = {};
                // السبت = 6, الأحد = 0, الاثنين = 1, ... الجمعة = 5
                // نبدأ من السبت (6) ثم الأحد (0) ثم باقي الأيام
                const dayOrder = [6, 0, 1, 2, 3, 4, 5]; // السبت، الأحد، الاثنين، الثلاثاء، الأربعاء، الخميس، الجمعة

                for (let i = 0; i < 7; i++) {
                    workDaysMap[dayOrder[i]] = i < workingDaysPerWeek;
                }

                return workDaysMap;
            }

            // تحديث مظهر عنصر العمل
            function updateWorkItemStyle(checkbox) {
                const workItemOption = checkbox.closest('.work-item-option');
                if (checkbox.checked) {
                    workItemOption.classList.add('selected-item');
                } else {
                    workItemOption.classList.remove('selected-item');
                }
            }

            // معالج أحداث الـ checkboxes
            workItemCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateWorkItemStyle(this);

                    if (this.checked) {
                        addItemToContainer(this.value);
                    } else {
                        const row = document.querySelector(`tr[data-item-id="${this.value}"]`);
                        if (row && !row.dataset.templateSource) {
                            row.remove();
                        }
                    }
                });
            });

            // اختيار القوالب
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
                    return;
                }

                try {
                    const selectedOption = this.options[this.selectedIndex];
                    const items = JSON.parse(selectedOption.getAttribute('data-items'));
                    items.forEach(item => {
                        const row = addItemToContainer(
                            item.work_item_id,
                            item.default_quantity || '', {
                                name: item.name || `Item #${item.work_item_id}`,
                                unit: item.unit || ''
                            },
                            `template-${templateId}`
                        );

                        // تحديد الـ checkbox المقابل
                        const checkbox = document.querySelector(
                            `input[value="${item.work_item_id}"].work-item-checkbox`);
                        if (checkbox) {
                            checkbox.checked = true;
                            updateWorkItemStyle(checkbox);
                        }
                    });
                    currentTemplateId = templateId;
                } catch (e) {
                    console.error('Error loading template:', e);
                }
            });

            // إعادة حساب التواريخ عند تغيير الإعدادات
            startDateInput.addEventListener('change', function() {
                document.querySelectorAll('.total-quantity').forEach(input => {
                    input.dispatchEvent(new Event('input'));
                });
            });

            document.querySelector('input[name="working_days"]').addEventListener('input', function() {
                document.querySelectorAll('.total-quantity').forEach(input => {
                    input.dispatchEvent(new Event('input'));
                });
            });

            document.querySelector('input[name="daily_work_hours"]').addEventListener('input', function() {
                document.querySelectorAll('.total-quantity').forEach(input => {
                    input.dispatchEvent(new Event('input'));
                });
            });

            // التحقق من وجود موظفين عند إرسال النموذج
            document.getElementById('projectForm').addEventListener('submit', function(e) {
                const checkedEmployees = document.querySelectorAll('input[name="employees[]"]:checked');
                if (checkedEmployees.length === 0) {
                    e.preventDefault();
                    alert('{{ __('general.select_at_least_one_employee') }}');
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

        .modern-alert {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 0.75rem;
            padding: 1rem;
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
        }

        #selected-items-table .form-control-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.775rem;
        }

        .item-duration {
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            color: #059669;
        }

        .item-end-date {
            font-weight: 600;
            color: #7c2d12;
        }
    </style>
@endsection
