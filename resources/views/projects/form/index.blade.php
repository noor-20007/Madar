{{-- 
    Project Form - Main Index
    This file includes all form components in a clean, organized way
--}}

{{-- CSRF Token --}}
@if(!isset($csrfIncluded))
    @csrf
@endif

{{-- Pass data to JavaScript --}}
@php
    $project = $project ?? null;
    $projectItems = $projectItems ?? [];
    $workItems = $workItems ?? [];
    $templates = $templates ?? collect([]);
    $clients = $clients ?? collect([]);
    $employees = $employees ?? collect([]);
    $projectTypes = $projectTypes ?? collect([]);
@endphp

<script>
    window.projectFormData = {
        workItems: @json($workItems),
        project: @json($project),
        projectItems: @json($projectItems)
    };
</script>

{{-- Include Form Components --}}
<div class="container-fluid">
    {{-- Basic Information --}}
    @include('projects.form.basic-info')

    {{-- Work Schedule --}}
    @include('projects.form.work-schedule')

    {{-- Templates Selection --}}
    @include('projects.form.templates')

    {{-- Items Search --}}
    @include('projects.form.items-search')

    {{-- Items Table --}}
    @include('projects.form.items-table')

    {{-- Location & Employees --}}
    @include('projects.form.location-employees')

    {{-- Form Actions --}}
    @include('projects.form.form-actions')
</div>

{{-- Include Sortable.js for drag & drop --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

{{-- Include Project Form JavaScript --}}
<script src="{{ asset('js/project-form.js') }}"></script>

