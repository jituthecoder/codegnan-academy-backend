<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $coursesCount = Course::count();
        $latestCourses = Course::orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact('coursesCount', 'latestCourses'));
    }
}
