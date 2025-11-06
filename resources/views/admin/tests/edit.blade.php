<x-admin-layout>
    <div class="test-editor">
        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title">Edit Test: {{ $test->title }}</h1>
                <p class="page-description">Modify test details and manage questions</p>
            </div>
            <a href="{{ route('admin.tests.index') }}" class="back-btn">
                <span class="btn-icon">←</span>
                Back to Tests
            </a>
        </div>

            <!-- Test Details Form -->
            <div class="edit-container">
                <div class="form-card">
                    <h2 class="section-title">Test Details</h2>
                    <form action="{{ route('admin.tests.update', $test) }}" method="POST" class="test-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="title">Test Title</label>
                            <input type="text"  
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $test->title) }}" 
                                   class="form-input @error('title') error @enderror"
                                   required>
                            @error('title')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      class="form-input @error('description') error @enderror"
                                      required>{{ old('description', $test->description) }}</textarea>
                            @error('description')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <span class="btn-icon">💾</span>
                                Update Test Details
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Questions Section -->
                <div class="form-card">
                    <div class="card-header">
                        <h2 class="section-title">Questions</h2>
                        <button type="button" class="btn-secondary" onclick="toggleNewQuestionForm()">
                            <span class="btn-icon">➕</span>
                            Add Question
                        </button>
                    </div>

                    <!-- New Question Form -->
                    <div id="newQuestionForm" class="new-item-form" style="display: none;">
                        <form action="{{ route('admin.questions.store', $test) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="questionText">Question Text</label>
                                <textarea id="questionText" 
                                          name="text" 
                                          rows="2" 
                                          class="form-input"
                                          required></textarea>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="btn-text" onclick="toggleNewQuestionForm()">Cancel</button>
                                <button type="submit" class="btn-primary">Add Question</button>
                            </div>
                        </form>
                    </div>

                    <!-- Questions List -->
                    <div class="items-list">
                        @forelse($test->questions as $question)
                            <div class="item-card">
                                <div class="item-header">
                                    <div class="item-title-area">
                                        <span class="question-number">Question {{ $loop->iteration }}</span>
                                        <h3 class="item-title">{{ $question->text }}</h3>
                                    </div>
                                    <div class="item-actions">
                                        <button type="button" 
                                                class="btn-icon-only" 
                                                onclick="toggleEditQuestion('{{ $question->id }}')">
                                            ✏️
                                        </button>
                                        <form action="{{ route('admin.questions.destroy', $question) }}" 
                                              method="POST" 
                                              class="inline-form"
                                              onsubmit="return confirm('Are you sure you want to delete this question?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon-only delete">🗑️</button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Edit Question Form -->
                                <div id="editQuestion{{ $question->id }}" class="edit-form" style="display: none;">
                                    <form action="{{ route('admin.questions.update', $question) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group">
                                            <label for="editQuestionText{{ $question->id }}">Question Text</label>
                                            <textarea id="editQuestionText{{ $question->id }}" 
                                                      name="text" 
                                                      rows="2" 
                                                      class="form-input"
                                                      required>{{ $question->text }}</textarea>
                                        </div>
                                        <div class="form-actions">
                                            <button type="button" class="btn-text" onclick="toggleEditQuestion('{{ $question->id }}')">Cancel</button>
                                            <button type="submit" class="btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Answers Section -->
                                <div class="answers-section">
                                    <div class="answers-header">
                                        <h4 class="answers-title">Answers</h4>
                                        <button type="button" class="btn-text" onclick="toggleNewAnswerForm('{{ $question->id }}')">
                                            <span class="btn-icon">➕</span>
                                            Add Answer
                                        </button>
                                    </div>

                                    <!-- New Answer Form -->
                                    <div id="newAnswerForm{{ $question->id }}" class="new-item-form" style="display: none;">
                                        <form action="{{ route('admin.answers.store', $question) }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <label for="answerText{{ $question->id }}">Answer Text</label>
                                                <input type="text"
                                                       id="answerText{{ $question->id }}"
                                                       name="text"
                                                       class="form-input"
                                                       required>
                                            </div>
                                            <div class="form-group">
                                                <label class="checkbox-label">
                                                    <input type="checkbox" name="is_correct" value="1">
                                                    <span>Correct Answer</span>
                                                </label>
                                            </div>
                                            <div class="form-actions">
                                                <button type="button" class="btn-text" onclick="toggleNewAnswerForm('{{ $question->id }}')">
                                                    Cancel
                                                </button>
                                                <button type="submit" class="btn-primary">Add Answer</button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Answers List -->
                                    <div class="answers-list">
                                        @forelse($question->answers as $answer)
                                            <div class="answer-card {{ $answer->is_correct ? 'correct' : '' }}">
                                                <div class="answer-content">
                                                    <span class="answer-status">{{ $answer->is_correct ? '✓' : '○' }}</span>
                                                    <p class="answer-text">{{ $answer->text }}</p>
                                                </div>
                                                <div class="answer-actions">
                                                    <button type="button" 
                                                            class="btn-icon-only" 
                                                            onclick="toggleEditAnswer('{{ $answer->id }}')">
                                                        ✏️
                                                    </button>
                                                    <form action="{{ route('admin.answers.destroy', $answer) }}" 
                                                          method="POST" 
                                                          class="inline-form"
                                                          onsubmit="return confirm('Are you sure you want to delete this answer?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-icon-only delete">🗑️</button>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- Edit Answer Form -->
                                            <div id="editAnswer{{ $answer->id }}" class="edit-form" style="display: none;">
                                                <form action="{{ route('admin.answers.update', $answer) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="form-group">
                                                        <label for="editAnswerText{{ $answer->id }}">Answer Text</label>
                                                        <input type="text"
                                                               id="editAnswerText{{ $answer->id }}"
                                                               name="text"
                                                               value="{{ $answer->text }}"
                                                               class="form-input"
                                                               required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="checkbox-label">
                                                            <input type="checkbox" 
                                                                   name="is_correct" 
                                                                   value="1" 
                                                                   {{ $answer->is_correct ? 'checked' : '' }}>
                                                            <span>Correct Answer</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-actions">
                                                        <button type="button" class="btn-text" onclick="toggleEditAnswer('{{ $answer->id }}')">
                                                            Cancel
                                                        </button>
                                                        <button type="submit" class="btn-primary">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        @empty
                                            <p class="no-items">No answers added yet</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="no-items">No questions added yet</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .test-editor {
            padding: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            color: #1a1a1a;
            margin: 0 0 0.5rem 0;
        }

        .page-description {
            color: #666;
            margin: 0;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: #f3f4f6;
            color: #374151;
            text-decoration: none;
            transition: all 0.2s;
        }

        .back-btn:hover {
            background: #e5e7eb;
            transform: translateY(-1px);
        }

        .form-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.5rem;
            color: #1a1a1a;
            margin: 0;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            color: #1f2937;
            transition: all 0.2s;
            background: #f9fafb;
        }

        .form-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: white;
        }

        .form-input.error {
            border-color: #dc2626;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn-primary,
        .btn-secondary,
        .btn-text {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #e5e7eb;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
            transform: translateY(-1px);
        }

        .btn-text {
            background: none;
            color: #6b7280;
            border: none;
            padding: 0.5rem 1rem;
        }

        .btn-text:hover {
            color: #374151;
        }

        .btn-icon {
            margin-right: 0.5rem;
        }

        .items-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .item-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
        }

        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .item-title-area {
            flex-grow: 1;
        }

        .question-number {
            font-size: 0.875rem;
            color: #6b7280;
            display: block;
            margin-bottom: 0.25rem;
        }

        .item-title {
            font-size: 1.125rem;
            color: #1a1a1a;
            margin: 0;
            line-height: 1.4;
        }

        .item-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-icon-only {
            background: none;
            border: none;
            padding: 0.5rem;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .btn-icon-only:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        .btn-icon-only.delete:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .answers-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }

        .answers-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .answers-title {
            font-size: 1rem;
            color: #374151;
            margin: 0;
        }

        .answers-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .answer-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background: white;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .answer-card.correct {
            background: #ecfdf5;
            border-color: #34d399;
        }

        .answer-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .answer-status {
            color: #059669;
            font-size: 1.25rem;
        }

        .answer-text {
            color: #1f2937;
            margin: 0;
        }

        .answer-actions {
            display: flex;
            gap: 0.5rem;
        }

        .new-item-form,
        .edit-form {
            margin: 1rem 0;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
        }

        .checkbox-label input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
            cursor: pointer;
        }

        .no-items {
            text-align: center;
            color: #6b7280;
            padding: 2rem;
            background: #f9fafb;
            border-radius: 8px;
            margin: 0;
        }

        .inline-form {
            display: inline;
        }

        @media (max-width: 768px) {
            .test-editor {
                padding: 1rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .form-card {
                padding: 1.5rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary,
            .btn-text {
                width: 100%;
                justify-content: center;
            }

            .item-header {
                flex-direction: column;
                gap: 1rem;
            }

            .item-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .answer-card {
                flex-direction: column;
                gap: 0.75rem;
                align-items: flex-start;
            }

            .answer-actions {
                width: 100%;
                justify-content: flex-end;
            }
        }
    </style>

    <script>
        function toggleNewQuestionForm() {
            const form = document.getElementById('newQuestionForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function toggleEditQuestion(id) {
            const form = document.getElementById('editQuestion' + id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function toggleNewAnswerForm(questionId) {
            const form = document.getElementById('newAnswerForm' + questionId);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function toggleEditAnswer(id) {
            const form = document.getElementById('editAnswer' + id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>

    
</x-admin-layout>