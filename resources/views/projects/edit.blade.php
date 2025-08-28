@extends('layouts.app')

@section('title', __('general.edit_project'))

@section('content')
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-gradient bg-primary text-white rounded-top-4 py-3">
            <h5 class="mb-0"><i class="fas fa-edit me-2"></i> {{ __('general.edit_project') }}: {{ $project->name }}</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('projects.update', $project) }}" method="POST" id="projectForm">
                @csrf
                @method('PUT')

                {{-- Basic Project Info --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('general.project_name') }}</label>
                        <input type="text" name="name" class="form-control shadow-sm"
                            value="{{ old('name', $project->name ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('general.client') }}</label>
                        <select name="client_id" class="form-select shadow-sm" required>
                            <option value="">{{ __('general.select_client') }}</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id ?? '') == $client->id)>
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('general.status') }}</label>
                        <select name="status" id="status" class="form-select shadow-sm rounded-pill">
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

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ __('general.project__type') }}</label>
                        <select name="project_type_id" id="project_type_id" class="form-select shadow-sm rounded-pill"
                            required>
                            <option value="">{{ __('general.select_project_type') }}</option>
                            @foreach ($projectTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ (old('project_type_id') ?? $project->project_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>



                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('general.start_date') }}</label>
                            <input type="date" name="start_date" class="form-control shadow-sm"
                                value="{{ old('start_date', $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('general.end_date') }}</label>
                            <input type="date" name="end_date" class="form-control shadow-sm"
                                value="{{ old('end_date', $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '') }}"
                                required>
                        </div>

                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">{{ __('general.description') }}</label>
                        <textarea name="description" class="form-control shadow-sm" rows="3">{{ old('description', $project->description ?? '') }}</textarea>
                    </div>

                    {{-- Work Settings --}}
                    <hr class="my-4">
                    <h6 class="fw-bold text-primary"><i class="fas fa-cogs me-2"></i>{{ __('general.work_settings') }}</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('general.working_days_per_week') }}</label>
                            <input type="number" name="working_days" class="form-control shadow-sm" min="1"
                                max="7" value="{{ old('working_days', $project->working_days ?? 5) }}" required>
                            <small class="text-muted">{{ __('general.working_days_note') }}</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('general.daily_work_hours') }}</label>
                            <input type="number" name="daily_work_hours" class="form-control shadow-sm" min="1"
                                max="24" value="{{ old('daily_work_hours', $project->daily_work_hours ?? 8) }}"
                                required>
                            <small class="text-muted">{{ __('general.daily_hours_note') }}</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('general.public_holidays') }}</label>
                            <input type="number" name="holidays" class="form-control shadow-sm" min="0"
                                value="{{ old('holidays', $project->holidays ?? 0) }}">
                            <small class="text-muted">{{ __('general.holidays_note') }}</small>
                        </div>
                    </div>

                    <div class="alert alert-info shadow-sm rounded-3">
                        <h6 class="fw-bold"><i
                                class="fas fa-hourglass-half me-2"></i>{{ __('general.actual_project_duration') }}</h6>
                        <div id="project-duration-calculation">
                            {{ __('general.project_duration_placeholder') }}
                        </div>
                    </div>

                    {{-- Template Selection --}}
                    <hr class="my-4">
                    <h6 class="fw-bold text-primary"><i
                            class="fas fa-layer-group me-2"></i>{{ __('general.choose_template') }}
                    </h6>
                    <div class="mb-4">
                        <select id="template_id" class="form-select shadow-sm">
                            <option value="">-- {{ __('general.choose') }} --</option>
                            @foreach ($templates as $template)
                                <option value="{{ $template['id'] }}" data-items='@json($template['items'])'
                                    @if (old('template_id', $project->template_id ?? '') == $template['id']) selected @endif>
                                    {{ $template['name'] }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="template_id" id="template_id_input"
                            value="{{ old('template_id', $project->template_id ?? '') }}">
                        <small class="text-muted d-block mt-1">{{ __('general.template_note') }}</small>
                    </div>

                    {{-- Work Items --}}
                    <h6 class="fw-bold text-primary"><i
                            class="fas fa-tasks me-2"></i>{{ __('general.select_items_for_project') }}</h6>
                    <select id="work-items-select" class="form-select shadow-sm mb-3" multiple>
                        @foreach ($workItems as $item)
                            <option value="{{ $item->id }}" data-unit="{{ $item->unit }}"
                                @if (in_array($item->id, old('items') ? array_keys(old('items')) : $project->items->pluck('id')->toArray() ?? [])) selected @endif>
                                {{ $item->name }} ({{ $item->unit }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">{{ __('general.select_multiple_items') }}</small>
                    <table class="table table-bordered table-striped align-middle shadow-sm" id="selected-items-table">
                        <thead class="table-primary">
                            <tr>
                                <th>{{ __('general.item_name') }}</th>
                                <th>{{ __('general.unit') }}</th>
                                <th>{{ __('general.total_quantity') }}</th>
                                <th>{{ __('general.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="selected-items-container"></tbody>
                    </table>
                    >

                    {{-- Working Zone & Employees --}}
                    <hr class="my-4">
                    <div class="mb-4">
                        <label for="working_zone" class="form-label fw-semibold">{{ __('general.working_zone') }}</label>
                        <input type="text" class="form-control shadow-sm" id="working_zone" name="working_zone"
                            value="{{ old('working_zone', $project->working_zone ?? '') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">{{ __('general.employees') }}</label>
                        <div class="border rounded-3 p-3 bg-light shadow-sm" style="max-height: 200px; overflow-y: auto;">
                            @foreach ($employees as $employee)
                                <div class="form-check">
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

                    {{-- Buttons --}}
                    <div class="text-end">
                        <button type="submit" class="btn btn-success shadow-sm px-4">
                            <i class="fas fa-save me-1"></i> {{ __('general.save_changes') }}
                        </button>
                        <a href="{{ route('projects.index') }}" class="btn btn-secondary shadow-sm px-4">
                            <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                        </a>
                    </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // JavaScript translations object
            const translations = {
                total_quantity: "{{ __('general.total_quantity') }}",
                total_days: "{{ __('general.total_days') }}",
                actual_work_days: "{{ __('general.actual_work_days') }}",
                total_work_hours: "{{ __('general.total_work_hours') }}",
                days: "{{ __('general.days') }}",
                hours: "{{ __('general.hours') }}",
                project_duration_placeholder: "{{ __('general.project_duration_placeholder') }}",
                select_dates: "{{ __('general.select_dates') }}",
                end_date_after_start: "{{ __('general.end_date_after_start') }}"
            };

            // البيانات من الباك اند
            const workItems = @json(
                $workItems->map(function ($i) {
                    return ['id' => $i->id, 'name' => $i->name, 'unit' => $i->unit];
                }));
            const workItemsSelect = document.getElementById('work-items-select');
            const container = document.getElementById('selected-items-container');
            const templateSelect = document.getElementById('template_id');
            const templateHiddenInput = document.getElementById('template_id_input');
            let currentTemplateId = templateHiddenInput.value || null;

            // دالة لإضافة عنصر إلى الجدول (نفسها الموجودة في صفحة create)
            function addItemToContainer(itemId, quantity = '', fallback = null, source = null) {
                if (document.querySelector(`#selected-items-container tr[data-item-id="${itemId}"]`)) return;

                const item = workItems.find(i => i.id == itemId) || fallback;
                const name = item?.name || `Item #${itemId}`;
                const unit = item?.unit || '';

                const row = document.createElement('tr');
                row.dataset.itemId = itemId;
                if (source) row.dataset.templateSource = source;

                row.innerHTML = `
                <td>
                    ${name}
                    <input type="hidden" name="items[${itemId}][work_item_id]" value="${itemId}">
                </td>
                <td>${unit}</td>
                <td>
                    <input type="number" step="0.01" min="0"
                           name="items[${itemId}][total_quantity]"
                           class="form-control"
                           value="${quantity || ''}" required>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

                container.appendChild(row);

                const option = [...workItemsSelect.options].find(o => o.value == itemId);
                if (option) option.selected = true;

                row.querySelector('.remove-item').addEventListener('click', function() {
                    row.remove();
                    const option = [...workItemsSelect.options].find(o => o.value == itemId);
                    if (option) option.selected = false;
                });
            }

            // معالجة اختيار العناصر من الـ select
            workItemsSelect.addEventListener('change', function() {
                [...this.selectedOptions].forEach(option => {
                    addItemToContainer(option.value);
                });
            });

            // معالجة اختيار التيمبلت
            templateSelect.addEventListener('change', function() {
                const templateId = this.value;
                templateHiddenInput.value = templateId || '';

                // امسح العناصر المضافة من التيمبلت السابق
                if (currentTemplateId) {
                    document.querySelectorAll(
                        `#selected-items-container tr[data-template-source="template-${currentTemplateId}"]`
                    ).forEach(el => el.remove());
                }

                if (!templateId) {
                    currentTemplateId = null;
                    return;
                }

                try {
                    const selectedOption = this.options[this.selectedIndex];
                    const items = JSON.parse(selectedOption.getAttribute('data-items'));

                    items.forEach(item => {
                        addItemToContainer(
                            item.work_item_id,
                            item.default_quantity || '', {
                                name: item.name || `Item #${item.work_item_id}`,
                                unit: item.unit || ''
                            },
                            `template-${templateId}`
                        );
                    });

                    currentTemplateId = templateId;
                } catch (error) {
                    console.error('Error loading template:', error);
                }
            });

            // حساب مدة المشروع
            function calculateProjectDuration() {
                const startDateVal = document.querySelector('input[name="start_date"]').value;
                const endDateVal = document.querySelector('input[name="end_date"]').value;
                const startDate = new Date(startDateVal);
                const endDate = new Date(endDateVal);
                const workingDays = parseInt(document.querySelector('input[name="working_days"]').value);
                const holidays = parseInt(document.querySelector('input[name="holidays"]').value || 0);
                const dailyHours = parseInt(document.querySelector('input[name="daily_work_hours"]').value || 8);

                if (!startDateVal || !endDateVal || isNaN(startDate.getTime()) || isNaN(endDate.getTime())) {
                    document.getElementById('project-duration-calculation').innerHTML = translations.select_dates;
                    return;
                }

                if (startDate > endDate) {
                    document.getElementById('project-duration-calculation').innerHTML = translations
                        .end_date_after_start;
                    return;
                }

                const diffTime = endDate - startDate;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                let weekends = 0;
                if (workingDays < 7) {
                    const weekendsPerWeek = 7 - workingDays;
                    const weeks = Math.floor(diffDays / 7);
                    weekends = weeks * weekendsPerWeek;
                }

                const actualDays = diffDays - weekends - holidays;
                const totalHours = actualDays * dailyHours;

                document.getElementById('project-duration-calculation').innerHTML =
                    `<p>${translations.total_days}: ${diffDays} ${translations.days}</p>
                 <p>${translations.actual_work_days}: ${actualDays} ${translations.days}</p>
                 <p>${translations.total_work_hours}: ${totalHours} ${translations.hours}</p>`;
            }

            // أحداث لحساب المدة
            const addEvent = (el, ev, fn) => el && el.addEventListener(ev, fn);
            addEvent(document.querySelector('input[name="start_date"]'), 'change', calculateProjectDuration);
            addEvent(document.querySelector('input[name="end_date"]'), 'change', calculateProjectDuration);
            addEvent(document.querySelector('input[name="working_days"]'), 'change', calculateProjectDuration);
            addEvent(document.querySelector('input[name="daily_work_hours"]'), 'change', calculateProjectDuration);
            addEvent(document.querySelector('input[name="holidays"]'), 'change', calculateProjectDuration);

            // التحقق من اختيار موظف واحد على الأقل
            document.getElementById('projectForm').addEventListener('submit', function(e) {
                const checkedEmployees = document.querySelectorAll('input[name="employees[]"]:checked');
                if (checkedEmployees.length === 0) {
                    e.preventDefault();
                    alert('{{ __('general.select_at_least_one_employee') }}');
                }
            });

            // --- قم بعمل populate للعناصر المحفوظة على المشروع ---
            const initialItems = @json($initialItems);

            initialItems.forEach(item => {
                addItemToContainer(
                    item.work_item_id,
                    item.total_quantity, {
                        name: item.name,
                        unit: item.unit
                    },
                    currentTemplateId ? `template-${currentTemplateId}` : null
                );
            });

            // تأكد من تحديد خيارات select حسب العناصر المفعلة
            initialItems.forEach(item => {
                const option = [...workItemsSelect.options].find(o => o.value == item.work_item_id);
                if (option) option.selected = true;
            });

            // حساب أولي عند التحميل
            calculateProjectDuration();
        });
    </script>

    <style>
        .form-check {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
        }

        .form-check:hover {
            background-color: #f8f9fa;
        }

        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .item-card {
            transition: all 0.3s ease;
        }

        .item-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
    </style>
@endsection
