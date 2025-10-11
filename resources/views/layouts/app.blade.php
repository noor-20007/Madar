<!DOCTYPE html>
<html lang="{{ $currentLocale ?? session('locale', app()->getLocale()) }}" dir="{{ $direction ?? (session('locale', app()->getLocale()) == 'ar' ? 'rtl' : 'ltr') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ __('general.system_name') }}</title>
       <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap{{ ($currentLocale ?? session('locale', app()->getLocale())) == 'ar' ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<!-- في قسم head -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('styles')
    <style>


    .sidebar {
    background: #fff;
    min-height: 100vh;
    box-shadow: 2px 0 8px rgba(0,0,0,0.05);
    padding: 20px 0;
}

.sidebar a {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #555;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 8px;
    margin: 5px 10px;
}

.sidebar a i {
    margin-right: 12px;
    font-size: 18px;
}

.sidebar a:hover {
    background: #f0f7ff;
    color: #0d6efd;
}

.sidebar a.active {
    background: linear-gradient(90deg, #0d6efd, #3b82f6);
    color: #fff !important;
}
.navbar {
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
/* .navbar .btn {
    background: #0d6efd;
    color: #fff;
    border-radius: 8px;
    /* padding: 6px 14px; */
}

.navbar .btn:hover {
    background: #0b5ed7;
} */

        /* RTL Support for Navbar */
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

        /* Language dropdown styling */
        .navbar-nav .dropdown-menu {
            min-width: 120px;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item.active {
            background-color: #007bff;
            color: white;
        }

        .dropdown-item.active:hover {
            background-color: #0056b3;
        }

        /* RTL support for icons in dropdown */
        [dir="rtl"] .dropdown-item .me-2 {
            margin-right: 0 !important;
            margin-left: 0.5rem !important;
        }

        /* Ensure proper spacing for dropdown items */
        .dropdown-item i {
            width: 16px;
            text-align: center;
        }


    </style>
</head>
<body >
    @include('layouts.navbar')

    <div class="container-fluid">
        <div class="row">
            @include('layouts.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @include('partials.alerts')
                    @include('layouts.breadcrumb')
                @yield('content')
            </main>
        </div>
    </div>

    @include('layouts.footer')

     <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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



 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </script>
</body>
</html>
