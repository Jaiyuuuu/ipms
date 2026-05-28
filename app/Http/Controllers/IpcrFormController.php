<?php

namespace App\Http\Controllers;

use App\Models\IpcrForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IpcrFormController extends Controller
{
    public function facultyIndex()
    {
        $forms = IpcrForm::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('faculty.ipcr.index', compact('forms'));
    }

    public function facultyCreate()
    {
        return view('faculty.ipcr.form', ['form' => new IpcrForm(), 'action' => 'create']);
    }

    public function facultyStore(Request $request)
    {
        $data = $this->validateForm($request);
        $data = array_merge($data, $this->computeScores($data));
        $data['user_id'] = Auth::id();
        $data['faculty_name'] = Auth::user()->name;
        $data['faculty_email'] = Auth::user()->email;
        $data['status'] = $request->input('save_type') === 'submit'
            ? 'Pending Program Head Approval'
            : 'Draft';

        if ($data['status'] === 'Pending Program Head Approval') {
            $data['submitted_at'] = now();
        }

        IpcrForm::create($data);

        return redirect()->route('faculty.ipcr.index')
            ->with('success', 'IPCR form saved successfully.');
    }

    public function facultyEdit(IpcrForm $form)
    {
        $this->authorizeFaculty($form);

        return view('faculty.ipcr.form', ['form' => $form, 'action' => 'edit']);
    }

    public function facultyUpdate(Request $request, IpcrForm $form)
    {
        $this->authorizeFaculty($form);

        $data = $this->validateForm($request);
        $data = array_merge($data, $this->computeScores($data));

        if ($request->input('save_type') === 'submit') {
            $data['status'] = 'Pending Program Head Approval';
            $data['submitted_at'] = now();
        } else {
            $data['status'] = 'Draft';
        }

        $form->update($data);

        return redirect()->route('faculty.ipcr.index')
            ->with('success', 'IPCR form updated successfully.');
    }

    public function facultyShow(IpcrForm $form)
    {
        abort_if($form->user_id !== Auth::id(), 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    public function adminIndex()
    {
        $forms = IpcrForm::with(['user', 'programHeadReviewer', 'deanReviewer'])
            ->latest()
            ->get();

        return view('admin.ipcr.index', compact('forms'));
    }

    public function headIndex()
    {
        $forms = IpcrForm::with('user')
            ->whereIn('status', ['Pending Program Head Approval', 'Rejected by Program Head'])
            ->latest()
            ->get();

        return view('head.ipcr.index', compact('forms'));
    }

    public function headReview(IpcrForm $form)
    {
        abort_if(!in_array($form->status, ['Pending Program Head Approval', 'Rejected by Program Head']), 403);

        return view('head.ipcr.review', compact('form'));
    }

    public function headAction(Request $request, IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Program Head Approval' && $form->status !== 'Rejected by Program Head', 403);

        // Validate decision and overall remarks
        $request->validate([
            'decision' => 'required|in:approve,reject',
            'program_head_remarks' => 'nullable|string|max:2000',
        ]);

        // Collect row-specific remarks
        $update = [
            'program_head_reviewer_id' => Auth::id(),
            'program_head_remarks' => $request->program_head_remarks,
            'program_head_reviewed_at' => now(),
        ];

        // Add head remarks for core functions
        for ($i = 1; $i <= 5; $i++) {
            $key = "core_{$i}_head_remark";
            if ($request->has($key)) {
                $update[$key] = $request->input($key);
            }
        }

        // Add head remarks for support functions
        for ($i = 1; $i <= 6; $i++) {
            $key = "support_{$i}_head_remark";
            if ($request->has($key)) {
                $update[$key] = $request->input($key);
            }
        }

        if ($request->decision === 'approve') {
            $update['status'] = 'Pending Dean Approval';
        } else {
            $update['status'] = 'Rejected by Program Head';
        }

        $form->update($update);

        return redirect()->route('head.ipcr.index')
            ->with('success', 'IPCR form has been ' . ($request->decision === 'approve' ? 'approved and forwarded to the Dean.' : 'rejected.'));
    }

    public function deanIndex()
    {
        $forms = IpcrForm::with(['user', 'programHeadReviewer'])
            ->where('status', 'Pending Dean Approval')
            ->latest()
            ->get();

        return view('dean.ipcr.index', compact('forms'));
    }

    public function deanReview(IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Dean Approval', 403);

        return view('dean.ipcr.review', compact('form'));
    }

    public function deanAction(Request $request, IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Dean Approval', 403);

        $request->validate([
            'decision' => 'required|in:approve,reject',
            'dean_remarks' => 'nullable|string|max:2000',
        ]);

        $update = [
            'dean_reviewer_id' => Auth::id(),
            'dean_remarks' => $request->dean_remarks,
            'dean_reviewed_at' => now(),
        ];

        if ($request->decision === 'approve') {
            $update['status'] = 'Approved';
        } else {
            $update['status'] = 'Rejected by Dean';
        }

        $form->update($update);

        return redirect()->route('dean.ipcr.index')
            ->with('success', 'IPCR form has been ' . ($request->decision === 'approve' ? 'approved.' : 'rejected.'));
    }

    public function export(IpcrForm $form)
    {
        abort_if($form->status !== 'Approved', 403);

        if (Auth::id() !== $form->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('ipcr.export', compact('form'));
    }

    private function validateForm(Request $request): array
    {
        $rules = [
            'ratee_date' => 'nullable|date',
            'period' => 'nullable|string|max:255',
            'faculty_position' => 'nullable|string|max:255',
            'faculty_department' => 'nullable|string|max:255',
            'objective_summary' => 'nullable|string|max:2000',
            'faculty_comments' => 'nullable|string|max:2000',
            'discussed_with' => 'nullable|string|max:255',
            'discussed_date' => 'nullable|date',
            'assessed_by' => 'nullable|string|max:255',
            'assessed_date' => 'nullable|date',
            'final_rating_date' => 'nullable|date',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $rules["core_{$i}_actual"] = 'nullable|string|max:2000';
            $rules["core_{$i}_q"] = 'required|integer|min:1|max:5';
            $rules["core_{$i}_e"] = 'required|integer|min:1|max:5';
            $rules["core_{$i}_t"] = 'required|integer|min:1|max:5';
            $rules["core_{$i}_remark"] = 'nullable|string|max:2000';
        }

        for ($i = 1; $i <= 6; $i++) {
            $rules["support_{$i}_actual"] = 'nullable|string|max:2000';
            $rules["support_{$i}_q"] = 'required|integer|min:1|max:5';
            $rules["support_{$i}_e"] = 'required|integer|min:1|max:5';
            $rules["support_{$i}_t"] = 'required|integer|min:1|max:5';
            $rules["support_{$i}_remark"] = 'nullable|string|max:2000';
        }

        return $request->validate($rules);
    }

    private function computeScores(array $data): array
    {
        $results = [];
        $coreRowAverages = [];
        $supportRowAverages = [];

        for ($i = 1; $i <= 5; $i++) {
            $prefix = "core_{$i}";
            $ratings = [
                $data["{$prefix}_q"],
                $data["{$prefix}_e"],
                $data["{$prefix}_t"],
            ];
            $average = $this->safeAverage($ratings) * 20;
            $results["{$prefix}_avg"] = $average;
            $coreRowAverages[] = $average;
        }

        for ($i = 1; $i <= 6; $i++) {
            $prefix = "support_{$i}";
            $ratings = [
                $data["{$prefix}_q"],
                $data["{$prefix}_e"],
                $data["{$prefix}_t"],
            ];
            $average = $this->safeAverage($ratings) * 20;
            $results["{$prefix}_avg"] = $average;
            $supportRowAverages[] = $average;
        }

        $coreAverage = $this->safeAverage($coreRowAverages);
        $supportAverage = $this->safeAverage($supportRowAverages);
        $coreWeighted = round($coreAverage * 0.90, 2);
        $supportWeighted = round($supportAverage * 0.10, 2);
        $finalRating = round($coreWeighted + $supportWeighted, 2);
        $rowAverage = $this->safeAverage(array_merge($coreRowAverages, $supportRowAverages));

        return array_merge($results, [
            'core_average' => $coreAverage,
            'support_average' => $supportAverage,
            'core_weighted' => $coreWeighted,
            'support_weighted' => $supportWeighted,
            'row_average' => $rowAverage,
            'weighted_score' => $finalRating,
            'final_rating' => $finalRating,
        ]);
    }

    private function safeAverage(array $values): float
    {
        $valid = array_filter($values, fn ($value) => is_numeric($value));
        if (!$valid) {
            return 0;
        }

        return round(array_sum($valid) / count($valid), 2);
    }

    private function authorizeFaculty(IpcrForm $form): void
    {
        if ($form->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($form->status, ['Draft', 'Rejected by Program Head', 'Rejected by Dean'])) {
            abort(403);
        }
    }
}
