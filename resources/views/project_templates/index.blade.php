@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>قوالب المشاريع</h4>
            @can('project-templates-create')
                <a href="{{ route('project-templates.create') }}" class="btn btn-primary">+ قالب جديد</a>
            @endcan

        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>نوع المشروع (القالب)</th>
                            <th>عدد البنود</th>
                            <th>أُنشئ في</th>
                            @canany(['project-templates-edit', 'project-templates-delete' , 'project-templates-view'])
                            <th class="text-end">إجراءات</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $tpl)
                            <tr>
                                <td>{{ $tpl->id }}</td>
                                <td>{{ $tpl->name }}</td>
                                <td>{{ $tpl->items_count }}</td>
                                <td>{{ $tpl->created_at->format('Y-m-d') }}</td>
                            @canany(['project-templates-edit', 'project-templates-delete' , 'project-templates-view'])
                                <td class="text-end">
                                    @can('project-templates-view')
                                    <a class="btn btn-sm btn-secondary"
                                        href="{{ route('project-templates.show', $tpl) }}">عرض</a>
                                    @endcan
                                    @can('project-templates-edit')
                                    <a class="btn btn-sm btn-warning"
                                        href="{{ route('project-templates.edit', $tpl) }}">تعديل</a>
                                    @endcan
                                    @can('project-templates-delete')
                                    <form action="{{ route('project-templates.destroy', $tpl) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('هل أنتِ متأكدة من الحذف؟ سيتم حذف البنود أيضًا');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @endcanany
                        @empty
                            <tr>
                                <td colspan="5" class="text-center p-4">لا توجد قوالب حتى الآن.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $templates->links() }}
        </div>
    </div>
@endsection
