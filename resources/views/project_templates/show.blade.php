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
                {{ __('general.view_template') }}: {{ $project_template->name }}
            </h4>
            <div>
                <a href="{{ route('project-templates.edit', $project_template) }}" class="btn btn-sm btn-warning me-2">
                    <i class="bi bi-pencil-square"></i> {{ __('general.edit') }}
                </a>
                <a href="{{ route('project-templates.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left"></i> {{ __('general.back') }}
                </a>
            </div>
        </div>

        <!-- الكارد الرئيسي -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <!-- الوصف -->
                <p class="mb-3">
                    <strong class="text-dark">{{ __('general.description') }}:</strong>
                    <span class="text-muted">{{ $project_template->description ?: '—' }}</span>
                </p>

                <hr>

                <!-- العناصر -->
                <h6 class="fw-semibold mb-3 text-secondary">{{ __('general.template_items') }}</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ __('general.item_name') }}</th>
                                <th>{{ __('general.unit') }}</th>
                                <th>{{ __('general.default_quantity') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($project_template->items as $i => $item)
                                <tr>
                                    <td class="fw-semibold">{{ $i + 1 }}</td>
                                    <td>{{ $item->workItem->name ?? '—' }}</td>
                                    <td>{{ $item->workItem->unit ?? '—' }}</td>
                                    <td>{{ $item->default_quantity ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        {{ __('general.no_items') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
