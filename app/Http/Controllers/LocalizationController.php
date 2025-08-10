<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocalizationController extends Controller
{
    public function switch($locale)
    {
        // التحقق من أن اللغة مدعومة
        if (!in_array($locale, ['en', 'ar', 'ur', 'hi'])) {
            return redirect()->back()->with('error', __('general.invalid_language'));
        }

        // حفظ اللغة في الجلسة
        session(['locale' => $locale]);
        
        // تعيين اللغة للتطبيق فوراً
        app()->setLocale($locale);
        
        // تحديث إعدادات التطبيق
        config(['app.locale' => $locale]);
        
        // إضافة debug log
        \Log::info("Language changed to: " . $locale);
        \Log::info("Session locale: " . session('locale'));
        \Log::info("App locale: " . app()->getLocale());
        
        // إعادة توجيه إلى الصفحة الرئيسية لضمان تحديث كامل
        return redirect('/')->with('success', __('general.language_changed'));
    }
}