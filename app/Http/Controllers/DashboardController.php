<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\WorkItem;
use App\Models\DailyProgress;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // إجمالي الكميات المستهدفة لكل البنود في كل المشاريع
            $target = \DB::table('project_items')->sum('total_quantity') ?? 0;
            // إجمالي الكميات المنفذة لكل البنود في كل المشاريع
            $executed = DailyProgress::sum('quantity') ?? 0;
            $progress = ($target > 0) ? round(($executed / $target) * 100) : 0;

            $projectsCount = Project::count();
            $itemsCount = WorkItem::count();
            $dailyFormsCount = DailyProgress::distinct('progress_date')->count();
            
            return view('dashboard', compact('progress', 'projectsCount', 'itemsCount', 'dailyFormsCount'));
        } catch (\Exception $e) {
            // في حالة حدوث خطأ، استخدم قيم افتراضية
            $progress = 0;
            $projectsCount = 0;
            $itemsCount = 0;
            $dailyFormsCount = 0;
            
            return view('dashboard', compact('progress', 'projectsCount', 'itemsCount', 'dailyFormsCount'));
        }
    }
}