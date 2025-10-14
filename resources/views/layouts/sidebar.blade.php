<div class="sidebar col-md-3 col-lg-2 d-md-block bg-light text-dark collapse" id="sidebarMenu">
    <div class="position-sticky pt-3">
        {{-- زر إغلاق الـ Sidebar --}}
        <div class="sidebar-header d-flex justify-content-between align-items-center px-3 pb-2 mb-2 border-bottom">
            <h6 class="mb-0 text-muted">{{ __('general.menu') }}</h6>
            <button type="button" class="btn btn-sm btn-outline-secondary sidebar-close-btn" 
                    onclick="toggleSidebar()" 
                    title="{{ __('general.toggle_sidebar') }}">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <ul class="nav flex-column">

            {{-- Dashboard Link --}}
            @can('dashboard-view')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="fas fa-home me-2"></i> {{ __('general.dashboard') }}
                    </a>
                </li>
            @endcan

            @can('projects-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('projects.*') ? 'active' : '' }}"
                        href="{{ route('projects.index') }}">
                        <i class="fas fa-project-diagram me-2"></i> {{ __('general.projects') }}
                    </a>
                </li>
            @endcan

            @can('dailyprogress-create')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('daily-progress.*') ? 'active' : '' }}"
                        href="{{ route('daily-progress.create') }}">
                        <i class="fas fa-calendar-day me-2"></i> {{ __('general.daily_progress') }}
                    </a>
                </li>
            @endcan
            @can('users-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('clients.*') ? 'active' : '' }}"
                        href="{{ route('clients.index') }}">
                        <i class="fas fa-users me-2"></i> {{ __('general.clients') }}
                    </a>
                </li>
            @endcan

            @can('employees-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                        href="{{ route('employees.index') }}">
                        <i class="fas fa-user-tie me-2"></i> {{ __('general.employees') }}
                    </a>
                </li>
            @endcan
            @can('categories-list')
            <li class="nav-item">
                <a href="{{ route('categories.index') }}"
                    class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i>
                    <span>{{ __('general.categories') }}</span>
                </a>
            </li>
            @endcan

            @can('items-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('work-items.*') ? 'active' : '' }}"
                        href="{{ route('work-items.index') }}">
                        <i class="fas fa-tasks me-2"></i> {{ __('general.work_items') }}
                    </a>
                </li>
            @endcan

            @can('project-templates-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('project-templates.*') ? 'active' : '' }}"
                        href="{{ route('project-templates.index') }}">
                        <i class="fas fa-file-alt  me-2"></i> {{ __('general.project_templates') }}
                    </a>
                </li>
            @endcan
            @can('project-types-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('project_types.*') ? 'active' : '' }}"
                        href="{{ route('project_types.index') }}">
                        <i class="fa-solid fa-diagram-next  me-2"></i> {{ __('general.project__type') }}
                    </a>
                </li>
            @endcan

            @can('activity-logs-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}"
                        href="{{ route('activity-logs.index') }}">
                        <i class="fas fa-history me-2"></i> {{ __('activity-logs.activity_logs_nav') }}
                    </a>
                </li>
            @endcan
            @can('recycle-bin-list')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('recycle-bin.*') ? 'active' : '' }}"
                        href="{{ route('recycle-bin.index') }}">
                        <i class="fas fa-trash-alt me-2"></i>{{ __('general.recycle_bin_title') }}
                    </a>
                </li>
            @endcan
            @can('backup-view')
                <li class="nav-item">
                    <a class="nav-link text-dark {{ request()->routeIs('export.page') ? 'active' : '' }}"
                        href="{{ route('export.page') }}">
                        <i class="fas fa-database me-2"></i> {{ __('general.backup') }}
                    </a>
                </li>
            @endcan



        </ul>
    </div>
</div>
