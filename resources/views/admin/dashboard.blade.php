<x-admin-layout>
    <div class="header">
        <h1>Admin Dashboard</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Tests</div>
            <div class="stat-value">{{ $stats['tests_count'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Questions</div>
            <div class="stat-value">{{ $stats['questions_count'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Answers</div>
            <div class="stat-value">{{ $stats['answers_count'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Users</div>
            <div class="stat-value">{{ $stats['users_count'] }}</div>
        </div>
    </div>

    <div class="action-cards">
        <div class="action-card">
            <h2>Test Management</h2>
            <a href="{{ route('admin.tests.index') }}" class="btn btn-primary">Manage Tests</a>
        </div>
    </div>
</x-admin-layout>