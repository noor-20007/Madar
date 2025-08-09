<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // التحقق من وجود لغة في الجلسة
        if (session()->has('locale')) {
            $locale = session('locale');
        } else {
            // استخدام اللغة الافتراضية من الإعدادات
            $locale = config('app.locale', 'ar');
        }
        
        // التحقق من أن اللغة مدعومة
        if (!in_array($locale, ['en', 'ar'])) {
            $locale = 'ar';
        }
        
        // تعيين اللغة للتطبيق
        app()->setLocale($locale);
        
        // تحديث إعدادات التطبيق
        config(['app.locale' => $locale]);
        
        // إضافة متغير للعرض
        view()->share('currentLocale', $locale);
        
        // إضافة متغيرات إضافية
        view()->share('isRTL', $locale === 'ar');
        view()->share('direction', $locale === 'ar' ? 'rtl' : 'ltr');
        
        // إضافة debug log
        \Log::info("Middleware - Current locale: " . $locale);
        \Log::info("Middleware - Session locale: " . session('locale'));
        \Log::info("Middleware - App locale: " . app()->getLocale());
        
        return $next($request);
    }
}