<?php

namespace App\Http\Controllers;

use App\Models\IpcrForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('admin.dashboard', ['role' => 'admin']);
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

    public function evaluator()
    {
        return view('evaluator.dashboard', ['role' => 'evaluator']);
    }

    public function dean()
    {
        return view('dean.dashboard', [
            'role' => 'dean',
            'pendingDeanIpcr' => IpcrForm::where('status', 'Pending Dean Approval')->count(),
        ]);
    }

    public function director()
    {
        $totalIpcr = IpcrForm::count();
        $pendingIpcr = IpcrForm::whereIn('status', ['Pending Program Head Approval', 'Pending Dean Approval'])->count();
        $approvedIpcr = IpcrForm::where('status', 'Approved')->count();
        $rejectedIpcr = IpcrForm::whereIn('status', ['Rejected by Program Head', 'Rejected by Dean'])->count();
        $averageRating = IpcrForm::whereNotNull('final_rating')->avg('final_rating');

        return view('director.dashboard', [
            'role' => 'director',
            'totalIpcr' => $totalIpcr,
            'pendingIpcr' => $pendingIpcr,
            'approvedIpcr' => $approvedIpcr,
            'rejectedIpcr' => $rejectedIpcr,
            'averageRating' => $averageRating,
        ]);
    }

    public function head()
    {
        return view('head.dashboard', [
            'role' => 'head',
            'pendingHeadIpcr' => IpcrForm::whereIn('status', ['Pending Program Head Approval', 'Rejected by Program Head'])->count(),
        ]);
    }

    public function hr()
    {
        return view('hr.dashboard', ['role' => 'hr']);
    }

    public function staff()
    {
        return view('staff.dashboard', ['role' => 'staff']);
    }

    public function vp()
    {
        return view('vp.dashboard', ['role' => 'vp']);
    }

    public function president()
    {
        return view('president.dashboard', ['role' => 'president']);
    }

    public function it()
    {
        return view('it.dashboard', ['role' => 'it']);
    }
}