<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\TestAttempt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

    public function submit(Request $request, Test $test)
    {
        try {
            $validatedData = $request->validate([
                'answers' => 'required|string'
            ]);

            $answers = json_decode($request->answers, true);
            if (!is_array($answers)) {
                throw new \Exception('Invalid answers format');
            }

            Log::info('Test submission', [
                'user_id' => auth()->id(),
                'test_id' => $test->id,
                'answers' => $answers
            ]);

            // Calculate score
            $score = 0;
            $totalQuestions = $test->questions->count();
            
            foreach ($test->questions as $question) {
                $selectedAnswerId = $answers[$question->id] ?? null;
                
                if ($selectedAnswerId) {
                    $correctAnswer = $question->answers->where('is_correct', true)->first();
                    if ($correctAnswer && $selectedAnswerId == $correctAnswer->id) {
                        $score++;
                    }
                }
            }

            // Convert score to percentage
            $scorePercentage = ($score / $totalQuestions) * 100;

            // Save the attempt
            $attempt = TestAttempt::create([
                'user_id' => auth()->id(),
                'test_id' => $test->id,
                'score' => $scorePercentage,
                'completed_at' => now()
            ]);

            if ($attempt) {
                return redirect()->route('dashboard')
                    ->with('success', "Test completed! Your score: {$scorePercentage}%. Attempt ID: {$attempt->id}");
            }

            return redirect()->route('dashboard')
                ->with('error', 'Failed to save the attempt.');

        } catch (\Exception $e) {
            Log::error('Test submission error', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'test_id' => $test->id
            ]);
            
            return redirect()->route('dashboard')
                ->with('error', 'An error occurred while saving your test results.');
        }
    }
}