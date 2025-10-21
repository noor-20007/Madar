@extends('layouts.app')

@section('title', __('general.edit_project'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('projects.index') }}" class="text-decoration-none">
            {{ __('general.projects') }}
        </a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('general.edit_project') }}
    </li>
@endsection

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        {{ __('general.edit_project') }}: {{ $project->name }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Container --}}
    <form action="{{ route('projects.update', $project) }}" 
          method="POST" 
          id="projectForm" 
          novalidate>
        @csrf
        @method('PUT')
        
        @include('projects.form.index')
    </form>
</div>
@endsection

@push('styles')
<style>
    /* Minimal custom styles - relying on Bootstrap */
    .drag-handle {
        cursor: move;
    }
    
    .drag-handle:hover {
        color: #0d6efd !important;
    }

    .sortable-chosen {
        background-color: #e7f3ff;
    }

    .sortable-ghost {
        opacity: 0.4;
    }

    /* Grouped View Styles */
    .category-group {
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .category-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1rem 1.25rem;
        cursor: pointer;
        user-select: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .category-header:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .category-header.collapsed {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    }

    .category-title {
        font-weight: 600;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .category-icon {
        font-size: 1.3rem;
    }

    .category-stats {
        display: flex;
        gap: 1.5rem;
        font-size: 0.9rem;
        opacity: 0.95;
    }

    .category-stat {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .category-toggle {
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }

    .category-toggle.collapsed {
        transform: rotate(-90deg);
    }

    .category-body {
        background: white;
        transition: all 0.3s ease;
    }

    .category-body.collapsed {
        display: none;
    }

    .category-items-table {
        margin: 0;
    }

    .category-items-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Color themes for different categories */
    .category-header[data-category="كهرباء"],
    .category-header[data-category="electrical"] {
        background: linear-gradient(135deg, #FFB020 0%, #FF8C00 100%);
    }

    .category-header[data-category="سباكة"],
    .category-header[data-category="plumbing"] {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
    }

    .category-header[data-category="نجارة"],
    .category-header[data-category="carpentry"] {
        background: linear-gradient(135deg, #8B4513 0%, #654321 100%);
    }

    .category-header[data-category="دهانات"],
    .category-header[data-category="painting"] {
        background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
    }

    .category-header[data-category="uncategorized"] {
        background: linear-gradient(135deg, #9E9E9E 0%, #757575 100%);
    }

    /* Empty state in grouped view */
    .category-empty-state {
        padding: 2rem;
        text-align: center;
        color: #6c757d;
        font-style: italic;
    }
</style>
@endpush
