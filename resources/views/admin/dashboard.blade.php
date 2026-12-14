
@extends('layouts.admin')

@section('title', 'Pending Applications')

@section('banner-title', 'Pending Applications')

@section('banner-description')
    Review each application. Help the next chapter begin.
@endsection

@section('content')

<div class="section-heading">
    <h2>
        Awaiting your review

        <span class="count-badge">
            {{ $pendingCount }}
        </span>
    </h2>

    <span class="muted">
        {{ $applications->count() }} pending
        {{ Str::plural('application', $applications->count()) }}
    </span>
</div>

<!-- Search and Filter -->

<form
    method="GET"
    action="{{ route('admin.dashboard') }}"
    class="filter-bar"
    id="filterForm"
>
    <input
        type="search"
        name="search"
        id="searchInput"
        placeholder="Search company name..."
        value="{{ request('search') }}"
        aria-label="Search company name"
    >

    <select
        name="position"
        aria-label="Filter by position"
        onchange="this.form.submit()"
    >
        <option value="">All positions</option>

        @foreach($positions as $position)
            <option
                value="{{ $position }}"
                @selected(request('position') === $position)
            >
                {{ $position }}
            </option>
        @endforeach
    </select>

    <select
        name="state"
        aria-label="Filter by state"
        onchange="this.form.submit()"
    >
        <option value="">All states</option>

        @foreach($states as $state)
            <option
                value="{{ $state }}"
                @selected(request('state') === $state)
            >
                {{ $state }}
            </option>
        @endforeach
    </select>

    <a
        href="{{ route('admin.dashboard') }}"
        class="reset-button"
    >
        Reset
    </a>
</form>

<div class="review-grid">

    <div>

        @forelse($applications as $application)

            <article class="application-card">

                <div class="card-header">

                    <div class="company-info">

                        <div class="company-logo">
                            {{ Str::upper(Str::substr($application->company_name, 0, 3)) }}
                        </div>

                        <div>
                            <div class="small-label">
                                INTERNSHIP APPLICATION
                            </div>

                            <h3 class="company-name">
                                {{ $application->company_name }}
                            </h3>
                        </div>

                    </div>

                    <span class="status-badge pending">
                        ◷ Pending
                    </span>

                </div>

                <div class="application-details">

                    <div>
                        <div class="detail-label">♙ Student</div>
                        <div class="detail-value">
                            {{ $application->user?->name ?? 'Unknown student' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">▣ Position</div>
                        <div class="detail-value">
                            {{ $application->position }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">▦ Date</div>
                        <div class="detail-value">
                            {{ $application->application_date->format('d/m/Y') }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">State</div>
                        <div class="detail-value">
                            {{ $application->state }}
                        </div>
                    </div>

                </div>

                <div class="remarks"><strong>Remarks</strong>{{ $application->remarks ?: 'No remarks provided.' }}</div>

                <div class="card-footer">

                    <div>
                        <strong>Ready to decide?</strong>

                        <div class="muted">
                            Choose a decision for this application.
                        </div>
                    </div>

                    <div class="action-buttons">

                        <form
                            method="POST"
                            action="{{ route('admin.reject', $application) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="reject-button"
                            >
                                ✕ &nbsp; Reject
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('admin.approve', $application) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="approve-button"
                            >
                                ✓ &nbsp; Approve
                            </button>
                        </form>

                    </div>

                </div>

            </article>

        @empty

            <div class="empty-state">
                <h2>No pending applications found.</h2>

                <p class="muted">
                    New student applications will appear here
                    when they are submitted.
                </p>
            </div>

        @endforelse

    </div>

    <!-- Right Side Panel -->

    <aside class="advice-panel">

        <div class="small-label">
            A THOUGHTFUL NEXT STEP
        </div>

        <h2>
            Bright futures.<br>
            Considered<br>
            decisions.
        </h2>

        <div class="peach-line"></div>

        <h3>☑ &nbsp; Before you decide</h3>

        <p>
            Review the student, position, date and remarks
            before choosing Approve or Reject.
        </p>

    </aside>

</div>

@endsection

@section('scripts')

<script>
    const searchInput = document.getElementById('searchInput');
    const filterForm = document.getElementById('filterForm');

    let searchTimer;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            filterForm.submit();
        }, 700);
    });
</script>

@endsection
