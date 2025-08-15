<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // 1. تحديد اللغة (الأولوية: الجلسة > الافتراضي)
        $locale = $this->determineLocale();

        // 2. تعيين اللغة بشكل كامل
        $this->setApplicationLocale($locale);

        // 3. مشاركة المتغيرات مع العروض
        $this->shareViewVariables($locale);

        // 4. تسجيل معلومات التصحيح
        $this->logDebugInfo($locale);

        return $next($request);
    }

    protected function determineLocale()
    {
        $locale = Session::get('locale', config('app.locale', 'ar'));

        // اللغات المدعومة مع اللغة الافتراضية لكل حالة
        $supportedLocales = [
            'en' => 'en', // الإنجليزية
            'ar' => 'ar', // العربية
            'ur' => 'ur', // الأوردية
            'hi' => 'hi'  // الهندية
        ];

        return $supportedLocales[$locale] ?? 'ar';
    }

    protected function setApplicationLocale($locale)
    {
        // تعيين اللغة في جميع المستويات المطلوبة
        App::setLocale($locale);
        Session::put('locale', $locale);
        config(['app.locale' => $locale]);

        // حل خاص لضمان عمل مترجم التحقق
        $translator = app('translator');
        $translator->setLocale($locale);

        // إعادة تحميل مصفوفة التحقق متعددة اللغات
        if (method_exists($translator, 'load')) {
            $translator->load('*', '*', $locale);
        }
    }

    protected function shareViewVariables($locale)
    {
        view()->share([
            'currentLocale' => $locale,
            'isRTL' => in_array($locale, ['ar', 'ur']), // العربية والأوردية RTL
            'direction' => in_array($locale, ['ar', 'ur']) ? 'rtl' : 'ltr',
            'availableLocales' => [
                'en' => 'English',
                'ar' => 'العربية',
                'ur' => 'اردو',
                'hi' => 'हिन्दी'
            ]
        ]);
    }

    protected function logDebugInfo($locale)
    {
        \Log::debug('Locale Settings:', [
            'Browser Locale' => $this->getBrowserLocale(),
            'Selected Locale' => $locale,
            'Session Locale' => Session::get('locale'),
            'App Locale' => App::getLocale(),
            'Config Locale' => config('app.locale'),
            'Translator Locale' => app('translator')->getLocale(),
            'Validation Test' => __('validation.required', ['attribute' => 'email'])
        ]);
    }

    protected function getBrowserLocale()
    {
        return Request::server('HTTP_ACCEPT_LANGUAGE') ?
               substr(Request::server('HTTP_ACCEPT_LANGUAGE'), 0, 2) : null;
    }
}
