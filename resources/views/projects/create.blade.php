@extends('layouts.app')

@section('title', __('projects.create'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">{{ __('projects.create') }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            @include('projects._form', ['workItems' => $workItems])
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save') }}
                </button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection