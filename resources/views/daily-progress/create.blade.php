@extends('layouts.app')

@section('title', __('general.daily_progress_title'))

@push('styles')
<style>
    /* Comparison Styling */
    .quantity-input {
        transition: border-color 0.3s ease;
    }
    
    .quantity-input.border-success {
        border-color: #28a745 !important;
        border-width: 2px !important;
    }
    
    .quantity-input.border-warning {
        border-color: #ffc107 !important;
        border-width: 2px !important;
    }
    
    .quantity-input.border-danger {
        border-color: #dc3545 !important;
        border-width: 2px !important;
    }
    
    .comparison-text-info {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 5px 8px;
        border-radius: 4px;
        margin-top: 5px;
    }
    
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
                        <label class="form-label fw-bold">
                            <i class="fas fa-project-diagram me-2"></i>{{ __('general.project') }}
                        </label>
                        <select name="project_id" id="project_id" class="form-select shadow-sm" required>
                            <option value="">{{ __('general.select_project') }}</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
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
        // الترجمات
        const translations = {
            expectedDaily: '{{ __('general.expected_daily') }}',
            day: '{{ __('general.day') }}'
        };
        
        // تهيئة Select2 للمشاريع مع البحث
        $('#project_id').select2({
            placeholder: '{{ __('general.select_project') }}',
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
        
        // عند اختيار المشروع
        $('#project_id').on('change', function() {
            var projectId = $(this).val();
            
            // مسح البحث عند تغيير المشروع
            $('#items_search').val('');
            $('#search_counter').hide();
            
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
                            var estimatedDailyHtml = item.estimated_daily_qty ? `<small class="d-block mt-1"><span class="badge bg-info"><i class="fas fa-chart-line me-1"></i>${translations.expectedDaily}: ${parseFloat(item.estimated_daily_qty).toFixed(2)} ${item.work_item.unit || ''}/${translations.day}</span></small>` : '';
                            
                            var row = `
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">${item.work_item.name}</div>
                                        ${categoryHtml}
                                        ${unitHtml}
                                        ${notesHtml}
                                        ${estimatedDailyHtml}
                                    </td>
                                    <td>
                                        <input type="number"
                                            name="quantities[${item.id}]"
                                            class="form-control quantity-input shadow-sm"
                                            step="0.01"
                                            min="0"
                                            value="0"
                                            data-remaining="${remainingQty}"
                                            data-total="${totalQty}"
                                            data-estimated="${item.estimated_daily_qty || 0}"
                                            data-item-name="${item.work_item.name}"
                                            data-unit="${item.work_item.unit}">
                                        <small class="text-muted warning-text-${item.id}" style="display:none;">
                                            <i class="fas fa-exclamation-triangle text-warning"></i>
                                            تجاوزت الكمية المتبقية
                                        </small>
                                        <small class="comparison-text-${item.id}" style="display:none; margin-top: 5px;"></small>
                                    </td>
                                </tr>
                            `;
                            $('#items_table_body').append(row);
                        });

                        // التحقق من الكمية المدخلة والمقارنة مع المتوقع
                        $('.quantity-input').on('input', function() {
                            var inputVal = parseFloat($(this).val()) || 0;
                            var remaining = parseFloat($(this).data('remaining')) || 0;
                            var totalQty = parseFloat($(this).data('total')) || 0;
                            var estimated = parseFloat($(this).data('estimated')) || 0;
                            var unit = $(this).data('unit') || '';
                            var itemId = $(this).attr('name').match(/\d+/)[0];
                            var warningText = $('.warning-text-' + itemId);
                            var comparisonText = $('.comparison-text-' + itemId);

                            // إعادة تعيين جميع الحدود أولاً
                            $(this).removeClass('border-success border-danger border-warning');
                            
                            var hasRemainingWarning = false;
                            var comparisonType = null;

                            // تحذير الكمية المتبقية (له الأولوية الأعلى)
                            if (inputVal > remaining && remaining > 0) {
                                $(this).addClass('border-warning');
                                warningText.show();
                                hasRemainingWarning = true;
                            } else {
                                warningText.hide();
                            }

                            // المقارنة مع التقدم المتوقع (فقط إذا لم يكن هناك تحذير للكمية المتبقية)
                            if (inputVal > 0 && estimated > 0) {
                                var difference = inputVal - estimated;
                                var percentage = ((difference / estimated) * 100).toFixed(1);
                                
                                if (inputVal > estimated) {
                                    // أكبر من المتوقع (جيد)
                                    comparisonType = 'success';
                                    if (!hasRemainingWarning) {
                                        $(this).addClass('border-success');
                                    }
                                    comparisonText.removeClass('text-danger text-warning').addClass('text-success');
                                    var newRemaining = remaining - inputVal;
                                    comparisonText.html(`
                                        <i class="fas fa-arrow-up"></i>
                                        الكمية اليومية: ${inputVal.toFixed(2)} - الباقي: ${Math.max(0, newRemaining).toFixed(2)} من ${totalQty.toFixed(2)} ${unit}
                                    `).show();
                                } else if (inputVal < estimated) {
                                    var shortfall = ((inputVal / estimated) * 100).toFixed(1);
                                    var newRemaining = remaining - inputVal;
                                    if (shortfall < 50) {
                                        // أقل بكثير من المتوقع
                                        comparisonType = 'danger';
                                        if (!hasRemainingWarning) {
                                            $(this).addClass('border-danger');
                                        }
                                        comparisonText.removeClass('text-success text-warning').addClass('text-danger');
                                        comparisonText.html(`
                                            <i class="fas fa-arrow-down"></i>
                                            الكمية اليومية: ${inputVal.toFixed(2)} - الباقي: ${Math.max(0, newRemaining).toFixed(2)} من ${totalQty.toFixed(2)} ${unit}
                                        `).show();
                                    } else {
                                        // أقل قليلاً من المتوقع
                                        comparisonType = 'warning';
                                        if (!hasRemainingWarning) {
                                            $(this).addClass('border-warning');
                                        }
                                        comparisonText.removeClass('text-success text-danger').addClass('text-warning');
                                        comparisonText.html(`
                                            <i class="fas fa-minus"></i>
                                            الكمية اليومية: ${inputVal.toFixed(2)} - الباقي: ${Math.max(0, newRemaining).toFixed(2)} من ${totalQty.toFixed(2)} ${unit}
                                        `).show();
                                    }
                                } else {
                                    // مساوي للمتوقع (ممتاز)
                                    comparisonType = 'success';
                                    var newRemaining = remaining - inputVal;
                                    if (!hasRemainingWarning) {
                                        $(this).addClass('border-success');
                                    }
                                    comparisonText.removeClass('text-danger text-warning').addClass('text-success');
                                    comparisonText.html(`
                                        <i class="fas fa-check-circle"></i>
                                        الكمية اليومية: ${inputVal.toFixed(2)} - الباقي: ${Math.max(0, newRemaining).toFixed(2)} من ${totalQty.toFixed(2)} ${unit}
                                    `).show();
                                }
                            } else {
                                comparisonText.hide();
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
                                    inputs[idx + 1].select();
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
                }).fail(function() {
                    $('#items_table_wrapper').hide();
                    alert('حدث خطأ أثناء تحميل البنود. يرجى المحاولة مرة أخرى.');
                });
            } else {
                $('#items_table_wrapper').hide();
                $('#items_table_body').empty();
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
