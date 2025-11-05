<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $test->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f3f4f6;
        }
        .navbar {
            background: #1e40af;
            color: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand:hover {
            color: #e5e7eb;
        }
        .navbar-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
        .main-content {
            padding: 2rem;
        }
        .card{
            background:#fff;
            padding:1.25rem;
            border-radius:8px;
            max-width:800px;
            margin:0 auto
        }
        .progress{
            height:12px;
            background:#e5e7eb;
            border-radius:999px;
            overflow:hidden;
            margin-bottom:1rem
        }
        .progress > i{
            display:block;
            height:100%;
            background:#34d399;
            width:0%
        }
        .answers{display:flex;flex-direction:column;gap:0.5rem}
        .answer{padding:0.6rem;border:1px solid #e5e7eb;border-radius:6px;cursor:pointer;position:relative}
        .answer.selected{background:#bfdbfe}
        .answer.correct{background:#dcfce7;border-color:#86efac;color:#166534}
        .answer.incorrect{background:#fee2e2;border-color:#fca5a5;color:#991b1b}
        .answer.correct::after, .answer.incorrect::after{
            position:absolute;right:0.6rem;top:50%;transform:translateY(-50%);
            font-size:1.2rem
        }
        .answer.correct::after{content:"✓"}
        .answer.incorrect::after{content:"✗"}
        .answer.missed{border:2px solid #86efac;color:#166534}
        #quiz-area.review-mode .answer{cursor:default}
        .question-nav{display:flex;gap:0.5rem;margin:1rem 0;flex-wrap:wrap;justify-content:center}
        .question-nav button{
            width:2rem;height:2rem;border-radius:50%;border:none;
            background:#e5e7eb;cursor:pointer;font-weight:bold
        }
        .question-nav button.current{background:#bfdbfe}
        .question-nav button.correct{background:#86efac}
        .question-nav button.incorrect{background:#fca5a5}
        .results-summary{
            margin:1rem 0;padding:1rem;
            border-radius:6px;text-align:center;
            background:#f0fdf4;border:1px solid #86efac
        }
        .score{font-size:2rem;font-weight:bold;color:#166534;margin:0.5rem 0}
    </style>
    <script>
        // We'll pass the test data as JSON
    </script>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ route('dashboard') }}" class="navbar-brand">
                📚 Quiz IES Mins
            </a>
            <div class="navbar-links">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
                <a href="{{ route('tests.index') }}" class="nav-link">All Tests</a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="card">
            <h1>{{ $test->title }}</h1>
            <p>{{ $test->description }}</p>

        <div class="progress"><i id="bar"></i></div>

        <div id="quiz-area">
            <div id="question-area">
                <p id="q-text"></p>
                <div id="answers" class="answers"></div>
            </div>

            <div style="margin-top:1rem;display:flex;gap:8px;justify-content:center">
                <button id="prev">Previous</button>
                <button id="next">Next</button>
                <button id="finish" style="display:none">Finish</button>
            </div>

            <div id="result" style="display:none;margin-top:1rem"></div>
        </div>
    </div>

    <script>
        (function(){
            // Build a local structure: questions with randomized answer order and randomized question order
            var raw = {!! json_encode($test->questions->map(function($q){
                return [
                    'id' => $q->id,
                    'text' => $q->text,
                    'answers' => $q->answers->map(function($a){
                        return ['id'=>$a->id,'text'=>$a->text,'is_correct'=>$a->is_correct];
                    })->toArray(),
                ];
            })->toArray()) !!};

            console.log('Questions loaded:', raw.length); // Debug: Log number of questions

            function shuffle(a){ for(let i=a.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[a[i],a[j]]=[a[j],a[i]]} return a }

            var questions = shuffle(raw.map(function(q){
                q.answers = shuffle(q.answers.slice());
                return q;
            }));

            // Quiz state
            var currentQuestionIndex = 0;
            var selections = {};

            // Get DOM elements
            var qText = document.getElementById('q-text');
            var answersDiv = document.getElementById('answers');
            var bar = document.getElementById('bar');
            var prev = document.getElementById('prev');
            var next = document.getElementById('next');
            var finish = document.getElementById('finish');
            var res = document.getElementById('result');

            function render(){
                var q = questions[idx];
                qText.textContent = (idx+1) + '. ' + q.text;
                answersDiv.innerHTML = '';
                q.answers.forEach(function(a){
                    var d = document.createElement('div');
                    d.className = 'answer';
                    d.textContent = a.text;
                    d.dataset.aid = a.id;
                    if(selections[q.id] && selections[q.id] == a.id) d.classList.add('selected');
                    d.addEventListener('click', function(){
                        selections[q.id] = a.id;
                        render();
                    });
                    answersDiv.appendChild(d);
                });

                // progress
                var pct = Math.round((Object.keys(selections).length / questions.length) * 100);
                bar.style.width = pct + '%';

                prev.style.display = idx>0 ? 'inline-block' : 'none';
                next.style.display = idx < questions.length-1 ? 'inline-block' : 'none';
                finish.style.display = idx === questions.length-1 ? 'inline-block' : 'none';
            }

            prev.addEventListener('click', function(){ idx = Math.max(0, idx-1); render(); });
            next.addEventListener('click', function(){ idx = Math.min(questions.length-1, idx+1); render(); });
            function showResults() {
                var quizArea = document.getElementById('quiz-area');
                quizArea.classList.add('review-mode');
                
                // Calculate score and create question navigation
                var correct = 0;
                var questionNav = document.createElement('div');
                questionNav.className = 'question-nav';
                
                questions.forEach(function(q, i) {
                    var sel = selections[q.id];
                    var isCorrect = sel && q.answers.find(function(x){ return x.id == sel && x.is_correct; });
                    if(isCorrect) correct++;
                    
                    // Add question navigation button
                    var btn = document.createElement('button');
                    btn.textContent = (i + 1);
                    btn.className = isCorrect ? 'correct' : (sel ? 'incorrect' : '');
                    if(i === idx) btn.classList.add('current');
                    btn.addEventListener('click', function() {
                        idx = i;
                        render();
                        document.querySelectorAll('.question-nav button').forEach(function(b, j) {
                            b.classList.toggle('current', j === i);
                        });
                    });
                    questionNav.appendChild(btn);
                });

                // Show results summary
                res.style.display = 'block';
                res.innerHTML = `
                    <div class="results-summary">
                        <h3>Quiz Complete!</h3>
                        <div class="score">${correct} / ${questions.length}</div>
                        <p>Score: ${Math.round((correct / questions.length) * 100)}%</p>
                    </div>
                    ${questionNav.outerHTML}
                    <p style="text-align:center">Review your answers above. Green indicates correct answers, red indicates incorrect choices.</p>
                `;

                // Update answer display to show correct/incorrect
                render(true);
            }

            // Render current question
            function renderCurrentQuestion(isReviewMode) {
                var question = questions[currentQuestionIndex];
                
                // Show question number and text
                qText.textContent = (currentQuestionIndex + 1) + '. ' + question.text;
                answersDiv.innerHTML = '';
                
                // Show answers
                question.answers.forEach(function(answer) {
                    var answerDiv = document.createElement('div');
                    answerDiv.className = 'answer';
                    answerDiv.textContent = answer.text;
                    
                    if (isReviewMode) {
                        // Review mode - show if answer was correct/incorrect
                        var wasSelected = selections[question.id] === answer.id;
                        if (answer.is_correct) {
                            answerDiv.classList.add(wasSelected ? 'correct' : 'missed');
                        } else if (wasSelected) {
                            answerDiv.classList.add('incorrect');
                        }
                    } else {
                        // Quiz mode - allow selection
                        if (selections[question.id] === answer.id) {
                            answerDiv.classList.add('selected');
                        }
                        answerDiv.addEventListener('click', function() {
                            selections[question.id] = answer.id;
                            renderCurrentQuestion(false);
                        });
                    }
                    answersDiv.appendChild(answerDiv);
                });

                // Update progress bar
                var answeredCount = Object.keys(selections).length;
                var progressPercent = Math.round((answeredCount / questions.length) * 100);
                bar.style.width = progressPercent + '%';

                // Update navigation buttons
                prev.style.display = currentQuestionIndex > 0 ? 'inline-block' : 'none';
                next.style.display = currentQuestionIndex < questions.length - 1 ? 'inline-block' : 'none';
                
                // Show finish button only on last question when answered
                var isLastQuestion = currentQuestionIndex === questions.length - 1;
                var currentQuestionAnswered = selections[question.id] !== undefined;
                finish.style.display = (!isReviewMode && isLastQuestion && currentQuestionAnswered) ? 'inline-block' : 'none';
            }

            // Navigation handlers
            prev.addEventListener('click', function() {
                if (currentQuestionIndex > 0) {
                    currentQuestionIndex = currentQuestionIndex - 1;
                    renderCurrentQuestion(res.style.display === 'block');
                }
            });
            
            next.addEventListener('click', function() {
                if (currentQuestionIndex < questions.length - 1) {
                    currentQuestionIndex = currentQuestionIndex + 1;
                    renderCurrentQuestion(res.style.display === 'block');
                }
            });
            
            // Show quiz results
            function showResults() {
                // Switch to review mode
                document.getElementById('quiz-area').classList.add('review-mode');
                
                // Calculate score and create question navigation
                var correct = 0;
                var questionNav = document.createElement('div');
                questionNav.className = 'question-nav';
                
                questions.forEach(function(q, i) {
                    var sel = selections[q.id];
                    var isCorrect = sel && q.answers.find(function(x){ return x.id == sel && x.is_correct; });
                    if(isCorrect) correct++;
                    
                    // Add question navigation button
                    var btn = document.createElement('button');
                    btn.textContent = (i + 1);
                    btn.className = isCorrect ? 'correct' : (sel ? 'incorrect' : '');
                    if(i === currentQuestionIndex) btn.classList.add('current');
                    btn.addEventListener('click', function() {
                        currentQuestionIndex = i;
                        renderCurrentQuestion(true);
                        document.querySelectorAll('.question-nav button').forEach(function(b, j) {
                            b.classList.toggle('current', j === i);
                        });
                    });
                    questionNav.appendChild(btn);
                });

                // Show results summary
                res.style.display = 'block';
                res.innerHTML = `
                    <div class="results-summary">
                        <h3>Quiz Complete!</h3>
                        <div class="score">${correct} / ${questions.length}</div>
                        <p>Score: ${Math.round((correct / questions.length) * 100)}%</p>
                        <div class="result-actions" style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center;">
                            <form id="submit-form" action="{{ route('tests.submit', ['test' => $test->id]) }}" method="POST" style="display: none;">
                                @csrf
                                <input type="hidden" name="answers" id="answers-input">
                            </form>
                            <button onclick="submitTest()" class="action-button" style="background: #1e40af; color: white; padding: 0.75rem 1.5rem; border-radius: 6px; border: none; cursor: pointer;">
                                💾 Save Result
                            </button>
                            <a href="" class="action-button" onclick="location.reload(); return false;" style="background: #1e40af; color: white; padding: 0.75rem 1.5rem; border-radius: 6px; text-decoration: none; cursor: pointer;">
                                🔄 Retake Test
                            </a>
                            <a href="{{ route('dashboard') }}" class="action-button" style="background: #047857; color: white; padding: 0.75rem 1.5rem; border-radius: 6px; text-decoration: none;">
                                📚 Choose Another Test
                            </a>
                        </div>
                    </div>
                    ${questionNav.outerHTML}
                    <p style="text-align:center">Review your answers above. Green indicates correct answers, red indicates incorrect choices.</p>
                `;

                // Switch to review mode
                renderCurrentQuestion(true);
            }

            // Handle quiz completion
            finish.addEventListener('click', function() {
                showResults();
            });

            // Start the quiz
            renderCurrentQuestion(false);

            // Function to submit test results
            window.submitTest = function() {
                // Convert selections object to array format
                const answers = {};
                for (const questionId in selections) {
                    answers[questionId] = selections[questionId];
                }
                
                document.getElementById('answers-input').value = JSON.stringify(answers);
                
                // Debug log
                console.log('Submitting answers:', answers);
                
                document.getElementById('submit-form').submit();
            }
        })();
    </script>
</body>
</html>
