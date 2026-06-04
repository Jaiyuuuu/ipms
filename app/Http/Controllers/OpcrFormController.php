<?php

namespace App\Http\Controllers;

use App\Models\OpcrForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpcrFormController extends Controller
{
    // ---------------------------------------------------------
    // 1. SUBMISSION METHODS (Ratees)
    // ---------------------------------------------------------
    public function myForms()
    {
        $forms = OpcrForm::where('user_id', Auth::id())->latest()->get();
        return view('opcr.my-forms', compact('forms'));
    }

    public function create()
    {
        return view('opcr.shared-form', ['form' => new OpcrForm(), 'action' => 'create']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'office_name' => 'required|string', 'period' => 'required|string',
        ]);

        // Dynamically grab all inputs
        $allInputs = $request->except(['_token', 'save_type', 'office_name', 'period']);
        
        // Handle file uploads for MOV
        foreach ($allInputs as $key => $value) {
            if ($request->hasFile($key)) {
                $data[$key] = $request->file($key)->store('opcr_evidence', 'public');
            } else {
                $data[$key] = $value;
            }
        }

        $data['user_id'] = Auth::id();
        $role = Auth::user()->role;
        $targetStatus = 'Draft';

        if ($request->input('save_type') === 'submit') {
            $data['submitted_at'] = now();
            switch ($role) {
                case 'head': $targetStatus = 'Pending Dean Approval'; break;
                case 'supervisor': $targetStatus = 'Pending Director Approval'; break;
                case 'dean': 
                case 'director': $targetStatus = 'Pending VP Approval'; break;
                case 'vp': $targetStatus = 'Pending President Approval'; break;
                case 'president': $targetStatus = 'Approved'; $data['reviewed_at'] = now(); break; 
            }
        }

        $data['status'] = $targetStatus;
        OpcrForm::create($data);

        return redirect()->route($role . '.opcr.my_forms')->with('success', 'OPCR processed successfully.');
    }

    public function show(OpcrForm $form)
    {
        return view('opcr.show', compact('form'));
    }

    // ---------------------------------------------------------
    // 2. REVIEW ENGINE (Raters)
    // ---------------------------------------------------------
    public function reviewQueue()
    {
        $role = Auth::user()->role;
        $targetStatus = '';
        
        // Determine what this user is authorized to review
        switch ($role) {
            case 'dean': $targetStatus = 'Pending Dean Approval'; break;
            case 'director': $targetStatus = 'Pending Director Approval'; break;
            case 'vp': $targetStatus = 'Pending VP Approval'; break;
            case 'president': $targetStatus = 'Pending President Approval'; break;
            default: abort(403);
        }

        $forms = OpcrForm::with('user')->where('status', $targetStatus)->latest()->get();
        return view('opcr.queue', compact('forms', 'role'));
    }

    public function review(OpcrForm $form)
    {
        // Simple security: Check if form is still pending
        if (!str_contains($form->status, 'Pending')) abort(403, 'Form already reviewed.');
        return view('opcr.review', compact('form'));
    }

    public function submitReview(Request $request, OpcrForm $form)
    {
        $request->validate(['decision' => 'required|in:approve,reject', 'reviewer_remarks' => 'required|string']);
        $role = Auth::user()->role;

        if ($request->decision === 'reject') {
            $form->update([
                'status' => 'Rejected by ' . ucfirst($role),
                'reviewer_id' => Auth::id(),
                'reviewer_remarks' => $request->reviewer_remarks,
                'reviewed_at' => now(),
            ]);
            return redirect()->route($role . '.opcr.index')->with('error', 'OPCR returned for revision.');
        }

        // Compute Q, E, T Averages for Core and Support
        $updateData = [];
        $allRowAverages = [];

        // Compute Core
        for ($i = 1; $i <= 3; $i++) {
            $q = $request->input("core_{$i}_q"); $e = $request->input("core_{$i}_e"); $t = $request->input("core_{$i}_t");
            if ($q || $e || $t) {
                $valid = array_filter([$q, $e, $t], fn($v) => is_numeric($v));
                $avg = count($valid) > 0 ? array_sum($valid) / count($valid) : 0;
                $updateData["core_{$i}_q"] = $q; $updateData["core_{$i}_e"] = $e; $updateData["core_{$i}_t"] = $t; $updateData["core_{$i}_a"] = $avg;
                $allRowAverages[] = $avg;
            }
        }
        
        // Compute Support
        for ($i = 1; $i <= 2; $i++) {
            $q = $request->input("supp_{$i}_q"); $e = $request->input("supp_{$i}_e"); $t = $request->input("supp_{$i}_t");
            if ($q || $e || $t) {
                $valid = array_filter([$q, $e, $t], fn($v) => is_numeric($v));
                $avg = count($valid) > 0 ? array_sum($valid) / count($valid) : 0;
                $updateData["supp_{$i}_q"] = $q; $updateData["supp_{$i}_e"] = $e; $updateData["supp_{$i}_t"] = $t; $updateData["supp_{$i}_a"] = $avg;
                $allRowAverages[] = $avg;
            }
        }

        // Final Rating (Convert 5-point scale to percentage, e.g., 5 = 100%, 4 = 80%)
        $grandAverage = count($allRowAverages) > 0 ? array_sum($allRowAverages) / count($allRowAverages) : 0;
        $finalPercentage = $grandAverage * 20;

        // Route to Next Level
        $nextStatus = 'Approved';
        if ($role === 'dean' || $role === 'director') $nextStatus = 'Pending VP Approval';
        if ($role === 'vp') $nextStatus = 'Pending President Approval';

        $updateData = array_merge($updateData, [
            'status' => $nextStatus,
            'final_rating' => $finalPercentage,
            'reviewer_id' => Auth::id(),
            'reviewer_remarks' => $request->reviewer_remarks,
            'reviewed_at' => now(),
        ]);

        $form->update($updateData);
        return redirect()->route($role . '.opcr.index')->with('success', 'OPCR officially rated and endorsed.');
    }
}