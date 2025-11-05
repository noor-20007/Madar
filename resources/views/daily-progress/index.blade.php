@extends('layouts.app')

@section('title', __('general.daily_progress_list'))

@push('styles')
<style>
    /* Select2 Custom Styling */
    .select2-container--default .select2-selection--single {
        height: calc(2.5rem + 2px) !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
        padding: 0.375rem 0.75rem !important;
        display: flex !important;
        align-items: center !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding: 0 !important;
        line-height: normal !important;
        color: #495057 !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        top: 0 !important;
        right: 10px !important;
    }
    
    [dir="rtl"] .select2-container--default .select2-selection--single .select2-selection__arrow {
        right: auto !important;
        left: 10px !important;
    }
    
    .select2-container {
        width: 100% !important;
    }
    
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
        padding: 0.375rem 0.75rem !important;
        outline: none !important;
    }
    
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #2c7be5 !important;
        box-shadow: 0 0 0 0.2rem rgba(44, 123, 229, 0.25) !important;
    }
    
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #2c7be5 !important;
        color: white !important;
    }
    
    .select2-dropdown {
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    /* Dark mode support for Select2 */
    .dark-mode .select2-container--default .select2-selection--single {
        background-color: #1e2125 !important;
        border-color: #495057 !important;
    }
    
    .dark-mode .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #dee2e6 !important;
    }
    
    .dark-mode .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6c757d !important;
    }
    
    .dark-mode .select2-dropdown {
        background-color: #1e2125 !important;
        border-color: #495057 !important;
    }
    
    .dark-mode .select2-container--default .select2-search--dropdown .select2-search__field {
        background-color: #2d3238 !important;
        border-color: #495057 !important;
        color: #dee2e6 !important;
    }
    
    .dark-mode .select2-container--default .select2-results__option {
        background-color: #1e2125 !important;
        color: #dee2e6 !important;
    }
    
    .dark-mode .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #2c7be5 !important;
        color: white !important;
    }
    
    .dark-mode .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #2d3238 !important;
    }
</style>
@endpush

