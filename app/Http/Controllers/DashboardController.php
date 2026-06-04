<?php

namespace App\Http\Controllers;

use App\Models\IpcrForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalUsers = \App\Models\User::count();
        $pendingSystemWide = \App\Models\IpcrForm::where('status', 'like', 'Pending%')->count();
        
        $totalIpcrSubmitted = \App\Models\IpcrForm::count();
        // Calculate rough estimate of non-submitters
        $notSubmitted = $totalUsers - $totalIpcrSubmitted; 
        if ($notSubmitted < 0) $notSubmitted = 0;

        $activePeriod = 'Jan–Jun 2026';

        return view('admin.dashboard', compact('totalUsers', 'pendingSystemWide', 'notSubmitted', 'activePeriod'));
    }

    public function faculty()
    {
        return view('faculty.dashboard', [
            'role' => 'faculty',
            'pendingIpcr' => IpcrForm::where('user_id', Auth::id())->where('status', 'Pending Program Head Approval')->count(),
            'rejectedIpcr' => IpcrForm::where('user_id', Auth::id())->whereIn('status', ['Rejected by Program Head', 'Rejected by Dean'])->count(),
            'approvedIpcr' => IpcrForm::where('user_id', Auth::id())->where('status', 'Approved')->count(),
        ]);
    }

    public function supervisor()
    {
        $pendingSupervisorIpcr = \App\Models\IpcrForm::where('status', 'Pending Supervisor Approval')->count();
        $myPendingIpcr = \App\Models\IpcrForm::where('user_id', Auth::id())
            ->where('status', 'Pending Director Approval') // Assuming Supervisors report to a Director
            ->count();

        return view('supervisor.dashboard', compact('pendingSupervisorIpcr', 'myPendingIpcr'));
    }

    public function head() {
        $pendingHeadIpcr = \App\Models\IpcrForm::whereIn('status', ['Pending Program Head Approval', 'Rejected by Program Head'])->count();
        $myPendingOpcr = \App\Models\OpcrForm::where('user_id', Auth::id())->where('status', 'Pending Dean Approval')->count();
        return view('head.dashboard', compact('pendingHeadIpcr', 'myPendingOpcr'));
    }

    public function dean() {
        $pendingDeanIpcr = \App\Models\IpcrForm::where('status', 'Pending Dean Approval')->count();
        $myPendingOpcr = \App\Models\OpcrForm::where('user_id', Auth::id())->where('status', 'Pending VP Approval')->count();
        return view('dean.dashboard', compact('pendingDeanIpcr', 'myPendingOpcr'));
    }

    public function director() {
        $pendingDirectorIpcr = \App\Models\IpcrForm::where('status', 'Pending Director Approval')->count();
        $myPendingOpcr = \App\Models\OpcrForm::where('user_id', Auth::id())->where('status', 'Pending VP Approval')->count();
        return view('director.dashboard', compact('pendingDirectorIpcr', 'myPendingOpcr'));
    }

    public function vp() {
        // VP reviews OPCRs from Deans and Directors (not IPCRs)
        $pendingVpReviews = \App\Models\OpcrForm::where('status', 'Pending VP Approval')->count();
        
        // VP submits their own OPCR to the President
        $myPendingOpcr = \App\Models\OpcrForm::where('user_id', Auth::id())->where('status', 'Pending President Approval')->count();
        
        return view('vp.dashboard', compact('pendingVpReviews', 'myPendingOpcr'));
    }

    public function president() {
        // The President reviews OPCRs from VPs
        $pendingPresidentOpcr = \App\Models\OpcrForm::where('status', 'Pending President Approval')->count();
        $approvedForms = \App\Models\OpcrForm::where('status', 'Approved')->count();
        $myOpcrCount = \App\Models\OpcrForm::where('user_id', Auth::id())->count(); 
        
        return view('president.dashboard', compact('pendingPresidentOpcr', 'approvedForms', 'myOpcrCount'));
    }

    public function hr()
    {
        $approvedFormsCount = \App\Models\IpcrForm::where('status', 'Approved')->count();
        $myPendingIpcr = \App\Models\IpcrForm::where('user_id', Auth::id())
            ->whereNotIn('status', ['Approved', 'Draft'])
            ->count();

        return view('hr.dashboard', compact('approvedFormsCount', 'myPendingIpcr'));
    }

    public function staff()
    {
        $userId = Auth::id();

        $pendingIpcr = \App\Models\IpcrForm::where('user_id', $userId)
            ->whereIn('status', ['Pending Supervisor Approval', 'Pending Director Approval'])
            ->count();

        $approvedIpcr = \App\Models\IpcrForm::where('user_id', $userId)
            ->where('status', 'Approved')
            ->count();

        $rejectedIpcr = \App\Models\IpcrForm::where('user_id', $userId)
            ->whereIn('status', ['Rejected by Supervisor', 'Rejected by Director'])
            ->count();

        return view('staff.dashboard', compact('pendingIpcr', 'approvedIpcr', 'rejectedIpcr'));

    }
    public function it()
    {
        $userId = Auth::id();

        $pendingIpcr = \App\Models\IpcrForm::where('user_id', $userId)
            ->whereIn('status', ['Pending Supervisor Approval', 'Pending Director Approval'])
            ->count();

        $approvedIpcr = \App\Models\IpcrForm::where('user_id', $userId)
            ->where('status', 'Approved')
            ->count();

        return view('it.dashboard', compact('pendingIpcr', 'approvedIpcr'));
    }

}