@extends('layouts.app')

@section('title', __('general.edit_project'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">{{ __('general.edit_project') }}: {{ $project->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            @include('projects._form')
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save_changes') }}
                </button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection