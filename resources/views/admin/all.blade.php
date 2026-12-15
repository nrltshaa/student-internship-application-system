
@extends('layouts.admin')

@section('content')

<style>
    .all-container {
        max-width: 1200px;
        margin: 35px auto;
        padding: 0 24px;
        color: #294b3d;
    }

    .all-banner {
        background: #294b3d;
        border-radius: 16px;
        padding: 35px;
        color: white;
        margin-bottom: 25px;
    }

    .all-banner h1 {
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .all-banner p {
        font-size: 14px;
        color: #dce9df;
    }

    /* Summary Cards */

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .summary-card {
        background: white;
        border: 1px solid #dfe5dc;
        border-radius: 12px;
        padding: 22px;
    }

    .summary-card p {
        font-size: 13px;
        color: #748278;
        margin-bottom: 10px;
    }

    .summary-card h2 {
        font-size: 30px;
        font-weight: 700;
    }

    .total-number {
        color: #294b3d;
    }

    .pending-number {
        color: #b68a26;
    }

    .approved-number {
        color: #287343;
    }

    .rejected-number {
        color: #b63d3d;
    }

    /* Status Tabs */

    .status-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .status-tab {
        background: white;
        border: 1px solid #dce3da;
        border-radius: 8px;
        padding: 10px 24px;
        color: #294b3d;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: 0.2s;
    }

    .status-tab:hover {
        background: #e6eee6;
    }

    .status-tab.active {
        background: #294b3d;
        color: white;
        border-color: #294b3d;
    }

    /* Search and Filters */

    .all-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .all-filters input,
    .all-filters select {
        flex: 1;
        min-width: 160px;
        padding: 12px;
        border: 1px solid #dce3da;
        border-radius: 8px;
        background: white;
        color: #294b3d;
        font-size: 14px;
    }

    .all-filters input {
        flex: 2;
    }

    .all-filters input:focus,
    .all-filters select:focus {
        outline: 2px solid #9db7a6;
    }

    .filter-button {
        background: #294b3d;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
    }

    .filter-button:hover {
        background: #1e3c30;
    }

    .reset-button {
        background: #e9ede6;
        color: #294b3d;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
    }

    .record-count {
        color: #748278;
        font-size: 14px;
        margin-bottom: 16px;
    }

    /* Application Cards */

    .application-record {
        background: white;
        border: 1px solid #dfe5dc;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 18px;
    }

    .record-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e7ebe5;
    }

    .company-icon {
        width: 50px;
        height: 50px;
        background: #e6eee6;
        color: #294b3d;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 700;
    }

    .company-info {
        flex: 1;
    }

    .company-info h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .company-info p {
        font-size: 13px;
        color: #748278;
    }

    .record-status {
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-approved {
        background: #e0f2e5;
        color: #287343;
    }

    .status-rejected {
        background: #fce4e4;
        color: #b63d3d;
    }

    .status-pending {
        background: #fff1ce;
        color: #956b13;
    }

    .record-details {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        padding: 22px 0;
    }

    .record-details small {
        display: block;
        color: #748278;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .record-details p {
        font-size: 14px;
        font-weight: 500;
    }

    .record-footer {
        text-align: right;
    }

    .record-footer a,
    .record-footer summary {
        color: #294b3d;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .remarks-box {
        background: #f5f7f2;
        padding: 16px;
        border-radius: 8px;
        margin-top: 15px;
        text-align: left;
        font-size: 14px;
    }

    .empty-records {
        background: white;
        border: 1px solid #dfe5dc;
        border-radius: 14px;
        padding: 60px 20px;
        text-align: center;
    }

    .empty-records h3 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .empty-records p {
        color: #748278;
        font-size: 14px;
    }

    /* Responsive Design */

    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .record-details {
            grid-template-columns: repeat(2, 1fr);
        }

        .all-banner {
            padding: 24px;
        }

        .all-filters {
            flex-direction: column;
        }

        .all-filters input,
        .all-filters select {
            width: 100%;
        }
    }

    /* Compact all-applications page to match the student interface scale. */
    .all-container {
        max-width: none;
        margin: 20px 0;
        padding: 0;
    }

    .all-banner {
        border-radius: 20px;
        padding: 24px 28px;
        margin-bottom: 18px;
    }

    .all-banner h1 {
        font-size: 25px;
        margin-bottom: 6px;
    }

    .all-banner p {
        font-size: 13px;
    }

    .summary-grid {
        gap: 12px;
        margin-bottom: 20px;
    }

    .summary-card {
        border-radius: 14px;
        padding: 17px;
    }

    .summary-card p {
        font-size: 11px;
        margin-bottom: 7px;
    }

    .summary-card h2 {
        font-size: 24px;
    }

    .status-tabs {
        gap: 8px;
        margin-bottom: 14px;
    }

    .status-tab {
        padding: 8px 16px;
        font-size: 12px;
    }

    .all-filters {
        gap: 9px;
        margin-bottom: 18px;
    }

    .all-filters input,
    .all-filters select {
        min-width: 140px;
        padding: 10px 11px;
        font-size: 12px;
    }

    .filter-button,
    .reset-button {
        padding: 10px 16px;
        font-size: 12px;
    }

    .record-count {
        font-size: 11px;
        margin-bottom: 12px;
    }

    .application-record {
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 14px;
    }

    .record-header {
        gap: 12px;
        padding-bottom: 14px;
    }

    .company-icon {
        width: 44px;
        height: 44px;
        font-size: 14px;
    }

    .company-info h3 {
        font-size: 16px;
    }

    .company-info p,
    .record-details p,
    .remarks-box {
        font-size: 12px;
    }

    .record-status {
        padding: 6px 11px;
        font-size: 11px;
    }

    .record-details {
        gap: 14px;
        padding: 17px 0;
    }

    .record-details small {
        font-size: 11px;
        margin-bottom: 4px;
    }

    .record-footer a,
    .record-footer summary {
        font-size: 12px;
    }

    .remarks-box {
        padding: 13px;
        margin-top: 12px;
    }

    .empty-records {
        border-radius: 16px;
        padding: 42px 18px;
    }

    .empty-records h3 {
        font-size: 16px;
    }

    .empty-records p {
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .all-container {
            margin: 16px 0;
        }

        .all-banner {
            padding: 20px;
        }
    }

    .summary-card:nth-child(2) {
        animation-delay: 60ms;
    }

    .summary-card:nth-child(3) {
        animation-delay: 100ms;
    }

    .summary-card:nth-child(4) {
        animation-delay: 140ms;
    }
