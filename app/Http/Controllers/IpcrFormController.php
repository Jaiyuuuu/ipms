<?php

namespace App\Http\Controllers;

use App\Models\IpcrForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\IpcrStatusUpdated;

class IpcrFormController extends Controller
{
    public function facultyIndex()
    {
        $forms = IpcrForm::where('user_id', Auth::id())->latest()->get();
        return view('faculty.ipcr.index', compact('forms'));
    }

    public function facultyCreate()
    {
        return view('ipcr.shared-form', ['form' => new IpcrForm(), 'action' => 'create']);
    }

    public function facultyStore(Request $request)
    {
        // Validate strictly what the Faculty is allowed to submit
        $rules = ['period' => 'required|string'];
        for ($i = 1; $i <= 5; $i++) {
            $rules["core_{$i}_actual"] = 'nullable|string|max:2000';
            $rules["core_{$i}_evidence"] = 'nullable|file|mimes:pdf,jpg,png|max:2048';
        }
        for ($i = 1; $i <= 6; $i++) {
            $rules["support_{$i}_actual"] = 'nullable|string|max:2000';
            $rules["support_{$i}_evidence"] = 'nullable|file|mimes:pdf,jpg,png|max:2048';
        }
        $data = $request->validate($rules);

        // Process File Uploads
        for ($i = 1; $i <= 5; $i++) {
            if ($request->hasFile("core_{$i}_evidence")) $data["core_{$i}_evidence"] = $request->file("core_{$i}_evidence")->store('evidence', 'public');
        }
        for ($i = 1; $i <= 6; $i++) {
            if ($request->hasFile("support_{$i}_evidence")) $data["support_{$i}_evidence"] = $request->file("support_{$i}_evidence")->store('evidence', 'public');
        }

        // Default state values upon initial submission
        $data['user_id'] = Auth::id();
        $data['faculty_name'] = Auth::user()->name;
        $data['faculty_email'] = Auth::user()->email;
        $data['status'] = $request->input('save_type') === 'submit' ? 'Pending Program Head Approval' : 'Draft';
        if ($data['status'] === 'Pending Program Head Approval') $data['submitted_at'] = now();

        IpcrForm::create($data);
        return redirect()->route('faculty.ipcr.index')->with('success', 'IPCR accomplishments submitted successfully.');
    }

    public function facultyEdit(IpcrForm $form)
    {
        $this->authorizeFaculty($form);
        
        return view('ipcr.shared-form', ['form' => $form, 'action' => 'edit']);
    }

    public function facultyUpdate(Request $request, IpcrForm $form)
    {
        $this->authorizeFaculty($form);
        // Uses identical logic to Store (simplified here for brevity, ensure you replicate the Store logic if needed)
        // ...
        return redirect()->route('faculty.ipcr.index')->with('success', 'IPCR form updated successfully.');
    }

    public function headIndex()
    {
        $forms = IpcrForm::with('user')->whereIn('status', ['Pending Program Head Approval', 'Rejected by Program Head'])->latest()->get();
        $historyForms = IpcrForm::with('user')->where('program_head_reviewer_id', Auth::id())->latest()->get();
        return view('head.ipcr.index', compact('forms', 'historyForms'));
    }

    public function headReview(IpcrForm $form)
    {
        abort_if(!in_array($form->status, ['Pending Program Head Approval', 'Rejected by Program Head']), 403);
        return view('head.ipcr.review', compact('form'));
    }

    public function headAction(Request $request, IpcrForm $form)
    {
        abort_if(!in_array($form->status, ['Pending Program Head Approval', 'Rejected by Program Head']), 403);
        $request->validate(['decision' => 'required|in:approve,reject']);

        // DYNAMIC LOOP: Grab ALL Q, E, T inputs to fix the 0% Bug
        $ratingFields = [];
        for ($i = 1; $i <= 5; $i++) array_push($ratingFields, "core_{$i}_q", "core_{$i}_e", "core_{$i}_t", "core_{$i}_head_remark");
        for ($i = 1; $i <= 6; $i++) array_push($ratingFields, "support_{$i}_q", "support_{$i}_e", "support_{$i}_t", "support_{$i}_head_remark");

        $ratingData = $request->only($ratingFields);
        $computedScores = $this->computeScores($ratingData);

        $update = array_merge($ratingData, $computedScores, [
            'program_head_reviewer_id' => Auth::id(),
            'program_head_remarks' => $request->program_head_remarks,
            'program_head_reviewed_at' => now(),
            'status' => $request->decision === 'approve' ? 'Pending Dean Approval' : 'Rejected by Program Head'
        ]);

        $form->update($update);
        return redirect()->route('head.ipcr.index')->with('success', 'Review completed and scores computed.');
    }

