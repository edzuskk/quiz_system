<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;

class TestController extends Controller
{
    public function index()
    {
        $tests = Test::all();
        return view('tests.index', compact('tests'));
    }

    public function show(Test $test)
    {
        // load questions and answers
        $test->load('questions.answers');
        return view('tests.show', compact('test'));
    }
}
