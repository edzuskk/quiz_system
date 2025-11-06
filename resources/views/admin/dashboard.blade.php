<x-admin-layout>
    <div class="admin-dashboard">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Admin Dashboard</h1>
            <p class="dashboard-subtitle">Overview and Management</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card tests">
                <div class="stat-icon">📝</div>
                <div class="stat-content">
                    <div class="stat-value">{{ $stats['tests_count'] }}</div>
                    <div class="stat-label">Total Tests</div>
                </div>
                <div class="stat-trend positive">↑ Active</div>
            </div>

            <div class="stat-card questions">
                <div class="stat-icon">❓</div>
                <div class="stat-content">
                    <div class="stat-value">{{ $stats['questions_count'] }}</div>
                    <div class="stat-label">Total Questions</div>
                </div>
                <div class="stat-trend positive">↑ Growing</div>
            </div>

            <div class="stat-card answers">
                <div class="stat-icon">✅</div>
                <div class="stat-content">
                    <div class="stat-value">{{ $stats['answers_count'] }}</div>
                    <div class="stat-label">Total Answers</div>
                </div>
                <div class="stat-trend positive">↑ Increasing</div>
            </div>

            <div class="stat-card users">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <div class="stat-value">{{ $stats['users_count'] }}</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-trend positive">↑ Growing</div>
            </div>
        </div>

        <div class="quick-actions">
            <h2 class="section-title">Quick Actions</h2>
            <div class="action-grid">
                <a href="{{ route('admin.tests.index') }}" class="action-card">
                    <div class="action-icon">📚</div>
                    <h3>Manage Tests</h3>
                    <p>Create, edit, and organize tests</p>
                </a>
                
                <a href="{{ route('admin.tests.create') }}" class="action-card">
                    <div class="action-icon">➕</div>
                    <h3>Create New Test</h3>
                    <p>Add a new test to the system</p>
                </a>
            </div>
        </div>
    </div>

    <style>
        .admin-dashboard {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .dashboard-header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .dashboard-title {
            font-size: 2.5rem;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .dashboard-subtitle {
            color: #666;
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            font-size: 2rem;
            margin-right: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 12px;
        }

        .stat-content {
            flex-grow: 1;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #1a1a1a;
            line-height: 1;
            margin-bottom: 0.3rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .stat-trend {
            font-size: 0.85rem;
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            background: #ecfdf5;
            color: #059669;
        }

        .stat-trend.positive {
            background: #ecfdf5;
            color: #059669;
        }

        .quick-actions {
            margin-top: 3rem;
        }

        .section-title {
            font-size: 1.5rem;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            text-decoration: none;
            color: #1a1a1a;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.1);
        }

        .action-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .action-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: #1a1a1a;
        }

        .action-card p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }

        @media (max-width: 768px) {
            .admin-dashboard {
                padding: 1rem;
            }

            .dashboard-title {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .action-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-admin-layout>