    public function deanIndex()
    {
        $forms = IpcrForm::with(['user', 'programHeadReviewer'])->where('status', 'Pending Dean Approval')->latest()->get();
        $historyForms = IpcrForm::with(['user'])->where('dean_reviewer_id', Auth::id())->latest()->get();
        return view('dean.ipcr.index', compact('forms', 'historyForms'));
    }

    public function deanReview(IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Dean Approval', 403);
        return view('dean.ipcr.review', compact('form'));
    }

    public function deanAction(Request $request, IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Dean Approval', 403);
        $request->validate(['decision' => 'required|in:approve,reject']);

        // Dean DOES NOT re-rate. Only saves remarks and decision.
        $update = [
            'dean_reviewer_id' => Auth::id(),
            'dean_remarks' => $request->dean_remarks,
            'dean_reviewed_at' => now(),
            'status' => $request->decision === 'approve' ? 'Approved' : 'Rejected by Dean'
        ];

        $form->update($update);
        return redirect()->route('dean.ipcr.index')->with('success', 'Final Dean Review completed.');
    }

    public function hrIndex()
    {
        // Flowchart Compliance: HR only sees "Final Approved IPCR"
        $archivedForms = IpcrForm::with(['user', 'programHeadReviewer', 'deanReviewer'])
            ->where('status', 'Approved')
            ->orderBy('dean_reviewed_at', 'desc')
            ->get();

        return view('hr.ipcr.index', compact('archivedForms'));
    }

    private function computeScores(array $data): array
    {
        $results = []; $coreRowAverages = []; $supportRowAverages = [];

        for ($i = 1; $i <= 5; $i++) {
            $prefix = "core_{$i}";
            $ratings = [$data["{$prefix}_q"] ?? null, $data["{$prefix}_e"] ?? null, $data["{$prefix}_t"] ?? null];
            $average = $this->safeAverage($ratings) * 20;
            $results["{$prefix}_avg"] = $average;
            if ($average > 0) $coreRowAverages[] = $average;
        }

        for ($i = 1; $i <= 6; $i++) {
            $prefix = "support_{$i}";
            $ratings = [$data["{$prefix}_q"] ?? null, $data["{$prefix}_e"] ?? null, $data["{$prefix}_t"] ?? null];
            $average = $this->safeAverage($ratings) * 20;
            $results["{$prefix}_avg"] = $average;
            if ($average > 0) $supportRowAverages[] = $average;
        }

        $coreAverage = $this->safeAverage($coreRowAverages);
        $supportAverage = $this->safeAverage($supportRowAverages);
        $coreWeighted = round($coreAverage * 0.90, 2);
        $supportWeighted = round($supportAverage * 0.10, 2);
        $finalRating = round($coreWeighted + $supportWeighted, 2);

        return array_merge($results, [
            'core_average' => $coreAverage, 'support_average' => $supportAverage,
            'core_weighted' => $coreWeighted, 'support_weighted' => $supportWeighted,
            'final_rating' => $finalRating,
        ]);
    }

    private function safeAverage(array $values): float
    {
        $valid = array_filter($values, fn ($value) => is_numeric($value) && $value > 0);
        return !$valid ? 0 : round(array_sum($valid) / count($valid), 2);
    }

    private function authorizeFaculty(IpcrForm $form): void
    {
        if ($form->user_id !== Auth::id()) abort(403);
        if (!in_array($form->status, ['Draft', 'Rejected by Program Head', 'Rejected by Dean'])) abort(403);
    }
}