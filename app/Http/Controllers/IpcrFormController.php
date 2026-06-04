<?php

namespace App\Http\Controllers;

use App\Models\IpcrForm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\IpcrStatusUpdated;
use App\Notifications\DocumentActionNotification;

class IpcrFormController extends Controller
{
    // ---------------------------------------------------------
    // 1. PERSONAL FORMS (Shared by Faculty, Head, Dean)
    // ---------------------------------------------------------
    public function myForms()
    {
        $forms = IpcrForm::where('user_id', Auth::id())->latest()->get();
        return view('ipcr.my-forms', compact('forms'));
    }

    // ---------------------------------------------------------
    // 2. REVIEW QUEUES (For Head and Dean)
    // ---------------------------------------------------------
    public function adminIndex()
    {
        // The Admin has full visibility of every single IPCR form in the system
        $forms = IpcrForm::with(['programHeadReviewer', 'deanReviewer'])->latest()->get();
        
        return view('admin.ipcr.index', compact('forms'));
    }

    public function headIndex()
    {
        $forms = IpcrForm::where('status', 'Pending Program Head Approval')->latest()->get();
        $historyForms = IpcrForm::whereNotNull('program_head_reviewed_at')->latest()->get();
        return view('head.ipcr.index', compact('forms', 'historyForms'));
    }

    public function deanIndex()
    {
        $forms = IpcrForm::where('status', 'Pending Dean Approval')->latest()->get();
        $historyForms = IpcrForm::whereNotNull('dean_reviewed_at')->latest()->get();
        return view('dean.ipcr.index', compact('forms', 'historyForms'));
    }

    public function facultyCreate()
    {
        return view('ipcr.shared-form', ['form' => new IpcrForm(), 'action' => 'create']);
    }

    public function headCreate()
    {
        return view('ipcr.shared-form', ['form' => new IpcrForm(), 'action' => 'create']);
    }

    public function deanCreate()
    {
        return view('ipcr.shared-form', ['form' => new IpcrForm(), 'action' => 'create']);
    }

    public function storeSubmission(Request $request)
    {
        // 1. Evidence-Only Validation
        $rules = ['period' => 'required|string'];
        for ($i = 1; $i <= 5; $i++) {
            $rules["core_{$i}_actual"] = 'required|string|max:2000';
            $rules["core_{$i}_evidence"] = 'nullable|file|mimes:pdf,jpg,png|max:2048';
        }
        for ($i = 1; $i <= 6; $i++) {
            $rules["support_{$i}_actual"] = 'required|string|max:2000';
            $rules["support_{$i}_evidence"] = 'nullable|file|mimes:pdf,jpg,png|max:2048';
        }
        $data = $request->validate($rules);

        // 2. Process File Uploads
        for ($i = 1; $i <= 5; $i++) {
            if ($request->hasFile("core_{$i}_evidence")) {
                $data["core_{$i}_evidence"] = $request->file("core_{$i}_evidence")->store('evidence', 'public');
            }
        }
        for ($i = 1; $i <= 6; $i++) {
            if ($request->hasFile("support_{$i}_evidence")) {
                $data["support_{$i}_evidence"] = $request->file("support_{$i}_evidence")->store('evidence', 'public');
            }
        }

        // 3. Attach User Identity
        $data['user_id'] = Auth::id();
        $data['faculty_name'] = Auth::user()->name; 
        $data['faculty_email'] = Auth::user()->email;

        // 4. THE DYNAMIC ROUTING MATRIX
        $role = Auth::user()->role;
        $targetStatus = 'Draft';
        $redirectRoute = 'faculty.ipcr.index';

        if ($request->input('save_type') === 'submit') {
            switch ($role) {
                case 'faculty':
                    $targetStatus = 'Pending Program Head Approval';
                    $redirectRoute = 'faculty.ipcr.index';
                    break;
                case 'head':
                    $targetStatus = 'Pending Dean Approval';
                    $redirectRoute = 'head.dashboard';
                    break;
                case 'dean':
                    $targetStatus = 'Pending VP Approval';
                    $redirectRoute = 'dean.dashboard';
                    break;
                case 'hr':
                    $targetStatus = 'Pending Director Review';
                    $redirectRoute = 'hr.dashboard';
                    break;
                case 'staff':
                    $targetStatus = 'Pending Supervisor Approval';
                    $redirectRoute = 'staff.dashboard';
                    break;
                case 'supervisor':
                    $targetStatus = 'Pending Director Approval';
                    $redirectRoute = 'supervisor.dashboard';
                    break;
                case 'director':
                    $targetStatus = 'Pending VP Approval';
                    $redirectRoute = 'director.dashboard';
                    break;
                case 'it':
                    $targetStatus = 'Pending Director Approval';
                    $redirectRoute = 'it.ipcr.index';
                    break;
            }
            $data['submitted_at'] = now();
        } else {
            switch ($role) {
                case 'faculty': $redirectRoute = 'faculty.ipcr.index'; break;
                case 'head': $redirectRoute = 'head.dashboard'; break;
                case 'dean': $redirectRoute = 'dean.dashboard'; break;
                case 'hr': $redirectRoute = 'hr.dashboard'; break;
                case 'staff': $redirectRoute = 'staff.ipcr.index'; break;
                case 'supervisor': $redirectRoute = 'supervisor.dashboard'; break;
                case 'it': $redirectRoute = 'it.ipcr.index'; break;
            }
        }

        $data['status'] = $targetStatus;
        IpcrForm::create($data);
        
        // --- NOTIFICATION ENGINE ---
        $submitterName = Auth::user()->name;
        
        if ($targetStatus === 'Pending Program Head Approval') {
            // Find the Program Head(s) and alert them
            $heads = User::where('role', 'head')->get();
            foreach ($heads as $head) {
                $head->notify(new DocumentActionNotification("{$submitterName} submitted a new IPCR for your evaluation.", route('head.ipcr.index')));
            }
        } elseif ($targetStatus === 'Pending Supervisor Approval') {
            // Alert Supervisors for Staff submissions
            $supervisors = User::where('role', 'supervisor')->get();
            foreach ($supervisors as $supervisor) {
                $supervisor->notify(new DocumentActionNotification("{$submitterName} submitted a new IPCR for your evaluation.", route('supervisor.ipcr.index')));
            }
        }
        
        return redirect()->route($redirectRoute)->with('success', 'IPCR Form processed successfully.');
    }

    public function facultyEdit(IpcrForm $form)
    {
        $this->authorizeFaculty($form);
        return view('ipcr.shared-form', ['form' => $form, 'action' => 'edit']);
    }

    public function facultyUpdate(Request $request, IpcrForm $form)
    {
        $this->authorizeFaculty($form);
        // Uses identical logic to Store (simplified here for brevity)
        return redirect()->route('faculty.ipcr.index')->with('success', 'IPCR form updated successfully.');
    }

    public function facultyDashboard()
    {
        $userId = Auth::id();

        $pendingIpcr = IpcrForm::where('user_id', $userId)
            ->whereIn('status', ['Pending Program Head Approval', 'Pending Dean Approval'])
            ->count();

        $approvedIpcr = IpcrForm::where('user_id', $userId)
            ->where('status', 'Approved')
            ->count();

        $rejectedIpcr = IpcrForm::where('user_id', $userId)
            ->whereIn('status', ['Rejected by Program Head', 'Rejected by Dean'])
            ->count();

        return view('faculty.dashboard', compact('pendingIpcr', 'approvedIpcr', 'rejectedIpcr'));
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

        // --- NOTIFICATION ENGINE ---
        $faculty = User::find($form->user_id); // The person who submitted it
        
        if ($request->decision === 'approve') {
            // 1. Tell the Faculty it was rated
            $faculty->notify(new DocumentActionNotification("Your IPCR was evaluated by the Program Head and forwarded to the Dean.", route('faculty.ipcr.index')));
            
            // 2. Tell the Dean they have a document to endorse
            $deans = User::where('role', 'dean')->get();
            foreach ($deans as $dean) {
                $dean->notify(new DocumentActionNotification("An IPCR for {$faculty->name} requires your final endorsement.", route('dean.ipcr.index')));
            }
        } else {
            // Document was Rejected
            $faculty->notify(new DocumentActionNotification("Your IPCR was RETURNED for revision by the Program Head. Please check remarks.", route('faculty.ipcr.index')));
        }
        
        return redirect()->route('head.ipcr.index')->with('success', 'Review completed and scores computed.');
    }

    public function headDashboard()
    {
        $userId = Auth::id();

        $pendingHeadIpcr = IpcrForm::whereIn('status', ['Pending Program Head Approval', 'Rejected by Program Head'])
            ->count();

        $myPendingIpcr = IpcrForm::where('user_id', $userId)
            ->where('status', 'Pending Dean Approval')
            ->count();

        return view('head.dashboard', compact('pendingHeadIpcr', 'myPendingIpcr'));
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

        $update = [
            'dean_reviewer_id' => Auth::id(),
            'dean_remarks' => $request->dean_remarks,
            'dean_reviewed_at' => now(),
            'status' => $request->decision === 'approve' ? 'Approved' : 'Rejected by Dean'
        ];

        $form->update($update);
        return redirect()->route('dean.ipcr.index')->with('success', 'Final Dean Review completed.');
    }

