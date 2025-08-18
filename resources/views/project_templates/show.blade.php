@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-3">عرض القالب: {{ $project_template->name }}</h4>

        <div class="card mb-3">
            <div class="card-body">
                <p><strong>الوصف:</strong> {{ $project_template->description ?: '—' }}</p>
                <hr>
                <h6>بنود القالب</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم البند</th>
                            <th>الوحدة</th>
                            <th>كمية افتراضيّة</th>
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
                                <td colspan="4" class="text-center">لا توجد بنود.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('project-templates.edit', $project_template) }}" class="btn btn-warning">تعديل</a>
        <a href="{{ route('project-templates.index') }}" class="btn btn-secondary">رجوع</a>
    </div>
@endsection
