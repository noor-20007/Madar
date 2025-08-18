@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-3">إنشاء قالب مشروع</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>من فضلك راجعي الأخطاء التالية:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('project-templates.store') }}">
        @csrf

        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">نوع المشروع (اسم القالب)</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف (اختياري)</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <hr>
                <h6 class="mb-3">بنود القالب</h6>

                @include('project_templates._items_table')

            </div>
        </div>

        <button class="btn btn-success">حفظ القالب</button>
        <a href="{{ route('project-templates.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection

@push('scripts')
{{-- اسكريبتات من partial --}}
@endpush
