<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\WorkItem;
use App\Models\ProjectItem;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('client')
            ->withCount('items')
            ->latest()
            ->get();
            
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $clients = Client::all();
        $workItems = WorkItem::all();
        return view('projects.create', compact('clients', 'workItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'items' => 'required|array|min:1',
            'items.*.work_item_id' => 'required|exists:work_items,id',
            'items.*.total_quantity' => 'required|numeric|min:0.01',
        ]);

        // إنشاء المشروع
        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'client_id' => $validated['client_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'active'
        ]);

        // إضافة بنود المشروع
        foreach ($request->items as $item) {
            $startDate = $validated['start_date'];
            $endDate = $validated['end_date'];
            $days = $startDate && $endDate ? Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1 : 1;
            $dailyQuantity = $item['total_quantity'] / max($days, 1);

            ProjectItem::create([
                'project_id' => $project->id,
                'work_item_id' => $item['work_item_id'],
                'total_quantity' => $item['total_quantity'],
                'completed_quantity' => 0,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'daily_quantity' => round($dailyQuantity, 2),
                'completion_percentage' => 0
            ]);
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', 'تم إضافة المشروع بنجاح');
    }

    public function show(Project $project)
    {
        $project->load([
            'client',
            'items.workItem',
            'items.dailyProgress' => function($query) {
                $query->orderBy('progress_date', 'desc')->limit(5);
            },
            'dailyProgress.employee'
        ]);

        $employees = Employee::all();
        
        return view('projects.show', compact('project', 'employees'));
    }

    public function edit(Project $project)
    {
        $project->load('items.workItem');
        $clients = Client::all();
        $workItems = WorkItem::all();
        
        return view('projects.edit', compact('project', 'clients', 'workItems'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'status' => 'required|in:active,completed,pending',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', 'تم تحديث المشروع بنجاح');
    }

    public function destroy(Project $project)
    {
        // حذف البنود المرتبطة أولاً
        $project->items()->delete();
        
        // ثم حذف المشروع
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'تم حذف المشروع وبنوده بنجاح');
    }

    public function exportExcel(Project $project)
    {
        // سيتم تنفيذه لاحقاً
    }

    public function exportPDF(Project $project)
    {
        // سيتم تنفيذه لاحقاً
    }

    public function progress(Project $project)
    {
        $project->load([
            'client',
            'items.workItem',
            'items.dailyProgress.employee'
        ]);

        // حساب التقدم لكل بند
        foreach ($project->items as $item) {
            $totalCompleted = $item->dailyProgress->sum('quantity');
            $item->completed_quantity = $totalCompleted;
            $item->progress_percentage = $item->total_quantity > 0 ? round(($totalCompleted / $item->total_quantity) * 100, 2) : 0;
        }

        // حساب التقدم العام للمشروع
        $totalProjectQuantity = $project->items->sum('total_quantity');
        $totalCompletedQuantity = $project->items->sum('completed_quantity');
        $projectProgress = $totalProjectQuantity > 0 ? round(($totalCompletedQuantity / $totalProjectQuantity) * 100, 2) : 0;

        return view('projects.progress', compact('project', 'projectProgress'));
    }
}