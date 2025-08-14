@extends('layouts.app')

@section('title', __('general.progress_report'))

@section('content')
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('general.progress_report_title') }}</h5>
                <div class="text-end">
                    <div class="fw-bold">{{ \Carbon\Carbon::today()->format('d-M-Y') }}</div>
                    <div>{{ $projects->count() }} {{ __('general.projects') }}</div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle" style="font-size: 0.95rem;">
                    <thead>
                        <tr>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 5%;">{{ __('general.sl') }}
                            </th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 15%;">
                                {{ __('general.working_zone') }}</th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 20%;">
                                {{ __('general.activity_description') }}</th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 10%;">
                                {{ __('general.total_quantity') }}</th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 5%;">{{ __('general.unit') }}
                            </th>
                            <th colspan="2" style="background: #d9ead3; color: #222;">{{ __('general.previous') }}</th>
                            <th colspan="2" style="background: #cfe2f3; color: #222;">{{ __('general.today') }}</th>
                            <th colspan="2" style="background: #f9cb9c; color: #222;">{{ __('general.completed') }}</th>
                            <th colspan="2" style="background: #d9d9d9; color: #222;">{{ __('general.remaining') }}</th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 12%;">
                                {{ __('general.target_end_date') }}</th>
                        </tr>
                        <tr>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 15%;">
                                {{ __('general.working_zone') }}</th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 20%;">
                                {{ __('general.activity_description') }}</th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 10%;">
                                {{ __('general.total_quantity') }}</th>
                            <th rowspan="2" style="background: #1a355b; color: #fff; width: 5%;">
                                {{ __('general.unit') }}</th>
                            <th style="background: #d9ead3;">{{ __('general.qty') }}</th>
                            <th style="background: #d9ead3;">%</th>
                            <th style="background: #cfe2f3;">{{ __('general.qty') }}</th>
                            <th style="background: #cfe2f3;">%</th>
                            <th style="background: #f9cb9c;">{{ __('general.qty') }}</th>
                            <th style="background: #f9cb9c;">%</th>
                            <th style="background: #d9d9d9;">{{ __('general.qty') }}</th>
                            <th style="background: #d9d9d9;">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $sl = 1;
                            $today = \Carbon\Carbon::today()->toDateString();

                            $totalTotalQty = 0;
                            $totalPrevQty = 0;
                            $totalTodayQty = 0;
                            $totalCompletedQty = 0;
                            $totalRemainingQty = 0;
                        @endphp

                        @foreach ($projects as $project)
                            @foreach ($project->items as $item)
                                @php
                                    // حساب الكمية المنفذة اليوم لهذا البند
                                    $todayProgress = $item->dailyProgress
                                        ->where('progress_date', $today)
                                        ->sum('quantity');

                                    // حساب النسب المئوية
                                    $prevQuantity = $item->completed_quantity - $todayProgress;
                                    $prevPercentage =
                                        $item->total_quantity > 0 ? ($prevQuantity / $item->total_quantity) * 100 : 0;

                                    $todayPercentage =
                                        $item->total_quantity > 0 ? ($todayProgress / $item->total_quantity) * 100 : 0;

                                    $totalCompletedPercentage =
                                        $item->total_quantity > 0
                                            ? ($item->completed_quantity / $item->total_quantity) * 100
                                            : 0;

                                    $remainingQuantity = $item->total_quantity - $item->completed_quantity;
                                    $remainingPercentage =
                                        $item->total_quantity > 0 ? 100 - $totalCompletedPercentage : 0;

                                    // حساب المجاميع
                                    $totalTotalQty += $item->total_quantity;
                                    $totalPrevQty += $prevQuantity;
                                    $totalTodayQty += $todayProgress;
                                    $totalCompletedQty += $item->completed_quantity;
                                    $totalRemainingQty += $remainingQuantity;
                                @endphp
                                <tr>
                                    <td>{{ $sl++ }}</td>
                                    <td>{{ $project->working_zone ?? 'N/A' }}</td>
                                    <td>{{ $item->workItem->name }}</td>
                                    <td>{{ number_format($item->total_quantity) }}</td>
                                    <td>{{ $item->workItem->unit }}</td>
                                    <td style="background: #eaf6e9;">{{ number_format($prevQuantity) }}</td>
                                    <td style="background: #eaf6e9;">{{ number_format($prevPercentage, 2) }}%</td>
                                    <td>{{ number_format($todayProgress) }}</td>
                                    <td>{{ number_format($todayPercentage, 2) }}%</td>
                                    <td style="background: #fff2e6;">{{ number_format($item->completed_quantity) }}</td>
                                    <td style="background: #fff2e6;">{{ number_format($totalCompletedPercentage, 2) }}%
                                    </td>
                                    <td style="background: #f4f4f4;">{{ number_format($remainingQuantity) }}</td>
                                    <td style="background: #f4f4f4;">{{ number_format($remainingPercentage, 2) }}%</td>
                                    <td>{{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('d-M-y') : '' }}
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach

                        <!-- صف المجموع -->
                        @php
                            $totalCompletedPercentage =
                                $totalTotalQty > 0 ? ($totalCompletedQty / $totalTotalQty) * 100 : 0;

                            $totalRemainingPercentage = $totalTotalQty > 0 ? 100 - $totalCompletedPercentage : 0;
                        @endphp
                        <tr style="font-weight: bold;">
                            <td colspan="3">ALL</td>
                            <td>{{ number_format($totalTotalQty) }}</td>
                            <td></td>
                            <td style="background: #eaf6e9;">{{ number_format($totalPrevQty) }}</td>
                            <td style="background: #eaf6e9;"></td>
                            <td style="background: #e7f3fa;">{{ number_format($totalTodayQty) }}</td>
                            <td style="background: #e7f3fa;"></td>
                            <td style="background: #fff2e6;">{{ number_format($totalCompletedQty) }}</td>
                            <td style="background: #fff2e6;">{{ number_format($totalCompletedPercentage, 2) }}%</td>
                            <td style="background: #f4f4f4;">{{ number_format($totalRemainingQty) }}</td>
                            <td style="background: #f4f4f4;">{{ number_format($totalRemainingPercentage, 2) }}%</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-end">
                <h5>{{ __('general.total_executed') }} = {{ number_format($totalCompletedQty) }}</h5>
            </div>

            <!-- إضافة أزرار التصدير والطباعة -->
            <div class="mt-4 d-flex justify-content-center">
                <button class="btn btn-primary me-2" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> {{ __('general.print_report') }}
                </button>
            </div>
        </div>
    </div>

    <script>
        // دالة لحساب النسب المئوية بشكل ديناميكي
        function calculateDailyProgress() {
            const today = new Date().toISOString().split('T')[0];
            document.querySelectorAll('tbody tr').forEach(row => {
                const totalQtyCell = row.cells[3];
                if (totalQtyCell && totalQtyCell.textContent) {
                    const totalQty = parseFloat(totalQtyCell.textContent.replace(/,/g, ''));

                    // حساب الكمية المنفذة اليوم
                    const todayQty = row.cells[7]?.textContent ? parseFloat(row.cells[7].textContent.replace(/,/g,
                        '')) : 0;
                    const todayPercentage = totalQty > 0 ? (todayQty / totalQty) * 100 : 0;

                    // تحديث النسبة المئوية اليوم
                    if (row.cells[8]) {
                        row.cells[8].textContent = todayPercentage.toFixed(2) + '%';
                    }
                }
            });
        }

        // تشغيل الحساب عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', calculateDailyProgress);
    </script>
@endsection
