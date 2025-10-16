@extends('layouts.app')

@section('title', __('general.gantt_chart') . ' - ' . $project->name)

@section('content')
    <style>
        .gantt-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 2rem 0;
        }

        .gantt-header {
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            color: white;
            padding: 2rem;
        }

        .gantt-chart {
            padding: 0;
            overflow-x: auto;
            background: #f8fafc;
        }

        .timeline-header {
            background: #e2e8f0;
            border-bottom: 2px solid #cbd5e1;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .timeline-dates {
            display: flex;
            min-width: 100%;
        }

        .date-column {
            min-width: 40px;
            padding: 0.5rem;
            text-align: center;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            border-right: 1px solid #d1d5db;
        }

        .gantt-row {
            display: flex;
            align-items: center;
            min-height: 60px;
            border-bottom: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .gantt-row:hover {
            background: #f1f5f9;
        }

        .task-info {
            width: 320px;
            padding: 1rem;
            background: white;
            border-right: 2px solid #e5e7eb;
            position: sticky;
            left: 0;
            z-index: 50;
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.05);
        }

        .task-name {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .task-details {
            font-size: 0.75rem;
            color: #64748b;
        }

        .timeline-content {
            display: flex;
            position: relative;
            flex: 1;
        }

        .task-bar {
            height: 30px;
            border-radius: 15px;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .task-bar:hover {
            transform: translateY(-50%) scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .task-bar.pending {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
        }

        .task-bar.active {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .task-bar.completed {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .task-bar.critical {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: 2px solid #fee2e2;
        }

        .task-bar.delayed {
            background: linear-gradient(135deg, #f97316, #ea580c);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }

            100% {
                opacity: 1;
            }
        }

        .progress-overlay {
            height: 100%;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.8), rgba(5, 150, 105, 0.8));
            border-radius: inherit;
            transition: width 0.5s ease;
            position: relative;
        }

        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 0.7rem;
            font-weight: 600;
            color: white;
            z-index: 10;
        }

        .today-line {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #ef4444;
            z-index: 75;
            box-shadow: 0 0 4px rgba(239, 68, 68, 0.5);
        }

        .today-marker {
            position: absolute;
            top: -10px;
            left: -8px;
            width: 18px;
            height: 18px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: #64748b;
            font-size: 0.9rem;
        }

        .btn-modern {
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }

        .legend {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin: 1rem 0;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }

        .gantt-controls {
            background: #f8fafc;
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .view-controls,
        .zoom-controls {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .view-btn,
        .zoom-btn {
            padding: 0.5rem 1rem;
            border: 1px solid #d1d5db;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-btn.active,
        .zoom-btn.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .filter-controls {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            width: 200px;
        }

        .search-box i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        .dependency-line {
            position: absolute;
            height: 2px;
            background: #6b7280;
            pointer-events: none;
            z-index: 40;
        }

        .dependency-arrow {
            position: absolute;
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid #6b7280;
        }

        .advanced-tooltip {
            position: absolute;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 0.8rem;
            z-index: 200;
            pointer-events: none;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .export-dropdown {
            position: relative;
            display: inline-block;
        }

        .export-menu {
            display: none;
            position: absolute;
            background: white;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            z-index: 100;
            top: 100%;
            right: 0;
            margin-top: 0.5rem;
        }

        .export-dropdown:hover .export-menu {
            display: block;
        }

        .export-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.3s ease;
        }

        .export-item:last-child {
            border-bottom: none;
        }

        .export-item:hover {
            background: #f8fafc;
        }

        .task-dragging {
            opacity: 0.8;
            transform: scale(1.02);
            z-index: 100;
        }

        .date-column.weekend {
            background-color: #fef2f2;
        }

        .date-column.today {
            background-color: #dbeafe;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .task-info {
                width: 280px;
            }

            .stats-card {
                margin-bottom: 1rem;
            }

            .gantt-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-controls {
                justify-content: center;
            }
        }
    </style>

    <div class="container-fluid">
        <div class="gantt-container">
            <div class="gantt-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2><i class="fas fa-chart-gantt me-3"></i>{{ __('general.gantt_chart') }} - {{ $project->name }}
                        </h2>
                        <p class="mb-0 opacity-75">{{ __('general.interactive_timeline_view') }}</p>
                    </div>
                    <div>
                        <a href="{{ route('projects.index') }}" class="btn btn-light btn-modern">
                            <i class="fas fa-arrow-left me-2"></i>{{ __('general.back_to_projects') }}
                        </a>
                        <a href="{{ route('daily-progress.create') }}?project_id={{ $project->id }}"
                            class="btn btn-success btn-modern ms-2">
                            <i class="fas fa-plus me-2"></i>{{ __('general.add_progress') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- معلومات المشروع -->
            <div class="container my-4">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted">{{ __('general.client') }}</h6>
                                <h5>{{ $project->client->name }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted">{{ __('general.project_status') }}</h6>
                                <h5>
                                    <span
                                        class="badge bg-{{ $project->status === 'active' ? 'success' : ($project->status === 'pending' ? 'warning' : 'primary') }}">
                                        {{ __('general.status_' . $project->status) }}
                                    </span>
                                </h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted">{{ __('general.working_zone') }}</h6>
                                <h5>{{ $project->working_zone }}</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- إحصائيات -->
                <div class="row" id="statsContainer">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="stats-number text-primary" id="totalTasks">0</div>
                            <div class="stats-label">{{ __('general.total_tasks') }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="stats-number text-success" id="completedTasks">0</div>
                            <div class="stats-label">{{ __('general.completed') }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="stats-number text-info" id="activeTasks">0</div>
                            <div class="stats-label">{{ __('general.in_progress') }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="stats-number text-warning" id="pendingTasks">0</div>
                            <div class="stats-label">{{ __('general.pending') }}</div>
                        </div>
                    </div>
                </div>

                <!-- عناصر التحكم -->
                <div class="gantt-controls">
                    <div class="view-controls">
                        <span class="me-2">{{ __('general.view') }}:</span>
                        <button class="view-btn active" data-view="daily">{{ __('general.daily') }}</button>
                        <button class="view-btn" data-view="weekly">{{ __('general.weekly') }}</button>
                        <button class="view-btn" data-view="monthly">{{ __('general.monthly') }}</button>
                    </div>

                    <div class="zoom-controls">
                        <span class="me-2">{{ __('general.zoom') }}:</span>
                        <button class="zoom-btn" data-zoom="out"><i class="fas fa-search-minus"></i></button>
                        <button class="zoom-btn active" data-zoom="reset">{{ __('general.reset') }}</button>
                        <button class="zoom-btn" data-zoom="in"><i class="fas fa-search-plus"></i></button>
                    </div>

                    <div class="filter-controls">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="taskSearch" placeholder="Search by name, category, unit, notes...">
                        </div>
                        <select class="form-select" id="statusFilter" style="width: 150px;">
                            <option value="all">{{ __('general.all_statuses') }}</option>
                            <option value="pending">{{ __('general.pending') }}</option>
                            <option value="active">{{ __('general.in_progress') }}</option>
                            <option value="completed">{{ __('general.completed') }}</option>
                            <option value="delayed">Delayed Items</option>
                            <option value="early">Early Items</option>
                        </select>
                        <input type="date" id="dateFrom" class="form-control" style="width: 150px;" placeholder="From Date">
                        <input type="date" id="dateTo" class="form-control" style="width: 150px;" placeholder="To Date">
                        <button class="btn btn-primary btn-sm" id="applyFilter">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                        <button class="btn btn-secondary btn-sm" id="resetFilter">
                            <i class="fas fa-undo me-1"></i>Reset
                        </button>
                    </div>
                </div>

                <!-- مفتاح الألوان -->
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #fbbf24, #f59e0b);"></div>
                        <span>{{ __('general.pending') }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);"></div>
                        <span>{{ __('general.in_progress') }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #10b981, #059669);"></div>
                        <span>{{ __('general.completed') }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #ef4444, #dc2626);"></div>
                        <span>{{ __('general.critical') }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #f97316, #ea580c);"></div>
                        <span>{{ __('general.delayed') }}</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color bg-danger"></div>
                        <span>{{ __('general.today_line') }}</span>
                    </div>
                </div>

                <!-- أزرار العمل -->
                <div class="text-center mb-4">
                    <button class="btn btn-primary-modern btn-modern me-2" onclick="refreshChart()">
                        <i class="fas fa-sync-alt me-2"></i>{{ __('general.refresh_chart') }}
                    </button>

                </div>
            </div>

            <!-- مخطط جانت -->
            <div class="gantt-chart">
                <!-- رأس الجدول الزمني -->
                <div class="timeline-header">
                    <div class="d-flex">
                        <div class="task-info">
                            <strong>{{ __('general.tasks') }}</strong>
                        </div>
                        <div class="timeline-dates flex-grow-1" id="dateHeader">
                            <!-- التواريخ تتولد بواسطة JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- صفوف جانت -->
                <div id="ganttRows">
                    <!-- الصفوف تتولد بواسطة JavaScript -->
                </div>

                <!-- خطوط التبعيات -->
                <div id="dependencyLines">
                    <!-- خطوط التبعيات تتولد بواسطة JavaScript -->
                </div>

                <!-- خط اليوم -->
                <div class="today-line" id="todayLine" style="display: none;">
                    <div class="today-marker"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة تفاصيل المهمة -->
    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="taskModalTitle">{{ __('general.task_details') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="taskModalBody">
                    <!-- محتوى المودال -->
                </div>
                <div class="modal-footer">
                    <a href="#" id="addProgressBtn" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>{{ __('general.add_progress') }}
                    </a>
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('general.close') }}</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let projectData = null;
            let dateColumns = [];
            let filteredTasks = [];
            const msPerDay = 24 * 60 * 60 * 1000;

            // إعدادات العرض
            let currentView = 'daily';
            let currentZoom = 1;
            const zoomLevels = {
                daily: [0.5, 0.75, 1, 1.5, 2],
                weekly: [0.5, 0.75, 1, 1.25, 1.5],
                monthly: [0.5, 0.75, 1, 1.25, 1.5]
            };

            // تهيئة عناصر التحكم
            initializeControls();

            // جلب بيانات المشروع
            async function loadProjectData() {
                try {
                    const response = await fetch(`{{ route('projects.gantt.data', $project->id) }}`);
                    projectData = await response.json();
                    filteredTasks = [...projectData.tasks];
                    initializeGanttChart();
                } catch (error) {
                    console.error('Error loading project data:', error);
                    showToast('{{ __('general.error_loading_data') }}', 'error');
                }
            }

            function initializeControls() {
                // أزرار عرض البيانات
                document.querySelectorAll('.view-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        document.querySelectorAll('.view-btn').forEach(b => b.classList.remove(
                            'active'));
                        this.classList.add('active');
                        currentView = this.dataset.view;
                        initializeGanttChart();
                    });
                });

                // أزرار التكبير والتصغير
                document.querySelectorAll('.zoom-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const zoomAction = this.dataset.zoom;
                        if (zoomAction === 'reset') {
                            currentZoom = 1;
                        } else if (zoomAction === 'in') {
                            currentZoom = Math.min(2, currentZoom + 0.25);
                        } else if (zoomAction === 'out') {
                            currentZoom = Math.max(0.5, currentZoom - 0.25);
                        }

                        document.querySelectorAll('.zoom-btn').forEach(b => b.classList.remove(
                            'active'));
                        this.classList.add('active');
                        applyZoom();
                    });
                });

                // البحث والتصفية
                document.getElementById('taskSearch').addEventListener('input', filterTasks);
                document.getElementById('statusFilter').addEventListener('change', filterTasks);
                document.getElementById('dateFrom').addEventListener('change', filterTasks);
                document.getElementById('dateTo').addEventListener('change', filterTasks);
                document.getElementById('applyFilter').addEventListener('click', filterTasks);
                document.getElementById('resetFilter').addEventListener('click', resetFilters);
            }

            function filterTasks() {
                const searchTerm = document.getElementById('taskSearch').value.toLowerCase();
                const statusFilter = document.getElementById('statusFilter').value;
                const dateFrom = document.getElementById('dateFrom').value;
                const dateTo = document.getElementById('dateTo').value;

                filteredTasks = projectData.tasks.filter(task => {
                    const matchesSearch = task.name.toLowerCase().includes(searchTerm) ||
                        (task.description && task.description.toLowerCase().includes(searchTerm)) ||
                        (task.work_item && task.work_item.category && task.work_item.category.toLowerCase().includes(searchTerm)) ||
                        (task.unit && task.unit.toLowerCase().includes(searchTerm)) ||
                        (task.work_item && task.work_item.notes && task.work_item.notes.toLowerCase().includes(searchTerm));
                    
                    let matchesStatus = true;
                    if (statusFilter === 'delayed') {
                        // Delayed items: items that passed their end date and are not completed
                        const today = new Date();
                        const taskEndDate = new Date(task.end_date);
                        matchesStatus = taskEndDate < today && task.status !== 'completed';
                    } else if (statusFilter === 'early') {
                        // Early items: completed items that finished before their end date
                        const taskEndDate = new Date(task.end_date);
                        const today = new Date();
                        matchesStatus = task.status === 'completed' && today < taskEndDate;
                    } else if (statusFilter !== 'all') {
                        matchesStatus = task.status === statusFilter;
                    }

                    // Date range filtering
                    let matchesDateRange = true;
                    if (dateFrom || dateTo) {
                        const taskStartDate = new Date(task.start_date);
                        const taskEndDate = new Date(task.end_date);
                        
                        if (dateFrom) {
                            const fromDate = new Date(dateFrom);
                            matchesDateRange = matchesDateRange && (taskStartDate >= fromDate || taskEndDate >= fromDate);
                        }
                        
                        if (dateTo) {
                            const toDate = new Date(dateTo);
                            matchesDateRange = matchesDateRange && (taskStartDate <= toDate || taskEndDate <= toDate);
                        }
                    }

                    return matchesSearch && matchesStatus && matchesDateRange;
                });

                renderTaskRows();
                updateStats();
            }

            function resetFilters() {
                document.getElementById('taskSearch').value = '';
                document.getElementById('statusFilter').value = 'all';
                document.getElementById('dateFrom').value = '';
                document.getElementById('dateTo').value = '';
                filterTasks();
            }

            function initializeGanttChart() {
                if (!projectData || !projectData.tasks) return;

                updateStats();
                generateDateColumns();
                renderDateHeader();
                renderTaskRows();
                positionTodayLine();
                renderDependencies();
            }

            function updateStats() {
                const tasks = filteredTasks;
                const totalTasks = tasks.length;
                const completedTasks = tasks.filter(t => t.status === 'completed').length;
                const activeTasks = tasks.filter(t => t.status === 'active').length;
                const pendingTasks = tasks.filter(t => t.status === 'pending').length;

                document.getElementById('totalTasks').textContent = totalTasks;
                document.getElementById('completedTasks').textContent = completedTasks;
                document.getElementById('activeTasks').textContent = activeTasks;
                document.getElementById('pendingTasks').textContent = pendingTasks;
            }

            function generateDateColumns() {
                if (!projectData || !projectData.tasks.length) return;

                const tasks = filteredTasks.length ? filteredTasks : projectData.tasks;
                const startDate = new Date(Math.min(...tasks.map(t => new Date(t.start_date))));
                const endDate = new Date(Math.max(...tasks.map(t => new Date(t.end_date))));

                dateColumns = [];
                const currentDate = new Date(startDate);

                while (currentDate <= endDate) {
                    dateColumns.push(new Date(currentDate));
                    currentDate.setDate(currentDate.getDate() + 1);
                }
            }

            function renderDateHeader() {
                const dateHeader = document.getElementById('dateHeader');
                dateHeader.innerHTML = '';

                const columnWidth = 40 * currentZoom;

                dateColumns.forEach((date, index) => {
                    const dateDiv = document.createElement('div');
                    dateDiv.className = 'date-column';
                    dateDiv.style.minWidth = `${columnWidth}px`;
                    dateDiv.textContent = date.getDate();

                    // تمييز عطلات نهاية الأسبوع
                    if (date.getDay() === 5 || date.getDay() === 6) { // الجمعة والسبت
                        dateDiv.classList.add('weekend');
                    }

                    // تمييز اليوم الحالي
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    if (date.getTime() === today.getTime()) {
                        dateDiv.classList.add('today');
                    }

                    if (date.getDate() === 1 || index === 0) {
                        dateDiv.style.borderLeft = '2px solid #3b82f6';
                        dateDiv.innerHTML =
                            `<div style="font-size: 0.7rem; color: #3b82f6; margin-bottom: 2px;">${date.toLocaleDateString('en', {month: 'short'})}</div>${date.getDate()}`;
                    }

                    dateHeader.appendChild(dateDiv);
                });
            }

            function applyZoom() {
                const dateColumns = document.querySelectorAll('.date-column');
                const columnWidth = 40 * currentZoom;

                dateColumns.forEach(col => {
                    col.style.minWidth = `${columnWidth}px`;
                });

                renderTaskRows();
                positionTodayLine();
                renderDependencies();
            }

            function renderTaskRows() {
                const ganttRows = document.getElementById('ganttRows');
                ganttRows.innerHTML = '';

                filteredTasks.forEach(task => {
                    console.log('Task data:', task); // Debug log
                    const row = document.createElement('div');
                    row.className = 'gantt-row';
                    row.setAttribute('data-task-id', task.id);

                    row.innerHTML = `
                <div class="task-info">
                    <div class="task-name">${task.name}</div>
                    <div class="task-details">
                        <strong>Unit:</strong> ${task.unit || 'N/A'} | <strong>Qty:</strong> ${task.completed_quantity || 0}/${task.total_quantity || 0}
                        <br><strong>Category:</strong> ${(task.work_item && task.work_item.category) || task.category || 'N/A'}
                        <br><strong>Notes:</strong> ${(task.work_item && task.work_item.notes) || task.notes || 'No notes'}
                        <br>
                        <span class="badge ${getStatusBadgeClass(task.status)} mt-1">${getStatusText(task.status)}</span>
                        ${task.is_critical ? '<span class="badge bg-danger ms-1">{{ __('general.critical') }}</span>' : ''}
                    </div>
                </div>
                <div class="timeline-content">
                    ${generateTaskBar(task)}
                </div>
            `;

                    row.addEventListener('click', () => showTaskDetails(task));
                    makeTaskDraggable(row, task);
                    ganttRows.appendChild(row);
                });
            }

            function generateTaskBar(task) {
                const taskStartDate = new Date(task.start_date);
                const taskEndDate = new Date(task.end_date);

                if (dateColumns.length === 0) return '';

                const firstDate = dateColumns[0];
                const lastDate = dateColumns[dateColumns.length - 1];

                const taskStartIndex = Math.max(0, Math.floor((taskStartDate - firstDate) / msPerDay));
                const taskEndIndex = Math.min(dateColumns.length - 1, Math.floor((taskEndDate - firstDate) /
                    msPerDay));
                const taskDuration = taskEndIndex - taskStartIndex + 1;

                const leftPercent = (taskStartIndex / dateColumns.length) * 100;
                const widthPercent = (taskDuration / dateColumns.length) * 100;

                // تحديد إذا كانت المهمة متأخرة
                const today = new Date();
                const isDelayed = taskEndDate < today && task.status !== 'completed';
                const taskClass = isDelayed ? 'task-bar delayed' :
                    task.is_critical ? 'task-bar critical' :
                    `task-bar ${task.status}`;

                return `
            <div class="${taskClass}"
                 style="left: ${leftPercent}%; width: ${widthPercent}%;"
                 data-task-id="${task.id}"
                 onmouseenter="showAdvancedTooltip(event, ${JSON.stringify(task).replace(/"/g, '&quot;')})"
                 onmouseleave="hideAdvancedTooltip()">
                <div class="progress-overlay" style="width: ${task.progress}%;"></div>
                <div class="progress-text">${task.progress}%</div>
            </div>
        `;
            }

            function makeTaskDraggable(row, task) {
                const taskBar = row.querySelector('.task-bar');
                if (!taskBar) return;

                taskBar.setAttribute('draggable', 'true');

                taskBar.addEventListener('dragstart', (e) => {
                    e.dataTransfer.setData('text/plain', task.id);
                    taskBar.classList.add('task-dragging');
                });

                taskBar.addEventListener('dragend', () => {
                    taskBar.classList.remove('task-dragging');
                });
            }

            function positionTodayLine() {
                if (dateColumns.length === 0) return;

                const today = new Date();
                today.setHours(0, 0, 0, 0);

                const firstDate = dateColumns[0];
                const lastDate = dateColumns[dateColumns.length - 1];

                if (today >= firstDate && today <= lastDate) {
                    const dayIndex = Math.floor((today - firstDate) / msPerDay);
                    const leftPercent = ((dayIndex + 0.5) / dateColumns.length) * 100;

                    const todayLine = document.getElementById('todayLine');
                    todayLine.style.left = `calc(320px + ${leftPercent}%)`;
                    todayLine.style.display = 'block';
                }
            }

            function renderDependencies() {
                const dependencyLines = document.getElementById('dependencyLines');
                dependencyLines.innerHTML = '';

                if (!projectData.dependencies) return;

                projectData.dependencies.forEach(dep => {
                    const fromTask = projectData.tasks.find(t => t.id === dep.from_task_id);
                    const toTask = projectData.tasks.find(t => t.id === dep.to_task_id);

                    if (fromTask && toTask) {
                        drawDependencyArrow(fromTask, toTask, dep.type);
                    }
                });
            }

            function drawDependencyArrow(fromTask, toTask, type) {
                const fromBar = document.querySelector(`.task-bar[data-task-id="${fromTask.id}"]`);
                const toBar = document.querySelector(`.task-bar[data-task-id="${toTask.id}"]`);

                if (!fromBar || !toBar) return;

                const fromRect = fromBar.getBoundingClientRect();
                const toRect = toBar.getBoundingClientRect();
                const containerRect = document.querySelector('.gantt-chart').getBoundingClientRect();

                const fromX = fromRect.right - containerRect.left;
                const fromY = fromRect.top + fromRect.height / 2 - containerRect.top;
                const toX = toRect.left - containerRect.left;
                const toY = toRect.top + toRect.height / 2 - containerRect.top;

                // رسم خط التبعية
                const line = document.createElement('div');
                line.className = 'dependency-line';

                const length = Math.sqrt(Math.pow(toX - fromX, 2) + Math.pow(toY - fromY, 2));
                const angle = Math.atan2(toY - fromY, toX - fromX) * 180 / Math.PI;

                line.style.width = `${length}px`;
                line.style.left = `${fromX}px`;
                line.style.top = `${fromY}px`;
                line.style.transform = `rotate(${angle}deg)`;
                line.style.transformOrigin = '0 0';

                // رسم السهم
                const arrow = document.createElement('div');
                arrow.className = 'dependency-arrow';
                arrow.style.left = `${toX - 5}px`;
                arrow.style.top = `${toY - 5}px`;

                dependencyLines.appendChild(line);
                dependencyLines.appendChild(arrow);
            }

            function getStatusBadgeClass(status) {
                switch (status) {
                    case 'completed':
                        return 'bg-success';
                    case 'active':
                        return 'bg-primary';
                    case 'pending':
                        return 'bg-warning text-dark';
                    default:
                        return 'bg-secondary';
                }
            }

            function getStatusText(status) {
                const statusMap = {
                    'completed': '{{ __('general.completed') }}',
                    'active': '{{ __('general.in_progress') }}',
                    'pending': '{{ __('general.pending') }}'
                };
                return statusMap[status] || '{{ __('general.unknown') }}';
            }

            function showTaskDetails(task) {
                const modal = new bootstrap.Modal(document.getElementById('taskModal'));

                document.getElementById('taskModalTitle').textContent = task.name;
                document.getElementById('taskModalBody').innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <h6>{{ __('general.general_info') }}</h6>
                    <ul class="list-unstyled">
<li>
  <strong>{{ __('general.start_date') }}:</strong>
  ${ new Date(task.start_date).toLocaleDateString('en-GB') }
</li>
<li>
  <strong>{{ __('general.end_date') }}:</strong>
  ${ new Date(task.end_date).toLocaleDateString('en-GB') }
</li>

                        <li><strong>{{ __('general.status') }}:</strong> <span class="badge ${getStatusBadgeClass(task.status)}">${getStatusText(task.status)}</span></li>

                        ${task.is_critical ? '<li><strong>{{ __('general.critical_task') }}:</strong> <span class="badge bg-danger">{{ __('general.yes') }}</span></li>' : ''}
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>{{ __('general.progress') }}</h6>
                    <div class="progress mb-2" style="height: 25px;">
                        <div class="progress-bar ${task.status === 'completed' ? 'bg-success' : 'bg-primary'}"
                             style="width: ${task.progress}%">${task.progress}%</div>
                    </div>
                    <ul class="list-unstyled">
                        <li><strong>{{ __('general.completed_quantity') }}:</strong> ${task.completed_quantity} ${task.unit}</li>
                        <li><strong>{{ __('general.total_quantity') }}:</strong> ${task.total_quantity} ${task.unit}</li>
                        <li><strong>{{ __('general.estimated_daily_qty') }}:</strong> ${task.estimated_daily_qty} ${task.unit}</li>
                        <li><strong>{{ __('general.remaining_days') }}:</strong> ${calculateRemainingDays(task)}</li>
                    </ul>
                </div>
            </div>
            ${task.description ? `<div class="mt-3"><h6>{{ __('general.description') }}</h6><p>${task.description}</p></div>` : ''}
        `;

                // تحديث رابط إضافة التقدم
                document.getElementById('addProgressBtn').href =
                    `{{ route('daily-progress.create') }}?project_id={{ $project->id }}&item_id=${task.id}`;

                modal.show();
            }

            function calculateRemainingDays(task) {
                const today = new Date();
                const endDate = new Date(task.end_date);
                const diffTime = endDate - today;
                const diffDays = Math.ceil(diffTime / msPerDay);
                return diffDays > 0 ? diffDays : 0;
            }

            function showAdvancedTooltip(event, task) {
                const tooltip = document.createElement('div');
                tooltip.className = 'advanced-tooltip';
                tooltip.innerHTML = `
            <strong>${task.name}</strong><br>
            {{ __('general.progress') }}: ${task.progress}%<br>
            {{ __('general.start_date') }}: ${new Date(task.start_date).toLocaleDateString('ar')}<br>
            {{ __('general.end_date') }}: ${new Date(task.end_date).toLocaleDateString('ar')}<br>
            {{ __('general.status') }}: ${getStatusText(task.status)}<br>
            Unit: ${task.unit}<br>
            ${task.work_item && task.work_item.category ? `Category: ${task.work_item.category}<br>` : ''}
            ${task.is_critical ? '{{ __('general.critical_task') }}: {{ __('general.yes') }}<br>' : ''}
            ${task.description ? `{{ __('general.description') }}: ${task.description.substring(0, 100)}...` : ''}
            ${task.work_item && task.work_item.notes ? `<br>Notes: ${task.work_item.notes.substring(0, 100)}...` : ''}
        `;

                document.body.appendChild(tooltip);

                const updateTooltipPosition = (e) => {
                    tooltip.style.left = (e.clientX + 10) + 'px';
                    tooltip.style.top = (e.clientY + 10) + 'px';
                };

                updateTooltipPosition(event);
                event.target.addEventListener('mousemove', updateTooltipPosition);

                window.advancedTooltip = {
                    element: tooltip,
                    updateFunction: updateTooltipPosition
                };
            }

            function hideAdvancedTooltip() {
                if (window.advancedTooltip) {
                    window.advancedTooltip.element.remove();
                    window.advancedTooltip = null;
                }
            }

            function refreshChart() {
                const refreshBtn = document.querySelector('.btn-primary-modern');
                const originalText = refreshBtn.innerHTML;

                refreshBtn.innerHTML =
                    '<i class="fas fa-spinner fa-spin me-2"></i>{{ __('general.refreshing') }}...';
                refreshBtn.disabled = true;

                loadProjectData().then(() => {
                    refreshBtn.innerHTML = originalText;
                    refreshBtn.disabled = false;
                    showToast('{{ __('general.chart_updated_successfully') }}', 'success');
                }).catch(() => {
                    refreshBtn.innerHTML = originalText;
                    refreshBtn.disabled = false;
                    showToast('{{ __('general.error_refreshing_chart') }}', 'error');
                });
            }

            async function exportToPNG() {
                showToast('{{ __('general.preparing_export') }}...', 'info');

                // محاكاة عملية التصدير
                await new Promise(resolve => setTimeout(resolve, 1500));
                showToast('{{ __('general.export_png_success') }}', 'success');
            }

            async function exportToPDF() {
                showToast('{{ __('general.preparing_export') }}...', 'info');

                // محاكاة عملية التصدير
                await new Promise(resolve => setTimeout(resolve, 2000));
                showToast('{{ __('general.export_pdf_success') }}', 'success');
            }

            async function exportToExcel() {
                showToast('{{ __('general.preparing_export') }}...', 'info');

                // محاكاة عملية التصدير
                await new Promise(resolve => setTimeout(resolve, 1000));
                showToast('{{ __('general.export_excel_success') }}', 'success');
            }

            function showToast(message, type) {
                // إزالة أي toast موجود مسبقاً
                const existingToasts = document.querySelectorAll('.custom-toast');
                existingToasts.forEach(toast => toast.remove());

                const toast = document.createElement('div');
                toast.className =
                    `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} custom-toast position-fixed`;
                toast.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
                toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        `;

                document.body.appendChild(toast);

                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                }, 3000);
            }

            // جعل الدوال متاحة عالميًا
            window.refreshChart = refreshChart;
            window.exportToPNG = exportToPNG;
            window.exportToPDF = exportToPDF;
            window.exportToExcel = exportToExcel;
            window.showAdvancedTooltip = showAdvancedTooltip;
            window.hideAdvancedTooltip = hideAdvancedTooltip;

            // تحميل البيانات عند تحميل الصفحة
            loadProjectData();

            // تحديث المخطط عند تغيير حجم النافذة
            window.addEventListener('resize', () => {
                setTimeout(() => {
                    positionTodayLine();
                    renderDependencies();
                }, 100);
            });
        });
    </script>
@endsection