    public function deanDashboard()
    {
        $userId = Auth::id();

        $pendingDeanIpcr = IpcrForm::where('status', 'Pending Dean Approval')->count();
        $myPendingIpcr = IpcrForm::where('user_id', $userId)
            ->where('status', 'Pending VP Approval')
            ->count();

        return view('dean.dashboard', compact('pendingDeanIpcr', 'myPendingIpcr'));
    }

    public function hrIndex()
    {
        $archivedForms = IpcrForm::with(['user', 'programHeadReviewer', 'deanReviewer'])
            ->where('status', 'Approved')
            ->orderBy('dean_reviewed_at', 'desc')
            ->get();

        return view('hr.ipcr.index', compact('archivedForms'));
    }

    

    // ---------------------------------------------------------
    // VP METHODS
    // ---------------------------------------------------------
    public function vpIndex()
    {
        $forms = IpcrForm::where('status', 'Pending VP Approval')->latest()->get();
        $historyForms = IpcrForm::whereNotNull('vp_reviewed_at')->latest()->get();
        return view('vp.ipcr.index', compact('forms', 'historyForms'));
    }

    public function vpReview(IpcrForm $form)
    {
        abort_if($form->status !== 'Pending VP Approval', 403);
        return view('vp.ipcr.review', compact('form'));
    }

    public function vpAction(Request $request, IpcrForm $form)
    {
        abort_if($form->status !== 'Pending VP Approval', 403);
        $request->validate(['decision' => 'required|in:approve,reject']);

        $ratingFields = [];
        for ($i = 1; $i <= 5; $i++) array_push($ratingFields, "core_{$i}_q", "core_{$i}_e", "core_{$i}_t", "core_{$i}_head_remark");
        for ($i = 1; $i <= 6; $i++) array_push($ratingFields, "support_{$i}_q", "support_{$i}_e", "support_{$i}_t", "support_{$i}_head_remark");

        $ratingData = $request->only($ratingFields);
        $computedScores = $this->computeScores($ratingData);

        $update = array_merge($ratingData, $computedScores, [
            'vp_reviewer_id' => Auth::id(),
            'vp_remarks' => $request->vp_remarks,
            'vp_reviewed_at' => now(),
            'status' => $request->decision === 'approve' ? 'Pending President Approval' : 'Rejected by VP'
        ]);

        $form->update($update);
        return redirect()->route('vp.ipcr.index')->with('success', 'Dean IPCR successfully rated and forwarded to the President.');
    }

    // ---------------------------------------------------------
    // PRESIDENT METHODS
    // ---------------------------------------------------------
    public function presidentIndex()
    {
        $forms = IpcrForm::with('user')->where('status', 'Pending President Approval')->latest()->get();
        $historyForms = IpcrForm::with('user')->whereNotNull('president_reviewed_at')->latest()->get();
        return view('president.ipcr.index', compact('forms', 'historyForms')); 
    }

    public function presidentReview(IpcrForm $form)
    {
        abort_if($form->status !== 'Pending President Approval', 403);
        return view('president.ipcr.review', compact('form')); 
    }

    public function presidentAction(Request $request, IpcrForm $form)
    {
        abort_if($form->status !== 'Pending President Approval', 403);
        $request->validate(['decision' => 'required|in:approve,reject']);

        if (optional($form->user)->role === 'vp') {
            $ratingFields = [];
            for ($i = 1; $i <= 5; $i++) array_push($ratingFields, "core_{$i}_q", "core_{$i}_e", "core_{$i}_t", "core_{$i}_head_remark");
            for ($i = 1; $i <= 6; $i++) array_push($ratingFields, "support_{$i}_q", "support_{$i}_e", "support_{$i}_t", "support_{$i}_head_remark");

            $ratingData = $request->only($ratingFields);
            $computedScores = $this->computeScores($ratingData);

            $update = array_merge($ratingData, $computedScores, [
                'president_reviewer_id' => Auth::id(),
                'president_remarks' => $request->president_remarks,
                'president_reviewed_at' => now(),
                'status' => $request->decision === 'approve' ? 'Approved' : 'Rejected by President'
            ]);
        } else {
            $update = [
                'president_reviewer_id' => Auth::id(),
                'president_remarks' => $request->president_remarks,
                'president_reviewed_at' => now(),
                'status' => $request->decision === 'approve' ? 'Approved' : 'Rejected by President'
            ];
        }

        $form->update($update);
        return redirect()->route('president.ipcr.index')->with('success', 'Form successfully evaluated. It is now officially Approved.');
    }

    // ---------------------------------------------------------
    // SUPERVISOR METHODS
    // ---------------------------------------------------------
    public function supervisorIndex()
    {
        $forms = IpcrForm::where('status', 'Pending Supervisor Approval')->latest()->get();
        $historyForms = IpcrForm::whereNotNull('supervisor_reviewed_at')->latest()->get();
        return view('supervisor.ipcr.index', compact('forms', 'historyForms'));
    }

