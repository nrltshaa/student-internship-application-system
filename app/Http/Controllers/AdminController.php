<?php

namespace App\Http\Controllers;

use App\Models\InternshipApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Position dropdown options
    /** @return list<string> */
    private function getPositions(): array
    {
        return [
            'Accountant',
            'Administrative Assistant',
            'Business Analyst',
            'Customer Service Representative',
            'Data Analyst',
            'Graphic Designer',
            'Human Resources Executive',
            'Marketing Executive',
            'Project Manager',
            'Software Developer',
            'Web Developer',
            'Software Tester',
        ];
    }

    // State dropdown options
    /** @return list<string> */
    private function getStates(): array
    {
        return [
            'Johor',
            'Kedah',
            'Kelantan',
            'Melaka',
            'Negeri Sembilan',
            'Pahang',
            'Penang',
            'Perak',
            'Perlis',
            'Sabah',
            'Sarawak',
            'Selangor',
            'Terengganu',
            'Wilayah Persekutuan Kuala Lumpur',
            'Wilayah Persekutuan Labuan',
            'Wilayah Persekutuan Putrajaya',
        ];
    }

    // Display pending applications
    public function dashboard(Request $request): View
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
        ]);

        $query = InternshipApplication::with('user')
            ->where('status', 'Pending');

        // Search by company name
        if (! empty($filters['search'])) {
            $query->where(
                'company_name',
                'like',
                '%'.$filters['search'].'%'
            );
        }

        // Filter by position
        if (! empty($filters['position'])) {
            $query->where(
                'position',
                $filters['position']
            );
        }

        // Filter by state
        if (! empty($filters['state'])) {
            $query->where(
                'state',
                $filters['state']
            );
        }

        // Retrieve filtered applications
        $applications = $query->latest()->get();

        // Count all pending applications
        $pendingCount = InternshipApplication::where(
            'status',
            'Pending'
        )->count();

        $positions = $this->getPositions();
        $states = $this->getStates();

        return view('admin.dashboard', compact(
            'applications',
            'pendingCount',
            'positions',
            'states'
        ));
    }

    // Display all applications
    public function allApplications(Request $request): View
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'status' => 'nullable|in:Pending,Approved,Rejected',
        ]);

        $query = InternshipApplication::with('user');

        // Search by company name or student name
        if (! empty($filters['search'])) {

            $search = $filters['search'];

            $query->where(function ($q) use ($search) {

                $q->where(
                    'company_name',
                    'like',
                    '%'.$search.'%'
                )
                    ->orWhereHas('user', function ($userQuery) use ($search) {

                        $userQuery->where(
                            'name',
                            'like',
                            '%'.$search.'%'
                        );

                    });
            });
        }

        // Filter by position
        if (! empty($filters['position'])) {
            $query->where(
                'position',
                $filters['position']
            );
        }

        // Filter by state
        if (! empty($filters['state'])) {
            $query->where(
                'state',
                $filters['state']
            );
        }

        // Filter by application status
        if (! empty($filters['status'])) {
            $query->where(
                'status',
                $filters['status']
            );
        }

        // Retrieve all filtered applications
        $applications = $query->latest()->get();

        // Count applications
        $totalCount = InternshipApplication::count();

        $pendingCount = InternshipApplication::where(
            'status',
            'Pending'
        )->count();

        $approvedCount = InternshipApplication::where(
            'status',
            'Approved'
        )->count();

        $rejectedCount = InternshipApplication::where(
            'status',
            'Rejected'
        )->count();

        // Dropdown options
        $positions = $this->getPositions();
        $states = $this->getStates();

        return view('admin.all', compact(
            'applications',
            'positions',
            'states',
            'totalCount',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    // Approve application
    public function approve(
        InternshipApplication $application
    ): RedirectResponse {
        $updated = InternshipApplication::whereKey(
            $application->id
        )
            ->where('status', 'Pending')
            ->update([
                'status' => 'Approved',
            ]);

        abort_unless(
            $updated > 0,
            409,
            'Application already reviewed.'
        );

        return redirect()->route(
            'admin.approved',
            $application
        );
    }

    // Reject application
    public function reject(
        InternshipApplication $application
    ): RedirectResponse {
        $updated = InternshipApplication::whereKey(
            $application->id
        )
            ->where('status', 'Pending')
            ->update([
                'status' => 'Rejected',
            ]);

        abort_unless(
            $updated > 0,
            409,
            'Application already reviewed.'
        );

        return redirect()->route(
            'admin.rejected',
            $application
        );
    }

    // Display approved application details
    public function approved(
        InternshipApplication $application
    ): View {
        abort_unless(
            $application->status === 'Approved',
            404
        );

        $application->load('user');

        return view(
            'admin.approved',
            compact('application')
        );
    }

    // Display rejected application details
    public function rejected(
        InternshipApplication $application
    ): View {
        abort_unless(
            $application->status === 'Rejected',
            404
        );

        $application->load('user');

        return view(
            'admin.rejected',
            compact('application')
        );
    }
}
