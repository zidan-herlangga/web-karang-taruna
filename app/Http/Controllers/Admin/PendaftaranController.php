<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $applications = MemberApplication::query()
            ->with('category')
            ->when(
                in_array($request->query('status'), ['pending', 'approved', 'rejected']),
                fn ($query) => $query->where('status', $request->query('status'))
            )
            ->when(
                $request->filled('q'),
                fn ($query) => $query->where(function ($q) use ($request) {
                    $term = '%' . $request->query('q') . '%';
                    $q->where('name', 'like', $term)
                        ->orWhere('school', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('motivation', 'like', $term);
                })
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pendaftaran.index', [
            'applications' => $applications,
            'statusCounts' => [
                'all' => MemberApplication::count(),
                'pending' => MemberApplication::pending()->count(),
                'approved' => MemberApplication::where('status', 'approved')->count(),
                'rejected' => MemberApplication::where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function approve(MemberApplication $application): RedirectResponse
    {
        $application->update(['status' => 'approved']);

        return back()->with('success', "Pendaftaran {$application->name} ditandai diterima.");
    }

    public function reject(MemberApplication $application): RedirectResponse
    {
        $application->update(['status' => 'rejected']);

        return back()->with('success', "Pendaftaran {$application->name} ditandai ditolak.");
    }

    public function destroy(MemberApplication $application): RedirectResponse
    {
        $application->delete();

        return redirect()
            ->route('admin.pendaftarans.index')
            ->with('success', 'Pendaftaran dihapus.');
    }
}