@section('content')
    <div class="container">
        <div class="main-card card shadow-lg border-0">
            <div class="card-header text-white d-flex justify-content-between align-items-center"
                style="background: linear-gradient(120deg, #2c7be5 0%, #1a56ce 100%); border-radius: 0.75rem 0.75rem 0 0;">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i> {{ __('general.daily_progress_list') }}</h5>
                <a href="{{ route('daily-progress.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i> {{ __('general.add_progress') }}
                </a>
            </div>

            <div class="card-body bg-light">
                <!-- فلترة -->
                <form method="GET" action="{{ route('daily-progress.index') }}" class="row g-3 mb-4">
                    <input type="hidden" name="view_all" value="{{ request('view_all') }}">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('general.project') }}</label>
                        <select name="project_id" id="project_filter" class="form-select">
                            <option value="">{{ __('general.all_projects') }}</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('general.date') }}</label>
                        <input type="date" name="progress_date" value="{{ request('progress_date') }}"
                            class="form-control">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i>
                            {{ __('general.filter') }}</button>
                        <a href="{{ route('daily-progress.index', ['view_all' => 1]) }}" class="btn btn-secondary">
                            <i class="fas fa-list me-1"></i> {{ __('general.view_all') }}
                        </a>
                    </div>
                </form>

                <!-- مربع البحث -->
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                        <input type="text" id="items_search" class="form-control" placeholder="ابحث في البنود (الاسم، الوحدة، الفئة، الملاحظات)...">
                        <button type="button" id="clear_search" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <small class="text-muted mt-1 d-block" id="search_counter" style="display:none;"></small>
                </div>

                <!-- جدول -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle shadow-sm">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>{{ __('general.project') }}</th>
                                <th>{{ __('general.work_item') }}</th>
                                <th>{{ __('general.quantity') }}</th>
                                <th>{{ __('general.completion_percentage') }}</th>
                                <th>{{ __('general.date') }}</th>
                                <th>{{ __('general.employee') }}</th>
                                <th>{{ __('general.notes') }}</th>
                                @canany(['dailyprogress-edit', 'dailyprogress-delete'])
                                    <th>{{ __('general.actions') }}</th>
                                @endcanany
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailyProgress as $progress)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $progress->project->name ?? '-' }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $progress->projectItem->workItem->name ?? '-' }}</div>
                                        @if($progress->projectItem->workItem->category ?? null)
                                            <small class="text-muted d-block"><i class="fas fa-folder me-1"></i>{{ $progress->projectItem->workItem->category->name }}</small>
                                        @endif
                                        @if($progress->projectItem->workItem->unit ?? null)
                                            <small class="text-muted d-block"><i class="fas fa-ruler me-1"></i>{{ $progress->projectItem->workItem->unit }}</small>
                                        @endif
                                        @if($progress->projectItem->notes ?? null)
                                            <small class="text-muted d-block"><i class="fas fa-sticky-note me-1"></i>{{ Str::limit($progress->projectItem->notes, 50) }}</small>
                                        @endif
                                        @if($progress->projectItem->estimated_daily_qty ?? null)
                                            <small class="d-block mt-1">
                                                <span class="badge bg-info">
                                                    <i class="fas fa-chart-line me-1"></i>{{ __('general.expected_daily') }}: {{ number_format($progress->projectItem->estimated_daily_qty, 2) }} {{ $progress->projectItem->workItem->unit }}/{{ __('general.day') }}
                                                </span>
                                            </small>
                                        @endif
                                    </td>
                                    <td>{{ $progress->quantity }}</td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $progress->completion_percentage }}%
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($progress->progress_date)->format('d-m-Y') }}</td>
                                    <td>{{ $progress->employee->name ?? '-' }}</td>
                                    <td>{{ $progress->notes ?? '-' }}</td>
                                    @canany(['dailyprogress-edit', 'dailyprogress-delete'])
                                        <td>
                                            @can('dailyprogress-edit')
                                                <a href="{{ route('daily-progress.edit', $progress) }}"
                                                    class="btn btn-sm btn-success">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('dailyprogress-delete')
                                                <form action="{{ route('daily-progress.destroy', $progress) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button onclick="return confirm('{{ __('general.confirm_delete') }}')"
                                                        type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan

                                        </td>
                                    @endcanany
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">{{ __('general.no_data') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $dailyProgress->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    $(document).ready(function() {
        // تهيئة Select2 للمشاريع في الفلتر
        $('#project_filter').select2({
            placeholder: '{{ __('general.all_projects') }}',
            allowClear: true,
            width: '100%',
            dir: '{{ session('locale', app()->getLocale()) == 'ar' ? 'rtl' : 'ltr' }}',
            language: {
                noResults: function() {
                    return '{{ session('locale', app()->getLocale()) == 'ar' ? 'لا توجد نتائج' : 'No results found' }}';
                },
                searching: function() {
                    return '{{ session('locale', app()->getLocale()) == 'ar' ? 'جاري البحث...' : 'Searching...' }}';
                }
            },
            minimumResultsForSearch: 0
        });
        
        // وظائف البحث
        $('#items_search').on('input', function() {
            const searchTerm = $(this).val().toLowerCase().trim();
            const rows = $('tbody tr');
            let visibleCount = 0;
            
            rows.each(function() {
                const row = $(this);
                // تجاهل صف "no data"
                if (row.find('td').length === 1 && row.find('td').attr('colspan')) {
                    return;
                }
                
                const projectName = row.find('td:nth-child(2)').text().toLowerCase();
                const itemName = row.find('td:nth-child(3) .fw-semibold').text().toLowerCase();
                const categoryText = row.find('td:nth-child(3) .fa-folder').parent().text().toLowerCase();
                const unitText = row.find('td:nth-child(3) .fa-ruler').parent().text().toLowerCase();
                const notesText = row.find('td:nth-child(3) .fa-sticky-note').parent().text().toLowerCase();
                const employeeName = row.find('td:nth-child(7)').text().toLowerCase();
                const progressNotes = row.find('td:nth-child(8)').text().toLowerCase();
                
                const matchesSearch = projectName.includes(searchTerm) ||
                                    itemName.includes(searchTerm) || 
                                    categoryText.includes(searchTerm) || 
                                    unitText.includes(searchTerm) || 
                                    notesText.includes(searchTerm) ||
                                    employeeName.includes(searchTerm) ||
                                    progressNotes.includes(searchTerm);
                
                if (matchesSearch || searchTerm === '') {
                    row.show();
                    visibleCount++;
                } else {
                    row.hide();
                }
            });
            
            // تحديث عداد النتائج
            if (searchTerm) {
                $('#search_counter').show().text(`تم العثور على ${visibleCount} عنصر`);
            } else {
                $('#search_counter').hide();
            }
        });
        
        // مسح البحث
        $('#clear_search').on('click', function() {
            $('#items_search').val('');
            $('tbody tr').show();
            $('#search_counter').hide();
            $('#items_search').focus();
        });
    });
</script>
@endpush

@endsection
