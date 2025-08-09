@extends('layouts.app')

@section('title', __('general.daily_progress'))

@section('content')
<div class="container">
    <h2>جميع النماذج اليومية</h2>

    @if ($dailyForms->count())
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>التاريخ</th>
                    <th>اسم المشروع</th>
                    <th>عدد البنود المُسجّلة</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dailyForms as $form)
                    <tr>
                        <td>{{ $form->date }}</td>
                        <td>{{ $form->project->name }}</td>
                        <td>{{ $form->items->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>لا توجد نماذج يومية حتى الآن.</p>
    @endif
</div>
@endsection
