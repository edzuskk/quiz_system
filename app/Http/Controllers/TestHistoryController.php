<?php

namespace App\Http\Controllers;

use App\Models\TestAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $attempts = TestAttempt::where('user_id', auth()->id())
            ->with(['test'])
            ->orderBy('completed_at', 'desc')
            ->get();

        return view('tests.history', compact('attempts'));
    }
}