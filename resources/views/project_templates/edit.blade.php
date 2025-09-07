@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('project-templates.index') }}" class="text-muted text-decoration-none">
            {{ __('general.project_templates') }}
        </a>
    </li>
@endsection
@section('content')
    <div class="container py-4">

        <!-- العنوان -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="fa-solid fa-pen-to-square me-2"></i>
                {{ __('general.edit_template') }}: {{ $project_template->name }}
            </h4>
        </div>

        <!-- الفورم -->
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('project-templates.update', $project_template->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- اسم التيمبليت --}}
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">{{ __('general.template_name') }}</label>
                        <input type="text" name="name" class="form-control rounded-3 shadow-sm"
                            value="{{ old('name', $project_template->name) }}" required>
                    </div>

                    {{-- البنود --}}
                    <h6 class="fw-semibold text-secondary mb-3">
                        <i class="fa-solid fa-list-check me-1"></i> {{ __('general.items') }}
                    </h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped align-middle rounded-3 overflow-hidden"
                            id="itemsTable">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>{{ __('general.item_name') }}</th>
                                    <th>{{ __('general.unit') }}</th>
                                    <th>{{ __('general.default_quantity') }}</th>
                                    <th>{{ __('general.remove') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($project_template->items as $index => $item)
                                    <tr>
                                        {{-- work_item select --}}
                                        <td>
                                            <select name="items[{{ $index }}][work_item_id]"
                                                class="form-select rounded-3" required>
                                                <option value="">{{ __('general.choose_item') }}</option>
                                                @foreach ($workItems as $workItem)
                                                    <option value="{{ $workItem->id }}"
                                                        {{ $item->work_item_id == $workItem->id ? 'selected' : '' }}>
                                                        {{ $workItem->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- الوحدة --}}
                                        <td>
                                            <input type="text" class="form-control bg-light rounded-3"
                                                value="{{ $item->workItem?->unit ?? 'غير محدد' }}" disabled>
                                        </td>

                                        {{-- الكمية الافتراضية --}}
                                        <td>
                                            <input type="number" name="items[{{ $index }}][default_quantity]"
                                                class="form-control rounded-3" value="{{ $item->default_quantity }}"
                                                step="0.01">
                                        </td>

                                        {{-- زر الحذف --}}
                                        <td class="text-center">
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm rounded-3 removeRow">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- الأزرار -->
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" id="addRow" class="btn btn-outline-secondary rounded-3 px-4">
                            <i class="fa-solid fa-plus me-1"></i> {{ __('general.add_new_item') }}
                        </button>

                        <button type="submit" class="btn btn-success rounded-3 px-4 shadow-sm">
                            <i class="fa-solid fa-floppy-disk me-1"></i> {{ __('general.save_changes') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let rowCount = {{ $project_template->items->count() }};
        let workItems = @json($workItems);

        // إضافة صف جديد
        document.getElementById('addRow').addEventListener('click', function() {
            let table = document.querySelector('#itemsTable tbody');
            let options = `<option value="">{{ __('general.choose_item') }}</option>`;
            workItems.forEach(wi => {
                options += `<option value="${wi.id}">${wi.name}</option>`;
            });

            let row = `
            <tr>
                <td>
                    <select name="items[${rowCount}][work_item_id]" class="form-select rounded-3" required>
                        ${options}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control bg-light rounded-3" disabled>
                </td>
                <td>
                    <input type="number" name="items[${rowCount}][default_quantity]" class="form-control rounded-3" step="0.01">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3 removeRow">
                         <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
            table.insertAdjacentHTML('beforeend', row);
            rowCount++;
        });

        // حذف الصف
        document.addEventListener('click', function(e) {
            if (e.target.closest('.removeRow')) {
                e.target.closest('tr').remove();
                rowCount--;
                // إعادة ترقيم الصفوف
                document.querySelectorAll('#itemsTable tbody tr').forEach((tr, index) => {
                    tr.querySelector('select').name = `items[${index}][work_item_id]`;
                    tr.querySelector('input[type="number"]').name = `items[${index}][default_quantity]`;
                });
                rowCount = document.querySelectorAll('#itemsTable tbody tr').length;
            }
        });
    </script>
@endpush
