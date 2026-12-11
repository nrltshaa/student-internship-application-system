<?php

namespace App\Http\Controllers;

use App\Models\InternshipApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternshipApplicationController extends Controller
{
    public function index(): View
    {
        $applications = InternshipApplication::where('user_id', Auth::id())
            ->latest('application_date')
            ->get();

        return view('internship.index', compact('applications'));
    }

    public function create(): View
    {
        return view('internship.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'application_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        InternshipApplication::create([
            ...$validated,
            'user_id' => Auth::id(),
            'status' => 'Pending',
        ]);

        return redirect()->route('internship.index')->with('success', 'Application submitted successfully.');
    }

    public function edit(InternshipApplication $internship): View
    {
        $this->ensureStudentCanManage($internship);

        return view('internship.edit', compact('internship'));
    }

    public function update(Request $request, InternshipApplication $internship): RedirectResponse
    {
        $this->ensureStudentCanManage($internship);

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'application_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $internship->update($validated);

        return redirect()->route('internship.index')->with('success', 'Application updated successfully.');
    }

    public function destroy(InternshipApplication $internship): RedirectResponse
    {
        $this->ensureStudentCanManage($internship);
        $internship->delete();

        return redirect()->route('internship.index')->with('success', 'Application deleted successfully.');
    }

    private function ensureStudentCanManage(InternshipApplication $internship): void
    {
        abort_unless($internship->user_id === Auth::id(), 403);
        abort_unless($internship->status === 'Pending', 403, 'Only pending applications can be changed.');
    }
}