</style>

<div class="all-container">

    {{-- Page Banner --}}

    <div class="all-banner">
        <h1>All Applications</h1>

        <p>
            View and track all student internship applications.
        </p>
    </div>

    {{-- Summary Cards --}}

    <div class="summary-grid">

        <div class="summary-card">
            <p>Total Applications</p>

            <h2 class="total-number">
                {{ $totalCount }}
            </h2>
        </div>

        <div class="summary-card">
            <p>Pending Applications</p>

            <h2 class="pending-number">
                {{ $pendingCount }}
            </h2>
        </div>

        <div class="summary-card">
            <p>Approved Applications</p>

            <h2 class="approved-number">
                {{ $approvedCount }}
            </h2>
        </div>

        <div class="summary-card">
            <p>Rejected Applications</p>

            <h2 class="rejected-number">
                {{ $rejectedCount }}
            </h2>
        </div>

    </div>

    {{-- Status Tabs --}}

    <div class="status-tabs">

        @foreach (['All', 'Pending', 'Approved', 'Rejected'] as $status)

            <a href="{{ route('admin.all', array_merge(
                request()->only(['search', 'position', 'state']),
                ['status' => $status === 'All' ? null : $status]
            )) }}"
               class="status-tab
               {{ (request('status') ?: 'All') === $status ? 'active' : '' }}">

                {{ $status }}

            </a>

        @endforeach

    </div>

    {{-- Search and Filter Form --}}

    <form method="GET"
          action="{{ route('admin.all') }}"
          class="all-filters">

        <input type="hidden"
               name="status"
               value="{{ request('status') }}">

        <input type="text"
               name="search"
               placeholder="Search company or student..."
               value="{{ request('search') }}">

        {{-- Position Filter --}}

        <select name="position">

            <option value="">All Positions</option>

            @foreach ($positions as $position)

                <option value="{{ $position }}"
                    @selected(request('position') === $position)>

                    {{ $position }}

                </option>

            @endforeach

        </select>

        {{-- State Filter --}}

        <select name="state">

            <option value="">All States</option>

            @foreach ($states as $state)

                <option value="{{ $state }}"
                    @selected(request('state') === $state)>

                    {{ $state }}

                </option>

            @endforeach

        </select>

        <button type="submit" class="filter-button">
            Search
        </button>

        <a href="{{ route('admin.all') }}"
           class="reset-button">

            Reset

        </a>

    </form>

    {{-- Application Count --}}

    <p class="record-count">
        Showing {{ $applications->count() }} application(s)
    </p>

    {{-- Application List --}}

    @forelse ($applications as $application)

        <div class="application-record">

            <div class="record-header">

                <div class="company-icon">

                    {{ strtoupper(substr(
                        $application->company_name,
                        0,
                        2
                    )) }}

                </div>

                <div class="company-info">

                    <h3>
                        {{ $application->company_name }}
                    </h3>

                    <p>Internship Application</p>

                </div>

                <span class="record-status status-{{ strtolower($application->status) }}">

                    {{ $application->status }}

                </span>

            </div>

            {{-- Application Information --}}

            <div class="record-details">

                <div>
                    <small>Student Name</small>

                    <p>
                        {{ $application->user->name ?? 'Unknown' }}
                    </p>
                </div>

                <div>
                    <small>Position</small>

                    <p>{{ $application->position }}</p>
                </div>

                <div>
                    <small>State</small>

                    <p>{{ $application->state }}</p>
                </div>

                <div>
                    <small>Application Date</small>

                    <p>
                        {{ \Carbon\Carbon::parse(
                            $application->application_date
                        )->format('d/m/Y') }}
                    </p>
                </div>

            </div>

            {{-- View Details --}}

            <div class="record-footer">

                @if ($application->status === 'Approved')

                    <a href="{{ route('admin.approved', $application->id) }}">

                        View Details &rarr;

                    </a>

                @elseif ($application->status === 'Rejected')

                    <a href="{{ route('admin.rejected', $application->id) }}">

                        View Details &rarr;

                    </a>

                @else

                    <details>

                        <summary>View Details</summary>

                        <div class="remarks-box">

                            <strong>Remarks:</strong>

                            <p>
                                {{ $application->remarks ?: 'No remarks provided.' }}
                            </p>

                        </div>

                    </details>

                @endif

            </div>

        </div>

    @empty

        <div class="empty-records">

            <h3>No Applications Found</h3>

            <p>
                There are no applications matching your filters.
            </p>

        </div>

    @endforelse

</div>

@endsection
