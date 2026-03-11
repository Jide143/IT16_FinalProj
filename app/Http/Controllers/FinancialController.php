<?php

namespace App\Http\Controllers;

use App\Models\FinancialRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinancialController extends Controller
{
    public function dashboard(): View
    {
        $today = Carbon::now()->toDateString();
        
        $dailyIncome = FinancialRecord::where('type', 'income')
            ->whereDate('record_date', $today)
            ->sum('amount');
        
        $dailyExpense = FinancialRecord::where('type', 'expense')
            ->whereDate('record_date', $today)
            ->sum('amount');

        $weeklyIncome = FinancialRecord::where('type', 'income')
            ->where('record_date', '>=', Carbon::now()->startOfWeek())
            ->sum('amount');

        $monthlyIncome = FinancialRecord::where('type', 'income')
            ->where('record_date', '>=', Carbon::now()->startOfMonth())
            ->sum('amount');

        return view('financial.dashboard', compact('dailyIncome', 'dailyExpense', 'weeklyIncome', 'monthlyIncome'));
    }

    public function dailyReport(): View
    {
        $records = FinancialRecord::whereDate('record_date', Carbon::now())
            ->orderBy('record_date', 'desc')
            ->get();

        $income = $records->where('type', 'income')->sum('amount');
        $expense = $records->where('type', 'expense')->sum('amount');
        $profit = $income - $expense;

        return view('financial.daily', compact('records', 'income', 'expense', 'profit'));
    }

    public function printDailyReport(): View
    {
        $records = FinancialRecord::whereDate('record_date', Carbon::now())
            ->orderBy('record_date', 'desc')
            ->get();

        $income = $records->where('type', 'income')->sum('amount');
        $expense = $records->where('type', 'expense')->sum('amount');
        $profit = $income - $expense;

        return view('financial.print-daily', compact('records', 'income', 'expense', 'profit'));
    }

    public function weeklyReport(): View
    {
        $startDate = Carbon::now()->startOfWeek();
        $endDate = Carbon::now()->endOfWeek();

        $records = FinancialRecord::whereBetween('record_date', [$startDate, $endDate])
            ->orderBy('record_date', 'desc')
            ->get();

        $income = $records->where('type', 'income')->sum('amount');
        $expense = $records->where('type', 'expense')->sum('amount');
        $profit = $income - $expense;

        return view('financial.weekly', compact('records', 'income', 'expense', 'profit', 'startDate', 'endDate'));
    }

    public function monthlyReport(): View
    {
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $records = FinancialRecord::whereBetween('record_date', [$startDate, $endDate])
            ->orderBy('record_date', 'desc')
            ->get();

        $income = $records->where('type', 'income')->sum('amount');
        $expense = $records->where('type', 'expense')->sum('amount');
        $profit = $income - $expense;

        return view('financial.monthly', compact('records', 'income', 'expense', 'profit', 'startDate', 'endDate'));
    }

    public function yearlyReport(): View
    {
        $startDate = Carbon::now()->startOfYear();
        $endDate = Carbon::now()->endOfYear();

        $records = FinancialRecord::whereBetween('record_date', [$startDate, $endDate])
            ->orderBy('record_date', 'desc')
            ->get();

        $income = $records->where('type', 'income')->sum('amount');
        $expense = $records->where('type', 'expense')->sum('amount');
        $profit = $income - $expense;

        return view('financial.yearly', compact('records', 'income', 'expense', 'profit', 'startDate', 'endDate'));
    }

    public function categoryReport(): View
    {
        $incomeByCategory = FinancialRecord::where('type', 'income')
            ->groupBy('category')
            ->selectRaw('category, SUM(amount) as total, COUNT(*) as count')
            ->get();

        $expenseByCategory = FinancialRecord::where('type', 'expense')
            ->groupBy('category')
            ->selectRaw('category, SUM(amount) as total, COUNT(*) as count')
            ->get();

        return view('financial.category', compact('incomeByCategory', 'expenseByCategory'));
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'record_date' => 'required|date',
        ]);

        FinancialRecord::create($validated);

        return back()->with('success', 'Financial record added successfully!');
    }
}
