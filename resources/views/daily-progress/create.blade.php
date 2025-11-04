@extends('layouts.app')

@section('title', __('general.daily_progress_title'))

@section('content')
<div class="container">
    <div class="main-card card shadow-lg border-0">
        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background: linear-gradient(120deg, #2c7be5 0%, #1a56ce 100%); border-radius: 0.75rem 0.75rem 0 0;">
            <h5 class="mb-0"><i class="fas fa-tasks me-2"></i> {{ __('general.daily_progress_title') }}</h5>
            @can('dailyprogress-list')
            <a href="{{ route('daily-progress.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> {{ __('general.back_to_list') }}
            </a>
            @endcan
        </div>

        <div class="card-body bg-light">
            <!-- عرض التحذيرات -->
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {!! session('warning') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('daily-progress.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">{{ __('general.project') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-project-diagram"></i></span>
                            <select name="project_id" id="project_id" class="form-select shadow-sm" required>
                                <option value="">{{ __('general.select_project') }}</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">{{ __('general.date') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-calendar-day"></i></span>
                            <input type="date" name="progress_date" class="form-control shadow-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>

                <!-- جدول البنود -->
                <div class="mb-4" id="items_table_wrapper" style="display:none;">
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
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle border shadow-sm">
                            <thead class="table-primary">
                                <tr>
                                    <th>{{ __('general.work_item') }}</th>
                                    <th width="200">{{ __('general.enter_quantity') }}</th>
                                </tr>
                            </thead>
                            <tbody id="items_table_body">
                                <!-- الصفوف تتولد هنا -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">{{ __('general.notes') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-sticky-note"></i></span>
                        <textarea name="notes" class="form-control shadow-sm" rows="3"></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i> {{ __('general.save_progress') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // عند اختيار المشروع
        $('#project_id').change(function() {
            var projectId = $(this).val();
            if (projectId) {
                $.get('/api/project-items/' + projectId, function(data) {
                    $('#items_table_body').empty();
                    if (data.length > 0) {
                        $('#items_table_wrapper').show();
                        $.each(data, function(index, item) {
                            var totalQty = parseFloat(item.total_quantity) || 0;
                            var completedQty = parseFloat(item.completed_quantity) || 0;
                            var remainingQty = totalQty - completedQty;

                            var categoryHtml = item.work_item.category ? `<small class="text-muted d-block"><i class="fas fa-folder me-1"></i>${item.work_item.category.name}</small>` : '';
                            var unitHtml = item.work_item.unit ? `<small class="text-muted d-block"><i class="fas fa-ruler me-1"></i>${item.work_item.unit}</small>` : '';
                            var notesHtml = item.notes ? `<small class="text-muted d-block"><i class="fas fa-sticky-note me-1"></i>${item.notes.substring(0, 50)}${item.notes.length > 50 ? '...' : ''}</small>` : '';
                            
                            var row = `
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">${item.work_item.name}</div>
                                        ${categoryHtml}
                                        ${unitHtml}
                                        ${notesHtml}
                                    </td>

                                    <td>
                                        <input type="number"
                                            name="quantities[${item.id}]"
                                            class="form-control quantity-input shadow-sm"
                                            step="0.01"
                                            min="0"
                                            value="0"
                                            data-remaining="${remainingQty}"
                                            data-item-name="${item.work_item.name}">
                                        <small class="text-muted warning-text-${item.id}" style="display:none;">
                                            <i class="fas fa-exclamation-triangle text-warning"></i>
                                            تجاوزت الكمية المتبقية
                                        </small>
                                    </td>
                                </tr>
                            `;
                            $('#items_table_body').append(row);
                        });

                        // التحقق من الكمية المدخلة
                        $('.quantity-input').on('input', function() {
                            var inputVal = parseFloat($(this).val()) || 0;
                            var remaining = parseFloat($(this).data('remaining')) || 0;
                            var itemId = $(this).attr('name').match(/\d+/)[0];
                            var warningText = $('.warning-text-' + itemId);

                            if (inputVal > remaining && remaining > 0) {
                                $(this).addClass('border-warning');
                                warningText.show();
                            } else {
                                $(this).removeClass('border-warning');
                                warningText.hide();
                            }
                        });

                        // التنقل بالـ Enter
                        $('.quantity-input').on('keydown', function(e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                var inputs = $('.quantity-input');
                                var idx = inputs.index(this);
                                if (idx + 1 < inputs.length) {
                                    inputs[idx + 1].focus();
                                    inputs[idx + 1].select(); // تحديد النص للسهولة
                                } else {
                                    inputs[idx].blur();
                                }
                            }
                        });

                        // تحديد النص عند التركيز
                        $('.quantity-input').on('focus', function() {
                            $(this).select();
                        });
                        
                        // وظائف البحث
                        setupItemsSearch();
                    } else {
                        $('#items_table_wrapper').hide();
                    }
                });
            } else {
                $('#items_table_wrapper').hide();
            }
        });
        
        // دالة إعداد البحث
        function setupItemsSearch() {
            $('#items_search').on('input', function() {
                const searchTerm = $(this).val().toLowerCase().trim();
                const rows = $('#items_table_body tr');
                let visibleCount = 0;
                
                rows.each(function() {
                    const row = $(this);
                    const itemName = row.find('.fw-bold').text().toLowerCase();
                    const categoryText = row.find('.fa-folder').parent().text().toLowerCase();
                    const unitText = row.find('.fa-ruler').parent().text().toLowerCase();
                    const notesText = row.find('.fa-sticky-note').parent().text().toLowerCase();
                    
                    const matchesSearch = itemName.includes(searchTerm) || 
                                        categoryText.includes(searchTerm) || 
                                        unitText.includes(searchTerm) || 
                                        notesText.includes(searchTerm);
                    
                    if (matchesSearch || searchTerm === '') {
                        row.show();
                        visibleCount++;
                    } else {
                        row.hide();
                    }
                });
                
                // تحديث عداد النتائج
                if (searchTerm) {
                    $('#search_counter').show().text(`تم العثور على ${visibleCount} بند`);
                } else {
                    $('#search_counter').hide();
                }
            });
            
            // مسح البحث
            $('#clear_search').on('click', function() {
                $('#items_search').val('');
                $('#items_table_body tr').show();
                $('#search_counter').hide();
                $('#items_search').focus();
            });
        }
    });
</script>
@endpush
@endsection
