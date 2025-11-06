<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\Question;
use App\Models\Answer;

class TestController extends Controller
{
    public function index()
    {
        $tests = Test::withCount('questions')->get();
        return view('admin.tests.index', compact('tests'));
    }

    public function create()
    {
        return view('admin.tests.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        Test::create($validatedData);

        return redirect()->route('admin.tests.index')
            ->with('success', 'Test created successfully');
    }

    public function edit(Test $test)
    {
        $test->load('questions.answers');
        return view('admin.tests.edit', compact('test'));
    }

    public function update(Request $request, Test $test)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        $test->update($validatedData);

        return redirect()->route('admin.tests.index')
            ->with('success', 'Test updated successfully');
    }

    public function destroy(Test $test)
    {
        $test->delete();

        return redirect()->route('admin.tests.index')
            ->with('success', 'Test deleted successfully');
    }

    // Question Management
    public function addQuestion(Request $request, Test $test)
    {
        $validatedData = $request->validate([
            'text' => 'required|string'
        ]);

        $test->questions()->create($validatedData);

        return back()->with('success', 'Question added successfully');
    }

    public function updateQuestion(Request $request, Question $question)
    {
        $validatedData = $request->validate([
            'text' => 'required|string'
        ]);

        $question->update($validatedData);

        return back()->with('success', 'Question updated successfully');
    }

    public function deleteQuestion(Question $question)
    {
        $question->delete();

        return back()->with('success', 'Question deleted successfully');
    }

    // Answer Management
    public function addAnswer(Request $request, Question $question)
    {
        $validatedData = $request->validate([
            'text' => 'required|string',
            // checkbox may be missing when unchecked, accept when present
            'is_correct' => 'sometimes|boolean'
        ]);

        // Ensure is_correct is boolean and default to false when not provided
        $validatedData['is_correct'] = isset($validatedData['is_correct']) && $validatedData['is_correct'] ? 1 : 0;

        $question->answers()->create($validatedData);

        return back()->with('success', 'Answer added successfully');
    }

    public function updateAnswer(Request $request, Answer $answer)
    {
        $validatedData = $request->validate([
            'text' => 'required|string',
            'is_correct' => 'sometimes|boolean'
        ]);

        $validatedData['is_correct'] = isset($validatedData['is_correct']) && $validatedData['is_correct'] ? 1 : 0;

        $answer->update($validatedData);

        return back()->with('success', 'Answer updated successfully');
    }

    public function deleteAnswer(Answer $answer)
    {
        $answer->delete();

        return back()->with('success', 'Answer deleted successfully');
    }
}