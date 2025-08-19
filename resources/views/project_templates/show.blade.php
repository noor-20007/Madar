@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-3">{{ __('general.view_template') }}: {{ $project_template->name }}</h4>

        <div class="card mb-3">
            <div class="card-body">
                <p><strong>{{ __('general.description') }}:</strong> {{ $project_template->description ?: '—' }}</p>
                <hr>
                <h6>{{ __('general.template_items') }}</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('general.item_name') }}</th>
                            <th>{{ __('general.unit') }}</th>
                            <th>{{ __('general.default_quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project_template->items as $i => $item)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $item->workItem->name ?? '—' }}</td>
                                <td>{{ $item->workItem->unit ?? '—' }}</td>
                                <td>{{ $item->default_quantity ?? '—' }}</td>
                            </tr>
                        @endforeach
                        @if (!$project_template->items->count())
                            <tr>
                                <td colspan="4" class="text-center">{{ __('general.no_items') }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('project-templates.edit', $project_template) }}" class="btn btn-warning">{{ __('general.edit') }}</a>
        <a href="{{ route('project-templates.index') }}" class="btn btn-secondary">{{ __('general.back') }}</a>
    </div>
@endsection
