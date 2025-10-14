@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
@endsection
@section('title', __('projects.list'))

@section('content')
    <div class="m-2 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0">{{ __('projects.list') }}</h5>

            <!-- زر عرض المسودات -->
            @can('projects-list')
                <a href="{{ route('projects.drafts') }}" class="btn btn-sm btn-outline-warning">
                    <i class="fas fa-file-alt me-1"></i>
                    {{ __('general.drafts') }}
                    @if (isset($draftsCount) && $draftsCount > 0)
                        <span class="badge bg-warning text-dark ms-1">{{ $draftsCount }}</span>
                    @endif
                </a>
            @endcan
        </div>
        @can('projects-create')
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('projects.new') }}
            </a>
        @endcan
    </div>

    <div class="card border-0 rounded-0">
        <div class="card-header border-0">
            <div class="table-responsive" style="overflow-x: auto;">
                <table id="myTable" class="table table-striped mb-0 w-100" style="min-width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('projects.name') }}</th>
                            <th>{{ __('projects.client') }}</th>
                            <th>{{ __('general.status') }}</th>
                            <th>{{ __('general.type_of_project') }}</th>
                            <th>{{ __('projects.start_date') }}</th>
                            <th>{{ __('projects.end_date') }}</th>
                            @canany(['projects-view', 'projects-edit', 'projects-progress', 'projects-delete'])
                                <th>{{ __('projects.actions') }}</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->client->name }}</td>
                                <td>
                                    @switch($project->status)
                                        @case('active')
                                            <span class="badge bg-success">{{ __('general.active') }}</span>
                                        @break

                                        @case('completed')
                                            <span class="badge bg-secondary">{{ __('general.completed') }}</span>
                                        @break

                                        @case('pending')
                                            <span class="badge bg-warning">{{ __('general.pending') }}</span>
                                        @break
                                    @endswitch
                                </td>
                                <td>
                                    {{ $project->type ? $project->type->name : __('general.not_specified') }}
                                </td>
                                <td>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') : '' }}
                                </td>
                                <td>
                                    {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d-m-Y') : __('general.in_progress') }}
                                </td>

                                @canany(abilities: ['projects-view', 'projects-edit', 'projects-progress',
                                    'projects-delete'])
                                    <td>
                                        @can('projects-view')
                                            <a href="{{ route('projects.dashboard', $project->id) }}"
                                                class="btn btn-icon-square-sm btn-primary" style='font-size:10px;'
                                                title="{{ __('general.view') }}">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endcan
                                        @can('projects-edit')
                                            <a href="{{ route('projects.edit', $project) }}"
                                                class="btn btn-icon-square-sm btn-success" style='font-size:10px;'
                                                title="{{ __('general.edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('projects-progress')
                                            <a href="{{ route('projects.progress', $project) }}"
                                                class="btn btn-icon-square-sm btn-info" style='font-size:10px;'
                                                title="{{ __('general.progress_report') }}">
                                                <i class="fas fa-chart-bar"></i>
                                            </a>
                                        @endcan
                                        @can('projects-gantt')
                                            <a href="{{ route('projects.gantt', $project) }}"
                                                class="btn btn-sm btn-outline-primary" title="{{ __('general.gantt_chart') }}">
                                                <i class="fas fa-chart-gantt"></i>
                                            </a>
                                        @endcan
                                        @can('projects-save-as-template')
                                            <button type="button" class="btn btn-icon-square-sm btn-outline-info save-as-template-btn"
                                                data-project-id="{{ $project->id }}"
                                                data-project-name="{{ $project->name }}"
                                                style='font-size:10px;'
                                                title="{{ __('general.save_as_template') }}">
                                                <i class="fas fa-layer-group"></i>
                                            </button>
                                        @endcan
                                        @can('projects-copy')
                                            <button type="button" class="btn btn-icon-square-sm btn-outline-secondary copy-project-btn"
                                                data-project-id="{{ $project->id }}"
                                                data-project-name="{{ $project->name }}"
                                                style='font-size:10px;'
                                                title="{{ __('general.copy_project') }}">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        @endcan
                                        @can('projects-delete')
                                            <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon-square-sm "
                                                    style='font-size:10px;'
                                                    onclick="return confirm('{{ __('projects.confirm_delete') }}')"
                                                    title="{{ __('general.delete') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                @endcanany
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Save as Template Modal -->
    <div class="modal fade" id="saveAsTemplateModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('general.save_as_template') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('general.template_name') }}</label>
                        <input type="text" class="form-control" id="modal_template_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('general.description') }}</label>
                        <textarea class="form-control" id="modal_template_description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="saveTemplateBtn">{{ __('general.save_template') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Copy Project Modal -->
    <div class="modal fade" id="copyProjectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('general.copy_project') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('general.project_name') }}</label>
                        <input type="text" class="form-control" id="copy_project_name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.cancel') }}</button>
                    <button type="button" class="btn btn-primary" id="copyProjectBtn">{{ __('general.copy_project') }}</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentProjectId = null;
            
            // Handle save as template button clicks
            document.querySelectorAll('.save-as-template-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentProjectId = this.getAttribute('data-project-id');
                    const projectName = this.getAttribute('data-project-name');
                    
                    // Pre-fill template name with project name
                    document.getElementById('modal_template_name').value = projectName + ' - Template';
                    
                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('saveAsTemplateModal'));
                    modal.show();
                });
            });
            
            // Handle copy project button clicks
            document.querySelectorAll('.copy-project-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentProjectId = this.getAttribute('data-project-id');
                    const projectName = this.getAttribute('data-project-name');
                    
                    // Pre-fill project name
                    document.getElementById('copy_project_name').value = projectName + ' - Copy';
                    
                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('copyProjectModal'));
                    modal.show();
                });
            });
            
            // Handle save template
            document.getElementById('saveTemplateBtn').addEventListener('click', function() {
                const templateName = document.getElementById('modal_template_name').value;
                const templateDescription = document.getElementById('modal_template_description').value;
                
                if (!templateName.trim()) {
                    alert('{{ __('general.template_name_required') }}');
                    return;
                }
                
                if (!currentProjectId) {
                    alert('{{ __('general.error_occurred') }}');
                    return;
                }
                
                // Create form data
                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('template_name', templateName);
                formData.append('template_description', templateDescription);
                
                // Show loading
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>{{ __('general.saving') }}...';
                this.disabled = true;
                
                // Send request
                fetch(`/projects/${currentProjectId}/save-as-template`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    alert('{{ __('general.template_created_successfully') }}');
                    
                    // Reset form
                    document.getElementById('modal_template_name').value = '';
                    document.getElementById('modal_template_description').value = '';
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('saveAsTemplateModal'));
                    modal.hide();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('{{ __('general.error_occurred') }}');
                })
                .finally(() => {
                    // Reset button
                    this.innerHTML = '{{ __('general.save_template') }}';
                    this.disabled = false;
                });
            });
            
            // Handle copy project
            document.getElementById('copyProjectBtn').addEventListener('click', function() {
                const projectName = document.getElementById('copy_project_name').value;
                
                if (!projectName.trim()) {
                    alert('{{ __('general.project_name_required') }}');
                    return;
                }
                
                if (!currentProjectId) {
                    alert('{{ __('general.error_occurred') }}');
                    return;
                }
                
                // Show loading
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>{{ __('general.copying') }}...';
                this.disabled = true;
                
                // Send request
                fetch(`/projects/${currentProjectId}/copy`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        name: projectName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message || '{{ __('general.project_copied_successfully') }}');
                        
                        // Reset form
                        document.getElementById('copy_project_name').value = '';
                        
                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('copyProjectModal'));
                        modal.hide();
                        
                        // Redirect to drafts page if provided
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                        } else {
                            window.location.reload();
                        }
                    } else {
                        alert(data.message || '{{ __('general.error_occurred') }}');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('{{ __('general.error_occurred') }}');
                })
                .finally(() => {
                    // Reset button
                    this.innerHTML = '{{ __('general.copy_project') }}';
                    this.disabled = false;
                });
            });
        });
    </script>
@endsection
