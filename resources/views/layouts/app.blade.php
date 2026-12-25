<!DOCTYPE html>
<html lang="{{ $currentLocale ?? session('locale', app()->getLocale()) }}" dir="{{ $direction ?? (session('locale', app()->getLocale()) == 'ar' ? 'rtl' : 'ltr') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ __('general.system_name') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap{{ ($currentLocale ?? session('locale', app()->getLocale())) == 'ar' ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    
    @stack('styles')
    <style>
    
    .sidebar {
        min-height: 100vh;
        padding: 20px 0;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 5px 10px;
        text-decoration: none;
    }

    .sidebar a i {
        margin-right: 12px;
        font-size: 18px;
    }

    [dir="rtl"] .sidebar a i {
        margin-right: 0;
        margin-left: 12px;
    }

        
        [dir="rtl"] .navbar-nav .dropdown-menu {
            right: auto;
            left: 0;
        }

        [dir="rtl"] .dropdown-menu-end {
            right: 0;
            left: auto;
        }

        [dir="rtl"] .me-auto {
            margin-right: 0 !important;
            margin-left: auto !important;
        }

        [dir="rtl"] .me-2 {
            margin-right: 0 !important;
            margin-left: 0.5rem !important;
        }

        
        .navbar-nav .dropdown-menu {
            min-width: 120px;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        

        
        [dir="rtl"] .dropdown-item .me-2 {
            margin-right: 0 !important;
            margin-left: 0.5rem !important;
        }

        
        .dropdown-item i {
            width: 16px;
            text-align: center;
        }

        
        .sidebar-toggle-btn {
            position: fixed;
            top: 80px;
            left: 20px;
            z-index: 1040;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        [dir="rtl"] .sidebar-toggle-btn {
            left: auto;
            right: 20px;
        }

        .sidebar-toggle-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        }

        
        .sidebar-close-btn {
            transition: all 0.3s ease;
        }

        .sidebar-close-btn:hover {
            background-color: #dc3545 !important;
            color: white !important;
            border-color: #dc3545 !important;
            transform: rotate(90deg);
        }

        .sidebar-header {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        
        .sidebar {
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: 60px !important;
            min-width: 60px !important;
        }

        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .sidebar-header h6,
        .sidebar.collapsed .sidebar-close-btn {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-expand-btn {
            display: block !important;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 12px 0;
            margin: 5px;
            border-radius: 8px;
            position: relative;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
            font-size: 20px;
        }

        
        .sidebar.collapsed .nav-link:hover::after {
            content: attr(data-title);
            position: absolute;
            left: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            white-space: nowrap;
            z-index: 1000;
            opacity: 0.9;
        }

        [dir="rtl"] .sidebar.collapsed .nav-link:hover::after {
            left: auto;
            right: 70px;
        }
        
        .sidebar-expand-btn {
            border-bottom: 1px solid #dee2e6;
        }

        
        .main-content {
            transition: all 0.3s ease;
        }
        
        .main-content.expanded {
            flex: 0 0 calc(100% - 60px) !important;
            max-width: calc(100% - 60px) !important;
        }
        
        [dir="rtl"] .main-content.expanded {
            flex: 0 0 calc(100% - 60px) !important;
            max-width: calc(100% - 60px) !important;
        }
        
        
        .container-fluid.sidebar-closed .row {
            margin-left: 0;
            margin-right: 0;
        }
        
        .container-fluid.sidebar-closed .main-content {
            padding-left: 2rem;
            padding-right: 2rem;
        }
        
        @media (max-width: 768px) {
            .container-fluid.sidebar-closed .main-content {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 280px;
                z-index: 1050;
                transition: left 0.3s ease;
                height: 100vh;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .sidebar.collapsed {
                left: -100% !important;
                width: 280px !important;
            }
            
            #mainContent {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            .main-content.expanded {
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }
        }

        
        @media print {
            .navbar,
            .sidebar,
            nav,
            .breadcrumb-wrapper {
                display: none !important;
            }
            
            .main-content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            
            .container-fluid {
                margin: 0 !important;
                padding: 0 !important;
            }
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: #f5f6f8;
            color: #172033;
        }

        /* ========== NAVBAR ========== */
        .main-header {
            min-height: 68px;
            padding: 0;
            background: #ffffff;
            border-bottom: 1px solid #e6e9ee;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
            z-index: 1030;
        }
        .app-navbar {
            min-height: 68px;
            padding: 0 20px;
            gap: 16px;
        }
        .app-navbar__brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .app-navbar__brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0;
            margin: 0;
            text-decoration: none;
        }
        .app-navbar__brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #1f4b99;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .app-navbar__brand-name {
            font-size: 18px;
            font-weight: 700;
            color: #162033;
            letter-spacing: -0.01em;
            white-space: nowrap;
        }
        .app-navbar__collapse {
            gap: 16px;
        }
        .app-navbar__nav {
            align-items: center;
            gap: 4px;
        }
        .app-navbar__link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 6px;
            color: #5b6575;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .app-navbar__link:hover {
            color: #1f4b99;
            background: #f3f6fa;
        }
        .app-navbar__actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-inline-start: auto;
        }
        .app-navbar__user {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding-inline-end: 14px;
            margin-inline-end: 4px;
            border-inline-end: 1px solid #e6e9ee;
            min-width: 0;
        }
        .app-navbar__user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #eef3f9;
            color: #1f4b99;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
            text-transform: uppercase;
        }
        .app-navbar__user-name {
            font-size: 13px;
            font-weight: 600;
            color: #344054;
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .app-navbar__divider {
            width: 1px;
            height: 24px;
            background: #e6e9ee;
        }
        .app-navbar__control {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 12px;
            border-radius: 7px;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #4b5565;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Tajawal', sans-serif;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .app-navbar__control:hover {
            background: #f7f9fb;
            border-color: #c8d3e0;
            color: #162033;
        }
        .app-navbar__control:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(31, 75, 153, 0.08);
        }
        .app-navbar__control--icon {
            width: 38px;
            padding: 0;
            justify-content: center;
        }
        .app-navbar__control--logout {
            color: #667085;
        }
        .app-navbar__control--logout:hover {
            color: #b42318;
            border-color: #f2d6d3;
            background: #fdf8f7;
        }
        .app-navbar__icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 7px;
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #4b5565;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .app-navbar__toggler {
            border: 1px solid #dbe1ea;
            padding: 6px 10px;
            border-radius: 7px;
        }
        .app-navbar__toggler:focus { box-shadow: none; }
        .app-navbar__dropdown {
            border: 1px solid #e6e9ee;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(16, 24, 40, 0.08);
            padding: 6px;
            min-width: 180px;
            margin-top: 8px !important;
        }
        .app-navbar__dropdown .dropdown-item {
            border-radius: 6px;
            padding: 9px 10px;
            font-size: 13px;
            font-weight: 500;
            color: #344054;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .app-navbar__dropdown .dropdown-item:hover {
            background: #f5f7fa;
            color: #162033;
        }
        .app-navbar__dropdown .dropdown-item.active {
            background: #eef3fb;
            color: #1f4b99;
            font-weight: 600;
        }
        .app-navbar__dropdown .lang-code {
            width: 28px;
            height: 22px;
            border-radius: 4px;
            background: #f2f4f7;
            color: #667085;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }
        .app-navbar__dropdown .dropdown-item.active .lang-code {
            background: #dfe9f8;
            color: #1f4b99;
        }
        @media (max-width: 991.98px) {
            .app-navbar { padding: 10px 14px; }
            .app-navbar__collapse {
                padding-top: 14px;
                margin-top: 10px;
                border-top: 1px solid #eaedf1;
            }
            .app-navbar__actions {
                margin-inline-start: 0;
                margin-top: 12px;
                flex-wrap: wrap;
                align-items: stretch;
            }
            .app-navbar__user {
                width: 100%;
                border-inline-end: 0;
                padding-inline-end: 0;
                margin-inline-end: 0;
                padding-bottom: 10px;
                margin-bottom: 2px;
                border-bottom: 1px solid #eaedf1;
            }
            .app-navbar__control-label { display: inline; }
        }

        .sidebar {
            background: #12283a;
            padding: 1.25rem 0.75rem;
            border-inline-end: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-header {
            color: #f3f7fa;
            border-color: rgba(255, 255, 255, 0.12) !important;
            padding-top: 0.5rem;
            padding-bottom: 1rem !important;
        }

        .sidebar-header h6 {
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #91a8b8;
        }

        .sidebar a.nav-link {
            min-height: 44px;
            margin: 0.2rem 0;
            padding: 0.7rem 0.9rem;
            border-radius: 0.7rem;
            color: #bed0dc;
            font-size: 0.95rem;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .sidebar a.nav-link i {
            width: 1.35rem;
            margin-inline-end: 0.65rem;
            color: #8ea8b8;
            font-size: 0.95rem;
            text-align: center;
        }

        .sidebar a.nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar a.nav-link:hover i,
        .sidebar a.nav-link.active i {
            color: #66d0bb;
        }

        .sidebar a.nav-link.active {
            color: #fff;
            background: linear-gradient(100deg, rgba(28, 137, 128, 0.34), rgba(28, 137, 128, 0.12));
            box-shadow: inset 3px 0 #46c5ad;
        }

        [dir="rtl"] .sidebar a.nav-link.active {
            box-shadow: inset -3px 0 #46c5ad;
        }

        .sidebar-close-btn {
            color: #bed0dc;
            border-color: rgba(255, 255, 255, 0.2);
        }

        .main-content {
            min-height: calc(100vh - 68px);
            padding-top: 1.75rem !important;
            padding-bottom: 2.5rem !important;
        }

        body:not(.dark-mode) .main-content .card {
            border: 1px solid #e7edf2;
            border-radius: 0.9rem;
            box-shadow: 0 6px 22px rgba(21, 43, 62, 0.045);
        }

        body:not(.dark-mode) .main-content .card-header {
            background: #fff;
            border-bottom-color: #edf1f4;
        }

        body:not(.dark-mode) .main-content .table thead th {
            color: #607486;
            background: #f7f9fb;
            font-size: 0.84rem;
            font-weight: 700;
        }

        body:not(.dark-mode) .main-content .form-control:focus,
        body:not(.dark-mode) .main-content .form-select:focus {
            border-color: #16877e;
            box-shadow: 0 0 0 0.2rem rgba(22, 135, 126, 0.14);
        }

        @media (max-width: 768px) {
            .main-header {
                padding-inline: 0.85rem;
            }

            .main-content {
                padding-top: 1.25rem !important;
            }
        }

    </style>
</head>
<body >
    @include('layouts.navbar')



    <div class="container-fluid" id="mainContainer">
        <div class="row">
            @include('layouts.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4 main-content" id="mainContent">
                @include('partials.alerts')
                    @include('layouts.breadcrumb')
                @yield('content')
            </main>
        </div>
    </div>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @stack('scripts')

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const languageLinks = document.querySelectorAll('a[href*="lang/"]');
            languageLinks.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    // إضافة مؤشر تحميل
                    document.body.style.cursor = 'wait';

                    // إعادة تحميل الصفحة بعد تغيير اللغة
                    setTimeout(function() {
                        window.location.reload();
                    }, 500);
                });
            });
        });


        window.currentLocale = '{{ session("locale", app()->getLocale()) }}';

        // ===================================
        // Dark Mode Toggle Function
        // ===================================
        (function() {
            'use strict';
            
            const STORAGE_KEY = 'darkMode';
            const CLASS_NAME = 'dark-mode';
            
            // تحميل الحالة المحفوظة أو استخدام تفضيلات النظام
            function getInitialMode() {
                const saved = localStorage.getItem(STORAGE_KEY);
                if (saved) return saved === 'enabled';
                
                // استخدام تفضيلات النظام كافتراضي
                return window.matchMedia('(prefers-color-scheme: dark)').matches;
            }
            
            // إصلاح العناصر الديناميكية - إزالة الألوان الثابتة
            function fixDynamicElements() {
                const isDark = document.body.classList.contains(CLASS_NAME);
                if (!isDark) return;
                
                // إزالة text-dark من العناصر الديناميكية
                document.querySelectorAll('.text-dark').forEach(el => {
                    if (!el.closest('.table-dark')) {
                        el.classList.remove('text-dark');
                    }
                });
                
                // إزالة bg-light من العناصر الديناميكية
                document.querySelectorAll('.bg-light').forEach(el => {
                    if (!el.closest('.table-dark')) {
                        el.classList.remove('bg-light');
                        el.classList.add('bg-dark-mode');
                    }
                });
                
                // إزالة bg-white من العناصر الديناميكية
                document.querySelectorAll('.bg-white').forEach(el => {
                    if (!el.closest('.table-dark')) {
                        el.classList.remove('bg-white');
                    }
                });
            }
            
            // تطبيق Dark Mode
            function applyDarkMode(enabled) {
                document.body.classList.toggle(CLASS_NAME, enabled);
                localStorage.setItem(STORAGE_KEY, enabled ? 'enabled' : 'disabled');
                
                // تحديث الأيقونة
                const icon = document.getElementById('darkModeIcon');
                if (icon) {
                    icon.className = enabled ? 'fas fa-sun' : 'fas fa-moon';
                }
                
                // إصلاح العناصر الديناميكية
                setTimeout(fixDynamicElements, 100);
            }
            
            // مراقبة التغييرات في DOM للعناصر الديناميكية
            function observeDOMChanges() {
                const observer = new MutationObserver(function(mutations) {
                    let needsFix = false;
                    mutations.forEach(function(mutation) {
                        if (mutation.addedNodes.length > 0) {
                            needsFix = true;
                        }
                    });
                    if (needsFix) {
                        fixDynamicElements();
                    }
                });
                
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            }
            
            // تهيئة عند تحميل الصفحة
            document.addEventListener('DOMContentLoaded', function() {
                const isDark = getInitialMode();
                applyDarkMode(isDark);
                
                // بدء مراقبة التغييرات
                observeDOMChanges();
                
                // إضافة مستمع للزر
                const toggle = document.getElementById('darkModeToggle');
                if (toggle) {
                    toggle.addEventListener('click', function() {
                        const newState = !document.body.classList.contains(CLASS_NAME);
                        applyDarkMode(newState);
                    });
                }
            });
            
            // الاستماع لتغييرات تفضيلات النظام (اختياري)
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)');
            systemPrefersDark.addEventListener('change', (e) => {
                // فقط إذا لم يكن المستخدم قد اختار يدوياً
                if (!localStorage.getItem(STORAGE_KEY)) {
                    applyDarkMode(e.matches);
                }
            });
        })();

        // Toggle Sidebar Function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarMenu');
            const mainContent = document.getElementById('mainContent');
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile) {
                // Mobile behavior
                if (sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                } else {
                    sidebar.classList.add('show');
                }
            } else {
                // Desktop behavior
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('expanded');
                    localStorage.setItem('sidebarState', 'open');
                } else {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                    localStorage.setItem('sidebarState', 'closed');
                }
            }
        }

        // Restore sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebarMenu');
            const mainContent = document.getElementById('mainContent');
            const savedState = localStorage.getItem('sidebarState');
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile) {
                // Mobile: sidebar hidden by default
                sidebar.classList.remove('show');
            } else {
                // Desktop: restore saved state
                if (savedState === 'closed') {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                }
            }
        });
    </script>
</body>
</html>
