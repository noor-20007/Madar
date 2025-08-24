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
                            <input type="date" name="start_date" class="form-control rounded-pill shadow-sm"
                                value="{{ old('start_date', $project->start_date ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-primary"><i
                                    class="fas fa-calendar-check me-1"></i>{{ __('general.end_date') }}</label>
                            <input type="date" name="end_date" class="form-control rounded-pill shadow-sm"
                                value="{{ old('end_date', $project->end_date ?? '') }}" required>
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
                            <input type="number" name="working_days" class="form-control rounded-pill shadow-sm"
                                min="1" max="7"
                                value="{{ old('working_days', $project->working_days ?? 5) }}" required>
                            <small class="text-muted">{{ __('general.working_days_hint') }}</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary">{{ __('general.daily_work_hours') }}</label>
                            <input type="number" name="daily_work_hours" class="form-control rounded-pill shadow-sm"
                                min="1" max="24"
                                value="{{ old('daily_work_hours', $project->daily_work_hours ?? 8) }}" required>
                            <small class="text-muted">{{ __('general.daily_work_hours_hint') }}</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary">{{ __('general.holidays') }}</label>
                            <input type="number" name="holidays" class="form-control rounded-pill shadow-sm" min="0"
                                value="{{ old('holidays', $project->holidays ?? 0) }}">
                            <small class="text-muted">{{ __('general.holidays_hint') }}</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="alert modern-alert">
                            <h6 class="fw-bold text-primary"><i
                                    class="fas fa-clock me-1"></i>{{ __('general.actual_duration') }}</h6>
                            <div id="project-duration-calculation">
                                {{ __('general.duration_calculation_placeholder') }}
                            </div>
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
                        <select id="work-items-select" class="form-select shadow-sm rounded-3" multiple>
                            @foreach ($workItems as $item)
                                <option value="{{ $item->id }}" data-unit="{{ $item->unit }}">
                                    {{ $item->name }} ({{ $item->unit }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">{{ __('general.select_multiple_items') }}</small>
                    </div>

                    {{-- Selected Items Container --}}
                    <div id="selected-items-container" class="mt-3"></div>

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

        {{-- نفس السكربت بتاعك بدون أي تغيير --}}

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // العناصر الأساسية
                const workItems = @json($workItems);
                const workItemsSelect = document.getElementById('work-items-select');
                const container = document.getElementById('selected-items-container');
                const templateSelect = document.getElementById('template_id');
                const templateHiddenInput = document.getElementById('template_id_input');
                let currentTemplateId = null;

                // إضافة عنصر جديد
                function addItemToContainer(itemId, quantity = '', fallback = null, source = null) {
                    // منع التكرار
                    if (document.querySelector(`.item-card[data-item-id="${itemId}"]`)) return;

                    // البحث عن العنصر
                    const item = workItems.find(i => i.id == itemId) || fallback;
                    const name = item?.name || `Item #${itemId}`;
                    const unit = item?.unit || '';

                    // إنشاء الكارت
                    const card = document.createElement('div');
                    card.className = 'card shadow-sm mb-3 item-card';
                    card.dataset.itemId = itemId;
                    if (source) card.dataset.templateSource = source;

                    card.innerHTML = `
            <div class="card-body">
                <input type="hidden" name="items[${itemId}][work_item_id]" value="${itemId}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold">${name} ${unit ? `(${unit})` : ''}</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('general.total_quantity') }}</label>
                        <input type="number" step="0.01" min="0"
                               name="items[${itemId}][total_quantity]"
                               class="form-control"
                               value="${quantity || ''}"
                               required>
                    </div>
                </div>
            </div>
        `;

                    container.appendChild(card);

                    // تحديث حالة الاختيار
                    const option = [...workItemsSelect.options].find(o => o.value == itemId);
                    if (option) option.selected = true;

                    // إضافة حدث الحذف
                    card.querySelector('.remove-item').addEventListener('click', function() {
                        card.remove();
                        const option = [...workItemsSelect.options].find(o => o.value == itemId);
                        if (option) option.selected = false;
                    });
                }

                // إدارة اختيار العناصر الفردية
                workItemsSelect.addEventListener('change', function() {
                    [...this.selectedOptions].forEach(option => {
                        addItemToContainer(option.value);
                    });
                });

                // إدارة اختيار القوالب
                templateSelect.addEventListener('change', function() {
                    const templateId = this.value;
                    templateHiddenInput.value = templateId || '';

                    // حذف عناصر القالب السابق
                    if (currentTemplateId) {
                        document.querySelectorAll(
                                `.item-card[data-template-source="template-${currentTemplateId}"]`)
                            .forEach(el => el.remove());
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
                    const startDate = new Date(document.querySelector('input[name="start_date"]').value);
                    const endDate = new Date(document.querySelector('input[name="end_date"]').value);
                    const workingDays = parseInt(document.querySelector('input[name="working_days"]').value);
                    const holidays = parseInt(document.querySelector('input[name="holidays"]').value || 0);
                    const dailyHours = parseInt(document.querySelector('input[name="daily_work_hours"]').value || 8);

                    if (!startDate || !endDate || isNaN(startDate.getTime()) || isNaN(endDate.getTime())) {
                        document.getElementById('project-duration-calculation').innerHTML =
                            '{{ __('general.duration_calculation_placeholder') }}';
                        return;
                    }

                    if (startDate > endDate) {
                        document.getElementById('project-duration-calculation').innerHTML =
                            '{{ __('general.end_date_after_start_date') }}';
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

                    document.getElementById('project-duration-calculation').innerHTML = `
            <p>{{ __('general.total_days') }}: ${diffDays} {{ __('general.days') }}</p>
            <p>{{ __('general.actual_work_days') }}: ${actualDays} {{ __('general.days') }}</p>
            <p>{{ __('general.total_work_hours') }}: ${totalHours} {{ __('general.hours') }}</p>
        `;
                }

                // إضافة الأحداث لحساب المدة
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

                // حساب أولي عند التحميل
                calculateProjectDuration();
            });
        </script>
        <style>
            /* Modern Card */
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

            .item-card {
                border-radius: 0.75rem;
                border: 1px solid #e5e7eb;
                background: #ffffff;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .item-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
            }
        </style>
    @endsection
