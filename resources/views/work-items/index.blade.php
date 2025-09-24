@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('general.work_items') }}</li>
@endsection
@section('title', __('general.work_items'))

@section('content')
    @php
        $itemsData = $workItems->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'unit' => $item->unit,
                'total_quantity' => $item->total_quantity ?? 0,
                'daily_quantity' => $item->expected_quantity_per_day ?? 0,
                'duration' => $item->duration ?? 0,
                'shift' => $item->shift ?? 'morning',
                'status' => $item->status ?? 'not_started',
                'progress' => $item->progress ?? 0,
                'predecessor' => $item->predecessor ? $item->predecessor->name : null,
                'start_date' => $item->start_date ?? now()->format('Y-m-d'),
                'end_date' =>
                    $item->end_date ??
                    now()
                        ->addDays($item->duration ?? 0)
                        ->format('Y-m-d'),
                'description' => $item->description,
            ];
        });
    @endphp

    <style>
        :root {
            --primary-color: #2c7be5;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --card-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.08);
        }

        .view-toggle {
            background: #f8f9fa;
            border-radius: 0.5rem;
            padding: 0.25rem;
            display: inline-flex;
        }

        .view-toggle button {
            border: none;
            background: transparent;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .view-toggle button.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 2px 4px rgba(44, 123, 229, 0.3);
        }

        .gantt-container {
            background: white;
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .table-container {
            background: white;
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-not-started {
            background: #f8f9fa;
            color: #6c757d;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-in-progress {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .progress-bar-container {
            height: 0.5rem;
            background: #e9ecef;
            border-radius: 0.25rem;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
            transition: width 0.3s ease;
        }

        .action-btn {
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            border: 1px solid #dee2e6;
            background: white;
            color: #6c757d;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
        }

        .action-btn:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
            color: #495057;
            text-decoration: none;
        }

        .btn-edit:hover {
            border-color: #ffc107;
            color: #ffc107;
        }

        .btn-delete:hover {
            border-color: #dc3545;
            color: #dc3545;
        }

        .btn-view:hover {
            border-color: #17a2b8;
            color: #17a2b8;
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        .filters-panel {
            background: #f8f9fa;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .export-dropdown {
            position: relative;
            display: inline-block;
        }

        .export-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            z-index: 1000;
            min-width: 200px;
            display: none;
        }

        .export-menu.show {
            display: block;
        }

        .export-menu a {
            display: block;
            padding: 0.75rem 1rem;
            color: #495057;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .export-menu a:hover {
            background: #f8f9fa;
        }
    </style>

    <div class="container-fluid">
        {{-- Header Section --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0 text-dark fw-bold">{{ __('general.work_items') }}</h2>
                <p class="text-muted mb-0">{{ __('general.manage_work_items_description') }}</p>
            </div>

            <div class="d-flex gap-3 align-items-center">



                @can('items-create')
                <a href="{{ route('work-items.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> {{ __('general.add_new') }}
                </a>
                @endcan

            </div>
        </div>



        {{-- Table View --}}
        <div id="tableView" class="table-container">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>{{ __('general.item_name') }}</th>
                            <th>{{ __('general.unit') }}</th>
                            <th>{{ __('general.total_quantity') }}</th>
                            <th>{{ __('general.daily_quantity') }}</th>
                            {{-- <th>{{ __('general.duration') }}</th> --}}
                            <th>{{ __('general.shift') }}</th>
                            <th>{{ __('general.predecessor') }}</th>
                            @canany(['items-edit', 'items-delete'])
                            <th>{{ __('general.actions') }}</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody id="itemsTableBody">
                        @foreach ($workItems as $item)
                            <tr class="item-row" data-status="{{ $item->status ?? 'not_started' }}"
                                data-shift="{{ $item->shift ?? 'morning' }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-tasks text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $item->name }}</div>
                                            @if ($item->description)
                                                <small class="text-muted">{{ Str::limit($item->description, 50) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $item->unit }}</span>
                                </td>
                                <td>
                                    <strong>{{ number_format($item->total_quantity ?? 0, 2) }}</strong>
                                </td>
                                <td>
                                    {{ number_format($item->expected_quantity_per_day ?? 0, 2) }}
                                </td>
                                {{-- <td>
                                    {{-- <span class="badge bg-info">{{ $item->duration ?? 0 }} يوم</span> 
                                </td> --}}
                                <td>
                                    @php
                                        $shiftLabels = [
                                            'morning' => 'صباحية',
                                            'evening' => 'مسائية',
                                            'night' => 'ليلية',
                                        ];
                                        $shiftColors = [
                                            'morning' => 'warning',
                                            'evening' => 'info',
                                            'night' => 'dark',
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $shiftColors[$item->shift ?? 'morning'] }}">
                                        {{ $shiftLabels[$item->shift ?? 'morning'] }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->predecessor)
                                        <small class="text-muted">{{ $item->predecessor->name }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>



                                @canany(['items-edit', 'items-delete'])
                                <td>
                                    <div class="d-flex gap-1">
                                    @can('items-edit')
                                        <a href="{{ route('work-items.edit', $item->id) }}" class="action-btn btn-edit"
                                            title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                    @endcan
                                    @can('items-delete')
                                        <form action="{{ route('work-items.destroy', $item->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn btn-delete" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                    </div>
                                </td>
                                @endcanany
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($workItems->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">لا توجد عناصر عمل</h5>
                    <p class="text-muted">ابدأ بإضافة عنصر عمل جديد</p>
                    <a href="{{ route('work-items.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> إضافة عنصر جديد
                    </a>
                </div>
            @endif
        </div>

        {{-- Gantt View --}}
        <div id="ganttView" class="gantt-container" style="display: none;">
            <div id="ganttChart"></div>
        </div>
    </div>

    <script>
        let currentView = 'table';
        let allItems = @json($itemsData);

        function switchView(view) {
            const buttons = document.querySelectorAll('.view-toggle button');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            if (view === 'table') {
                document.getElementById('tableView').style.display = 'block';
                document.getElementById('ganttView').style.display = 'none';
                currentView = 'table';
            } else {
                document.getElementById('tableView').style.display = 'none';
                document.getElementById('ganttView').style.display = 'block';
                currentView = 'gantt';
                loadGanttChart();
            }
        }

        function loadGanttChart() {
            // Here you would initialize the Gantt chart
            // For now, we'll show a placeholder
            const ganttContainer = document.getElementById('ganttChart');
            ganttContainer.innerHTML = `
                <div class="p-5 text-center">
                    <i class="fas fa-chart-gantt fa-4x text-primary mb-3"></i>
                    <h4 class="text-primary">مخطط جانت</h4>
                    <p class="text-muted">سيتم عرض مخطط جانت التفاعلي هنا</p>
                    <div class="row mt-4">
                        <div class="col-md-8 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">معاينة البيانات:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>العنصر</th>
                                                    <th>المدة</th>
                                                    <th>التقدم</th>
                                                    <th>الحالة</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${allItems.slice(0, 5).map(item => `
                                                                    <tr>
                                                                        <td>${item.name}</td>
                                                                        <td>${item.duration} أيام</td>
                                                                        <td>
                                                                            <div class="progress" style="height: 4px;">
                                                                                <div class="progress-bar bg-success" style="width: ${item.progress}%"></div>
                                                                            </div>
                                                                            ${item.progress}%
                                                                        </td>
                                                                        <td>
                                                                            <span class="badge bg-${getStatusColor(item.status)}">
                                                                                ${getStatusLabel(item.status)}
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        function getStatusColor(status) {
            const colors = {
                'not_started': 'secondary',
                'pending': 'warning',
                'in_progress': 'primary',
                'completed': 'success'
            };
            return colors[status] || 'secondary';
        }

        function getStatusLabel(status) {
            const labels = {
                'not_started': 'لم تبدأ',
                'pending': 'معلقة',
                'in_progress': 'قيد التنفيذ',
                'completed': 'مكتملة'
            };
            return labels[status] || 'لم تبدأ';
        }

        function toggleExportMenu() {
            const menu = document.getElementById('exportMenu');
            menu.classList.toggle('show');
        }

        // Close export menu when clicking outside
        document.addEventListener('click', function(event) {
            const exportDropdown = document.querySelector('.export-dropdown');
            if (!exportDropdown.contains(event.target)) {
                document.getElementById('exportMenu').classList.remove('show');
            }
        });

        function exportData(format) {
            // Implementation would depend on your backend
            console.log(`Exporting data in ${format} format`);
            document.getElementById('exportMenu').classList.remove('show');

            // Show success message
            showNotification(`تم تصدير البيانات بتنسيق ${format.toUpperCase()}`, 'success');
        }

        function filterItems() {
            const statusFilter = document.getElementById('statusFilter').value;
            const shiftFilter = document.getElementById('shiftFilter').value;
            const searchInput = document.getElementById('searchInput').value.toLowerCase();

            const rows = document.querySelectorAll('.item-row');

            rows.forEach(row => {
                const status = row.dataset.status;
                const shift = row.dataset.shift;
                const text = row.textContent.toLowerCase();

                let show = true;

                if (statusFilter && status !== statusFilter) show = false;
                if (shiftFilter && shift !== shiftFilter) show = false;
                if (searchInput && !text.includes(searchInput)) show = false;

                row.style.display = show ? '' : 'none';
            });
        }

        function resetFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('shiftFilter').value = '';
            document.getElementById('searchInput').value = '';
            filterItems();
        }

        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 3000);
        }
    </script>
@endsection
