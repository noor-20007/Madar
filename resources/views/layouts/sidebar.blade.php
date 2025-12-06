<div class="sidebar col-md-3 col-lg-2 d-md-block collapse" id="sidebarMenu">
    <div class="position-sticky pt-3">
        
        <div class="sidebar-header d-flex justify-content-between align-items-center px-3 pb-2 mb-2 border-bottom">
            <h6 class="mb-0">{{ __('general.menu') }}</h6>
            <button type="button" class="btn btn-sm btn-outline-secondary sidebar-close-btn" 
                    onclick="toggleSidebar()" 
                    title="{{ __('general.toggle_sidebar') }}">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        
        <div class="sidebar-expand-btn text-center py-2" style="display: none;">
            <button type="button" class="btn btn-sm btn-primary" 
                    onclick="toggleSidebar()" 
                    title="{{ __('general.toggle_sidebar') }}">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <ul class="nav flex-column">

            
            @can('dashboard-view')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}" data-title="{{ __('general.dashboard') }}">
                        <i class="fas fa-home me-2"></i> <span>{{ __('general.dashboard') }}</span>
                    </a>
                </li>
            @endcan

            @can('projects-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}"
                        href="{{ route('projects.index') }}" data-title="{{ __('general.projects') }}">
                        <i class="fas fa-project-diagram me-2"></i> <span>{{ __('general.projects') }}</span>
                    </a>
                </li>
            @endcan

            @can('issues-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('issues.*') ? 'active' : '' }}"
                        href="{{ route('issues.index') }}" data-title="{{ __('general.issues_management') }}">
                        <i class="fas fa-bug me-2"></i> <span>{{ __('general.issues') }}</span>
                    </a>
                </li>
            @endcan

            @can('dailyprogress-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('daily-progress.index') ? 'active' : '' }}"
                        href="{{ route('daily-progress.index') }}" data-title="{{ __('general.daily_progress') }}">
                        <i class="fas fa-list-alt me-2"></i> <span>{{ __('general.daily_progress') }}</span>
                    </a>
                </li>
            @endcan

            @can('dailyprogress-create')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('daily-progress.create') ? 'active' : '' }}"
                        href="{{ route('daily-progress.create') }}" data-title="{{ __('general.create_daily_progress') }}">
                        <i class="fas fa-plus-circle me-2"></i> <span>{{ __('general.create_daily_progress') }}</span>
                    </a>
                </li>
            @endcan
            @can('users-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}"
                        href="{{ route('clients.index') }}" data-title="{{ __('general.clients') }}">
                        <i class="fas fa-users me-2"></i> <span>{{ __('general.clients') }}</span>
                    </a>
                </li>
            @endcan

            @can('employees-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                        href="{{ route('employees.index') }}" data-title="{{ __('general.employees') }}">
                        <i class="fas fa-user-tie me-2"></i> <span>{{ __('general.employees') }}</span>
                    </a>
                </li>
            @endcan
            @can('categories-list')
            <li class="nav-item">
                <a href="{{ route('categories.index') }}"
                    class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" data-title="{{ __('general.categories') }}">
                    <i class="fas fa-layer-group me-2"></i>
                    <span>{{ __('general.categories') }}</span>
                </a>
            </li>
            @endcan

            @can('items-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('work-items.*') ? 'active' : '' }}"
                        href="{{ route('work-items.index') }}" data-title="{{ __('general.work_items') }}">
                        <i class="fas fa-tasks me-2"></i> <span>{{ __('general.work_items') }}</span>
                    </a>
                </li>
            @endcan

            @can('item-statuses-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('item-statuses.*') ? 'active' : '' }}"
                        href="{{ route('item-statuses.index') }}" data-title="{{ __('general.item_statuses') }}">
                        <i class="fas fa-tags me-2"></i> <span>{{ __('general.item_statuses') }}</span>
                    </a>
                </li>
            @endcan

            @can('project-templates-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('project-templates.*') ? 'active' : '' }}"
                        href="{{ route('project-templates.index') }}" data-title="{{ __('general.project_templates') }}">
                        <i class="fas fa-file-alt  me-2"></i> <span>{{ __('general.project_templates') }}</span>
                    </a>
                </li>
            @endcan
            @can('project-types-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('project_types.*') ? 'active' : '' }}"
                        href="{{ route('project_types.index') }}" data-title="{{ __('general.project__type') }}">
                        <i class="fa-solid fa-diagram-next  me-2"></i> <span>{{ __('general.project__type') }}</span>
                    </a>
                </li>
            @endcan

            @can('activity-logs-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}"
                        href="{{ route('activity-logs.index') }}" data-title="{{ __('activity-logs.activity_logs_nav') }}">
                        <i class="fas fa-history me-2"></i> <span>{{ __('activity-logs.activity_logs_nav') }}</span>
                    </a>
                </li>
            @endcan
            @can('recycle-bin-list')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('recycle-bin.*') ? 'active' : '' }}"
                        href="{{ route('recycle-bin.index') }}" data-title="{{ __('general.recycle_bin_title') }}">
                        <i class="fas fa-trash-alt me-2"></i><span>{{ __('general.recycle_bin_title') }}</span>
                    </a>
                </li>
            @endcan
            @can('backup-create')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('backup.*') ? 'active' : '' }}"
                        href="{{ route('backup.index') }}" data-title="{{ __('general.backup_restore') }}">
                        <i class="fas fa-database me-2"></i> <span>{{ __('general.backup_restore') }}</span>
                    </a>
                </li>
            @endcan



        </ul>
    </div>
</div>
