
@extends('layouts.admin')

@section('title', 'Application ' . $application->status)

@section('banner-label')
    {{ $isApproved ? '✓' : '✕' }}
    ADMIN REVIEW · COMPLETED
@endsection

@section('banner-title')
    Application {{ strtolower($application->status) }}
@endsection

@section('banner-description')
    {{ $application->user?->name ?? 'Student' }}'s
    internship application has been
    {{ strtolower($application->status) }}.
    View the details below.
@endsection

@section('content')

<div class="section-heading">

    <h2>
        {{ $application->status }} application
    </h2>

    <span class="muted">
        ♙ Read-only details
    </span>

</div>

<div class="review-grid">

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

            <span class="status-badge {{ $isApproved ? 'approved' : 'rejected' }}">
                {{ $isApproved ? '✓' : '⊗' }}
                {{ $application->status }}
            </span>

        </div>

        <div
            class="application-details"
            style="grid-template-columns: repeat(3, minmax(0, 1fr));"
        >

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
                <div class="detail-label">▦ Application date</div>

                <div class="detail-value">
                    {{ $application->application_date->format('d/m/Y') }}
                </div>
            </div>

        </div>

        <div class="remarks"><strong>Remarks</strong>{{ $application->remarks ?: 'No remarks provided.' }}</div>

        <div class="card-footer">

            <div>
                <strong>Review complete</strong>

                <div class="muted">
                    This application is no longer awaiting a decision.
                </div>
            </div>

            <a
                href="{{ route('admin.dashboard') }}"
                class="back-button"
            >
                ← &nbsp; Back to Admin Review
            </a>

        </div>

    </article>

    <aside class="advice-panel">

        @if($isApproved)

            <div class="small-label">
                A BRIGHT NEXT CHAPTER
            </div>

            <h2>
                Bright futures.<br>
                New beginnings.
            </h2>

        @else

            <div class="small-label">
                A THOUGHTFUL NEXT STEP
            </div>

            <h2>
                Bright futures.<br>
                Considered<br>
                decisions.
            </h2>

        @endif

        <div class="peach-line"></div>

        <h3>☑ &nbsp; Decision complete</h3>

        <p>
            The {{ strtolower($application->status) }}
            application is shown here for reference.
            Return to Admin Review to continue.
        </p>

    </aside>

</div>

@endsection
