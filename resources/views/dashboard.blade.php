@extends('layouts.app')

@section('title', __('general.dashboard'))

@section('content')
<style>
    :root {
        --main-bg: #f7fafd;
        --card-bg: #eaf6fb;
        --primary: #5e81ac;
        --mint: #8fbcbb;
        --purple: #b48ead;
        --gray: #eceff4;
        --text-main: #222d32;
        --text-white: #fff;
        --text-shadow: 0 1px 4px rgba(0,0,0,0.10);
    }
    .dashboard-header-title {
        margin-bottom: 2.5rem;
        font-weight: bold;
        color: var(--text-main);
        letter-spacing: 1px;
        text-align: center;
    }
    .dashboard-box {
        border-radius: 18px;
        box-shadow: 0 2px 12px rgba(44,62,80,0.07);
        min-height: 170px;
        padding: 2rem 1.5rem 1.5rem 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: box-shadow 0.2s, transform 0.2s;
        background: var(--card-bg);
    }
    .dashboard-box:hover {
        box-shadow: 0 6px 24px rgba(44,62,80,0.13);
        transform: translateY(-3px) scale(1.01);
    }
    .dashboard-box .icon {
        position: absolute;
        left: 20px;
        top: 20px;
        font-size: 2.2rem;
        opacity: 0.10;
        color: var(--primary);
    }

    /* RTL support for icons */
    [dir="rtl"] .dashboard-box .icon {
        left: auto;
        right: 20px;
    }
    .dashboard-box .progress-label {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 10px;
        text-align: center;
        color: var(--text-main);
    }
    .dashboard-box .progress-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
        font-weight: bold;
        margin: 0 auto 10px auto;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        color: var(--primary);
        background: #fff;
        border: 3px solid var(--primary);
    }
    .dashboard-box .progress-circle.mint {
        color: var(--mint);
        border-color: var(--mint);
    }
    .dashboard-box .progress-circle.purple {
        color: var(--purple);
        border-color: var(--purple);
    }
    .dashboard-box .project-title {
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 8px;
        text-align: center;
        color: var(--text-main);
    }
    .dashboard-box .project-items {
        font-size: 0.97rem;
        color: var(--text-main);
        text-align: center;
        margin-bottom: 8px;
        font-weight: 500;
    }
    .dashboard-box .small-box-footer {
        background: #dbeef7;
        color: var(--primary);
        border-radius: 0 0 18px 18px;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        display: block;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
        margin-top: 10px;
    }
    .dashboard-box .small-box-footer:hover {
        background: var(--primary);
        color: #fff;
    }
    body {
        background: var(--main-bg);
    }
    @media (max-width: 767.98px) {
        .dashboard-header-title { font-size: 1.2rem; }
        .dashboard-box { min-height: 120px; padding: 1.2rem 0.7rem; }
        .dashboard-box .progress-circle { width: 48px; height: 48px; font-size: 1.1rem; }
        .dashboard-box .icon { font-size: 1.8rem; }
    }

    /* Ensure icons are visible */
    .dashboard-box .icon i {
        display: block !important;
    }
</style>
@can('dashboard-view')


<!-- Header -->
<div class="content-header">
    <div class="container-fluid">
        <h1 class="dashboard-header-title">{{ __('general.dashboard_title') }}</h1>

    </div>
</div>
<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="dashboard-box">
                    <div class="icon"><i class="fa fa-chart-line"></i></div>
                    <div class="progress-label">{{ __('general.overall_progress') }}</div>
                    <div class="progress-circle">{{ $progress }}<sup style="font-size: 16px">%</sup></div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-4 col-6 mb-4">
                <div class="dashboard-box">
                    <div class="icon"><i class="fa fa-box"></i></div>
                    <div class="project-title">{{ __('general.total_items') }}</div>
                    <div class="progress-circle mint">{{ $itemsCount }}</div>
                    <a href="{{ route('work-items.index') }}" class=" px-3 small-box-footer">{{ __('general.view_all') }} <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-6 mb-4">
                <div class="dashboard-box">
                    <div class="icon"><i class="fa fa-calendar-day"></i></div>
                    <div class="project-title">{{ __('general.daily_forms') }}</div>
                    <div class="progress-circle purple">{{ $dailyFormsCount }}</div>
                    <a href="{{ route('daily-progress.create') }}" class="px-3 small-box-footer">{{ __('general.view_all') }} <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-6 mb-4">
                <div class="dashboard-box">
                    <div class="icon"><i class="fa fa-project-diagram"></i></div>
                    <div class="project-title">{{ __('general.total_projects') }}</div>
                    <div class="progress-circle" style="color: #5e81ac; border-color: #5e81ac;">{{ $projectsCount }}</div>
                    <a href="{{ route('projects.index') }}" class="px-3 small-box-footer">{{ __('general.view_all') }} <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@endcan
