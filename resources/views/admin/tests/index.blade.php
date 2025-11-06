<x-admin-layout>
    <div class="tests-manager">
        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title">Test Management</h1>
                <p class="page-description">Create and manage your quiz tests</p>
            </div>
            <a href="{{ route('admin.tests.create') }}" class="create-btn">
                <span class="btn-icon">➕</span>
                Create New Test
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="tests-grid">
            @forelse($tests as $test)
                <div class="test-card">
                    <div class="test-card-header">
                        <div class="test-icon">
                            @switch(strtolower($test->title))
                                @case('nba knowledge')
                                    🏀
                                    @break
                                @case('football (soccer) trivia')
                                    ⚽
                                    @break
                                @case('mathematics challenge')
                                    🔢
                                    @break
                                @case('world history')
                                    📚
                                    @break
                                @case('science and technology')
                                    🔬
                                    @break
                                @default
                                    📝
                            @endswitch
                        </div>
                        <div class="test-info">
                            <h2 class="test-title">{{ $test->title }}</h2>
                            <span class="question-count">{{ $test->questions()->count() }} Questions</span>
                        </div>
                    </div>
                    
                    <p class="test-description">{{ Str::limit($test->description, 100) }}</p>
                    
                    <div class="test-stats">
                        <div class="stat">
                            <span class="stat-label">Questions</span>
                            <span class="stat-value">{{ $test->questions()->count() }}</span>
                        </div>
                        <div class="stat">
                            <span class="stat-label">Created</span>
                            <span class="stat-value">{{ $test->created_at->format('M d') }}</span>
                        </div>
                    </div>

                    <div class="card-actions">
                        <a href="{{ route('admin.tests.edit', $test) }}" class="action-btn edit">
                            <span class="btn-icon">✏️</span>
                            Edit
                        </a>
                        <form action="{{ route('admin.tests.destroy', $test) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this test?')">
                                <span class="btn-icon">🗑️</span>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="no-tests">
                    <div class="empty-icon">📝</div>
                    <h2>No Tests Yet</h2>
                    <p>Start by creating your first test</p>
                    <a href="{{ route('admin.tests.create') }}" class="create-btn">
                        <span class="btn-icon">➕</span>
                        Create New Test
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        .tests-manager {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .page-title {
            font-size: 2rem;
            color: #1a1a1a;
            margin: 0;
        }

        .page-description {
            color: #666;
            margin: 0.5rem 0 0 0;
        }

        .create-btn {
            display: inline-flex;
            align-items: center;
            background: #2563eb;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .create-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .btn-icon {
            margin-right: 0.5rem;
            font-size: 1.1rem;
        }

        .tests-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .test-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .test-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.1);
        }

        .test-card-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .test-icon {
            font-size: 2rem;
            margin-right: 1rem;
            padding: 0.5rem;
            background: #f8fafc;
            border-radius: 12px;
        }

        .test-info {
            flex-grow: 1;
        }

        .test-title {
            font-size: 1.25rem;
            color: #1a1a1a;
            margin: 0 0 0.25rem 0;
        }

        .question-count {
            font-size: 0.875rem;
            color: #666;
        }

        .test-description {
            color: #4b5563;
            font-size: 0.9rem;
            margin: 1rem 0;
            line-height: 1.5;
            min-height: 2.7rem;
        }

        .test-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            padding: 1rem 0;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
            margin: 1rem 0;
        }

        .stat {
            text-align: center;
        }

        .stat-label {
            display: block;
            font-size: 0.75rem;
            color: #666;
            margin-bottom: 0.25rem;
        }

        .stat-value {
            font-size: 1.25rem;
            font-weight: bold;
            color: #1a1a1a;
        }

        .card-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s;
            flex: 1;
            justify-content: center;
            border: none;
            cursor: pointer;
        }

        .action-btn.edit {
            background: #f8fafc;
            color: #1a1a1a;
        }

        .action-btn.edit:hover {
            background: #f0f0f0;
        }

        .action-btn.delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-btn.delete:hover {
            background: #fecaca;
        }

        .delete-form {
            flex: 1;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #34d399;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #f87171;
        }

        .no-tests {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .no-tests h2 {
            font-size: 1.5rem;
            color: #1a1a1a;
            margin: 0 0 0.5rem 0;
        }

        .no-tests p {
            color: #666;
            margin: 0 0 2rem 0;
        }

        @media (max-width: 768px) {
            .tests-manager {
                padding: 1rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .create-btn {
                width: 100%;
                justify-content: center;
            }

            .tests-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-admin-layout>