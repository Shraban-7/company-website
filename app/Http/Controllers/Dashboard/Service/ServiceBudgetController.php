<?php

namespace App\Http\Controllers\Dashboard\Service;
use App\Http\Controllers\Controller;
use App\Models\ServiceBudget;
use Illuminate\Http\Request;

class ServiceBudgetController extends Controller
{
    public function index()
    {
        $budgets = ServiceBudget::all();

        return view('admin.service.budgets', compact('budgets'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'range_from' => 'required|string|max:255',
            'range_to' => 'required|string|max:255',
        ]);

        ServiceBudget::create([
            'title' => $request->title,
            'range_from' => $request->range_from,
            'range_to' => $request->range_to,
        ]);

        return redirect()->back()->with('success', 'Budget added successfully');
    }

    public function update(Request $request, ServiceBudget $budget)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'range_from' => 'required|string|max:255',
            'range_to' => 'required|string|max:255',
        ]);

        $budget->update($data);

        return redirect()->back()->with('success', 'Budget updated successfully');
    }

    public function destroy(ServiceBudget $budget)
    {
        try {

            $budget->delete();

            return redirect()->back()->with('success', 'Budget deleted successfully');

        } catch (\Throwable $th) {

            return redirect()->back()->with('error', $th->getMessage());
        }
    }
}