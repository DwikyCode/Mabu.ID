<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('mabu.admin-dashboard', [
            'totalJobseekers' => User::where('role', User::ROLE_JOBSEEKER)->count(),
            'totalEmployers'  => User::where('role', User::ROLE_EMPLOYER)->count(),
            'totalJobs'       => JobPosting::count(),
        ]);
    }

    public function kelolaUser(): View
    {
        return view('mabu.admin-kelola-user');
    }

    public function kelolaPerusahaan(): View
    {
        return view('mabu.admin-kelola-perusahaan');
    }

    public function profil(): View
    {
        return view('mabu.profil-admin');
    }
}