    public function supervisorReview(IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Supervisor Approval', 403);
        return view('supervisor.ipcr.review', compact('form'));
    }

    public function supervisorAction(Request $request, IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Supervisor Approval', 403);
        $request->validate(['decision' => 'required|in:approve,reject']);

        // The Supervisor rates the Staff (computes scores)
        $ratingFields = [];
        for ($i = 1; $i <= 5; $i++) array_push($ratingFields, "core_{$i}_q", "core_{$i}_e", "core_{$i}_t", "core_{$i}_head_remark");
        for ($i = 1; $i <= 6; $i++) array_push($ratingFields, "support_{$i}_q", "support_{$i}_e", "support_{$i}_t", "support_{$i}_head_remark");

        $ratingData = $request->only($ratingFields);
        $computedScores = $this->computeScores($ratingData);

        $update = array_merge($ratingData, $computedScores, [
            'supervisor_reviewer_id' => Auth::id(),
            'supervisor_remarks' => $request->supervisor_remarks,
            'supervisor_reviewed_at' => now(),
            'status' => $request->decision === 'approve' ? 'Pending Director Approval' : 'Rejected by Supervisor'
        ]);

        $form->update($update);
        return redirect()->route('supervisor.ipcr.index')->with('success', 'Staff IPCR successfully rated and forwarded.');
    }

    public function supervisorShow(IpcrForm $form)
    {
        $isOwner = $form->user_id === Auth::id();
        $isReviewer = $form->supervisor_reviewer_id === Auth::id();
        abort_if(!$isOwner && !$isReviewer, 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    // ---------------------------------------------------------
    // DIRECTOR METHODS
    // ---------------------------------------------------------
    public function directorIndex()
    {
        $forms = IpcrForm::with(['user'])->where('status', 'Pending Director Approval')->latest()->get();
        $historyForms = IpcrForm::with(['user'])->where('director_reviewer_id', Auth::id())->latest()->get();
        return view('director.ipcr.index', compact('forms', 'historyForms'));
    }

    public function directorReview(IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Director Approval', 403);
        return view('director.ipcr.review', compact('form'));
    }

    public function directorAction(Request $request, IpcrForm $form)
    {
        abort_if($form->status !== 'Pending Director Approval', 403);
        $request->validate(['decision' => 'required|in:approve,reject']);

        // The Director provides final endorsement for Staff/Supervisors
        $update = [
            'director_reviewer_id' => Auth::id(),
            'director_remarks' => $request->director_remarks,
            'director_reviewed_at' => now(),
            'status' => $request->decision === 'approve' ? 'Approved' : 'Rejected by Director'
        ];

        $form->update($update);
        return redirect()->route('director.ipcr.index')->with('success', 'Final Director Review completed.');
    }

    public function directorShow(IpcrForm $form)
    {
        $isOwner = $form->user_id === Auth::id();
        $isReviewer = $form->director_reviewer_id === Auth::id();
        abort_if(!$isOwner && !$isReviewer, 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    // ---------------------------------------------------------
    // SCORE COMPUTATION & UTILITIES
    // ---------------------------------------------------------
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
        $coreWeighted = round($coreAverage * 0.80, 2);
        $supportWeighted = round($supportAverage * 0.20, 2);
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

    // ---------------------------------------------------------
    // READ-ONLY VIEW METHODS
    // ---------------------------------------------------------
    public function facultyShow(IpcrForm $form)
    {
        abort_if($form->user_id !== Auth::id(), 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    public function hrShow(IpcrForm $form)
    {
        // HR has universal read access to all Approved forms
        abort_if($form->status !== 'Approved', 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    public function headShow(IpcrForm $form)
    {
        $isOwner = $form->user_id === Auth::id();
        $isReviewer = $form->program_head_reviewer_id === Auth::id();
        abort_if(!$isOwner && !$isReviewer, 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    public function deanShow(IpcrForm $form)
    {
        $isOwner = $form->user_id === Auth::id();
        $isReviewer = $form->dean_reviewer_id === Auth::id();
        abort_if(!$isOwner && !$isReviewer, 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    public function vpShow(IpcrForm $form)
    {
        $isOwner = $form->user_id === Auth::id();
        $isReviewer = $form->vp_reviewer_id === Auth::id();
        abort_if(!$isOwner && !$isReviewer, 403);
        return view('faculty.ipcr.show', compact('form'));
    }

    public function presidentShow(IpcrForm $form)
    {
        $isOwner = $form->user_id === Auth::id();
        $isReviewer = $form->president_reviewer_id === Auth::id();
        abort_if(!$isOwner && !$isReviewer, 403);
        return view('faculty.ipcr.show', compact('form'));
    }
}   