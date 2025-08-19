@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>{{ __('general.edit_template') }}: {{ $project_template->name }}</h2>

        <form action="{{ route('project-templates.update', $project_template->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- اسم التيمبليت --}}
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('general.template_name') }}</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $project_template->name) }}" required>
            </div>

            {{-- البنود --}}
            <h4>{{ __('general.items') }}</h4>
            <table class="table table-bordered" id="itemsTable">
                <thead>
                    <tr>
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
                            <select name="items[{{ $index }}][work_item_id]" class="form-select" required>
                                <option value="">{{ __('general.choose_item') }}</option>
                                @foreach($workItems as $workItem)
                                    <option value="{{ $workItem->id }}"
                                        {{ $item->work_item_id == $workItem->id ? 'selected' : '' }}>
                                        {{ $workItem->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        {{-- الوحدة تظهر تلقائي من workItem --}}
                        <td>
                            <input type="text" class="form-control"
                                   value="{{ $item->workItem->unit }}" disabled>
                        </td>

                        {{-- الكمية الافتراضية --}}
                        <td>
                            <input type="number" name="items[{{ $index }}][default_quantity]"
                                   class="form-control" value="{{ $item->default_quantity }}"
                                   step="0.01">
                        </td>

                        <td>
                            <button type="button" class="btn btn-danger btn-sm removeRow">{{ __('general.delete') }}</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="button" id="addRow" class="btn btn-secondary">{{ __('general.add_new_item') }}</button>
            <br><br>
            <button type="submit" class="btn btn-primary">{{ __('general.save_changes') }}</button>
        </form>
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
                        <select name="items[${rowCount}][work_item_id]" class="form-select" required>
                            ${options}
                        </select>
                    </td>
                    <td>
                        <input type="text" class="form-control" disabled>
                    </td>
                    <td>
                        <input type="number" name="items[${rowCount}][default_quantity]" class="form-control" step="0.01">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm removeRow">{{ __('general.delete') }}</button>
                    </td>
                </tr>
            `;
            table.insertAdjacentHTML('beforeend', row);
            rowCount++;
        });

        // حذف الصف
        document.addEventListener('click', function(e) {
            if(e.target.classList.contains('removeRow')) {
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
