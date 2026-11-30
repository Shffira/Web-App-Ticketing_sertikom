<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolApplication;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SchoolApplicationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $applications = SchoolApplication::with(['schoolPackage', 'user'])
            ->when(in_array($status, array_keys(SchoolApplication::LABELS), true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications.index', compact('applications', 'status'));
    }

    public function show(SchoolApplication $application)
    {
        $application->load(['schoolPackage', 'user', 'reviewer', 'order']);

        return view('admin.applications.show', compact('application'));
    }

    public function approve(Request $request, SchoolApplication $application, OrderService $orders)
    {
        $request->validate(['approve_note' => ['nullable', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $application, $orders) {
            $fresh = SchoolApplication::with('schoolPackage')->lockForUpdate()->findOrFail($application->id);
            $this->ensurePending($fresh);

            $fresh->update([
                'status' => 'approved',
                'admin_note' => $request->input('approve_note'),
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $orders->createFromApplication($fresh);
        });

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Pengajuan disetujui. Pesanan dibuat dan pelanggan bisa membayar.');
    }

    public function reject(Request $request, SchoolApplication $application)
    {
        $data = $request->validate(['admin_note' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $application, $data) {
            $fresh = SchoolApplication::lockForUpdate()->findOrFail($application->id);
            $this->ensurePending($fresh);

            $fresh->update([
                'status' => 'rejected',
                'admin_note' => $data['admin_note'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Pengajuan ditolak.');
    }

    private function ensurePending(SchoolApplication $application): void
    {
        if ($application->status !== 'pending') {
            throw ValidationException::withMessages(['general' => 'Pengajuan ini sudah diproses sebelumnya.']);
        }
    }
}
