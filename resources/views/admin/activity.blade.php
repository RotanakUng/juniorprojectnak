@extends('layouts.app')

@section('title', 'Transcent Profumo · Activity Log')

@section('content')
    <style>
        .activity-list { margin-top: 18px; border: 1px solid var(--border); border-radius: 18px; overflow: hidden; }
        .activity-entry { display: grid; grid-template-columns: 170px 190px 1fr; gap: 6px 20px; padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .activity-entry:last-child { border-bottom: none; }
        .activity-when { color: #64748b; font-size: 0.9rem; }
        .activity-who { font-weight: 700; overflow-wrap: anywhere; }
        .activity-badge { display: inline-block; margin-top: 6px; padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; color: #1e40af; background: #eff6ff; }
        .activity-badge-created { color: #166534; background: #f0fdf4; }
        .activity-badge-deleted { color: #b91c1c; background: #fef2f2; }
        .activity-details { min-width: 0; font-size: 0.92rem; line-height: 1.6; overflow-wrap: anywhere; }
        .activity-label { color: #64748b; }
        .activity-old { text-decoration: line-through; color: #64748b; }
        html[data-theme="dark"] .activity-when, html[data-theme="dark"] .activity-label, html[data-theme="dark"] .activity-old { color: #9aa0b0; }
        @media (max-width: 768px) { .activity-entry { grid-template-columns: 1fr; padding: 14px 16px; } }
    </style>

    <div class="dashboard-wrapper">
        <div class="brand-panel">
            <div class="brand-row">
                @include('partials.user-menu')
                <div class="brand-chip">
                    <img src="{{ asset('431219605_1100922654446504_1462438396502192723_n.jpg') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="brand-title">
                    <h1>Transcent Profumo</h1>
                    <p>Admin Panel · Activity Log</p>
                </div>
            </div>
            <div class="action-group">
                <a href="{{ route('orders.index') }}" class="btn btn-ghost">← Back to Orders</a>
            </div>
        </div>

        <div class="page-card dashboard-card">
            <div class="panel-row toolbar-row">
                <div class="toolbar-filters">
                    <form action="{{ route('admin.activity') }}" method="GET" class="search-form">
                        <input type="text" name="search" class="search-input" placeholder="Search by order number or staff name…" value="{{ $search }}">
                        <input type="date" name="date" class="search-select" value="{{ $date }}" aria-label="Date" onchange="this.form.submit()">
                        <select name="action" class="search-select" aria-label="Action" onchange="this.form.submit()">
                            <option value="">All actions</option>
                            @foreach(\App\Models\OrderActivity::ACTIONS as $value => $label)
                                <option value="{{ $value }}" {{ $action === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @if($search || $action || $date)
                    <div class="filter-chip">Filtered <a href="{{ route('admin.activity') }}">Clear</a></div>
                @endif
            </div>

            <div class="panel-row section-header">
                <div>
                    <h2 class="text-lg" style="margin:0;">Activity Log</h2>
                    <p class="text-slate section-lead">Who created, edited, completed or deleted each order.</p>
                </div>
                <span class="orders-count">{{ $activities->total() }} {{ $activities->total() === 1 ? 'entry' : 'entries' }}</span>
            </div>

            @if($activities->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">🕘</div>
                    <p>No activity found.</p>
                </div>
            @else
                <div class="activity-list">
                    @foreach($activities as $activity)
                        <div class="activity-entry">
                            <div>
                                <strong>{{ $activity->order_number }}</strong>
                                <div class="activity-when">{{ $activity->created_at->format('M d, Y H:i') }}</div>
                            </div>
                            <div>
                                <div class="activity-who">{{ $activity->user_name }}</div>
                                <span class="activity-badge activity-badge-{{ $activity->action }}">{{ \App\Models\OrderActivity::ACTIONS[$activity->action] ?? $activity->action }}</span>
                            </div>
                            <div class="activity-details">
                                @foreach($activity->changes ?? [] as $change)
                                    <div>
                                        <span class="activity-label">{{ $change['label'] }}:</span>
                                        @if($change['from'] !== null && $change['to'] !== null)
                                            <span class="activity-old">{{ $change['from'] }}</span> → {{ $change['to'] }}
                                        @else
                                            {{ $change['to'] ?? $change['from'] }}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                {{ $activities->links('partials.pagination', ['itemLabel' => 'entries']) }}
            @endif
        </div>
    </div>
@endsection
