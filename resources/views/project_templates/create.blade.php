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
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white fw-bold rounded-top-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fa-solid fa-plus-circle me-2"></i>{{ __('general.create_project_template') }}</h5>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <strong><i class="fa-solid fa-triangle-exclamation me-1"></i>{{ __('general.please_review_errors') }}</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('project-templates.store') }}">
                @csrf

                {{-- اسم التيمبليت --}}
                <div class="card mb-4 border-0 shadow-sm rounded-3">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('general.project_type') }}</label>
                            <input type="text" name="name" class="form-control rounded-3" required value="{{ old('name') }}">
                        </div>

                        {{-- الوصف --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('general.description_optional') }}</label>
                            <textarea name="description" class="form-control rounded-3" rows="3">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- البنود --}}
                <div class="card mb-4 border-0 shadow-sm rounded-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center rounded-top-3">
                        <h6 class="mb-0 fw-bold">{{ __('general.template_items') }}</h6>
                        <button type="button" id="add-row" class="btn btn-sm btn-primary rounded-3">
                            <i class="fa-solid fa-plus me-1"></i> {{ __('general.add_item') }}
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-hover table-striped mb-0 align-middle text-center">
                            <thead class="table-secondary">
                                <tr>
                                    <th>{{ __('general.item') }}</th>
                                    <th>{{ __('general.default_quantity') }}</th>
                                    <th class="text-center">{{ __('general.action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="items-table">
                                @if(old('items'))
                                    @foreach(old('items') as $i => $item)
                                        <tr>
                                            <td>
                                                <select name="items[{{ $i }}][work_item_id]" class="form-select form-select-sm rounded-3" required>
                                                    <option value="">{{ __('general.choose_item') }}</option>
                                                    @foreach($workItems as $workItem)
                                                        <option value="{{ $workItem->id }}"
                                                            {{ $item['work_item_id'] == $workItem->id ? 'selected' : '' }}>
                                                            {{ $workItem->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="items[{{ $i }}][default_quantity]"
                                                    class="form-control form-control-sm rounded-3"
                                                    value="{{ $item['default_quantity'] ?? 1 }}" min="1">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-danger rounded-3 remove-row">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- أزرار --}}
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('project-templates.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                        <i class="fa-solid fa-arrow-left me-1"></i> {{ __('general.back') }}
                    </a>
                    <button class="btn btn-success rounded-3 px-4 shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> {{ __('general.save_template') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = {{ old('items') ? count(old('items')) : 0 }};

    document.getElementById('add-row').addEventListener('click', function () {
        let table = document.getElementById('items-table');
        let newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <select name="items[${rowIndex}][work_item_id]" class="form-select form-select-sm rounded-3" required>
                    <option value="">{{ __('general.choose_item') }}</option>
                    @foreach($workItems as $workItem)
                        <option value="{{ $workItem->id }}">{{ $workItem->name }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${rowIndex}][default_quantity]"
                    class="form-control form-control-sm rounded-3" value="1" min="1">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger rounded-3 remove-row">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        `;
        table.appendChild(newRow);
        rowIndex++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
        }
    });
});
</script>
@endpush
