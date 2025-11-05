<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\Question;
use App\Models\Answer;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'tests_count' => Test::count(),
            'questions_count' => Question::count(),
            'answers_count' => Answer::count(),
            'users_count' => User::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}