<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SchoolApplicationController extends Controller
{
    public function index()
    {
        $applications = SchoolApplication::with(['schoolPackage', 'order'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.applications.index', compact('applications'));
    }

    public function create(Request $request)
    {
        return view('customer.applications.create', [
            'packages' => SchoolPackage::where('is_active', true)->orderBy('name')->get(),
            'selected' => (int) $request->query('paket'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_package_id' => ['required', Rule::exists('school_packages', 'id')->where('is_active', true)],
            'school_name' => ['required', 'string', 'max:150'],
            'pic_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'visit_date' => ['required', 'date', 'after:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'participant_count' => ['required', 'integer', 'min:1', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'Nomor telepon harus nomor HP Indonesia, contoh 081234567890.',
            'visit_date.after' => 'Tanggal kunjungan minimal besok.',
        ]);

        $package = SchoolPackage::findOrFail($data['school_package_id']);

        if ($data['participant_count'] < $package->min_participants) {
            throw ValidationException::withMessages([
                'participant_count' => "Paket {$package->name} minimal {$package->min_participants} peserta.",
            ]);
        }

        $application = SchoolApplication::create($data + [
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.applications.show', $application)
            ->with('success', 'Pengajuan terkirim. Admin akan meninjaunya sebelum Anda membayar.');
    }

    public function show(SchoolApplication $application)
    {
        abort_unless($application->user_id === auth()->id(), 403, 'Pengajuan ini bukan milik Anda.');

        $application->load(['schoolPackage', 'order']);

        return view('customer.applications.show', compact('application'));
    }
}
