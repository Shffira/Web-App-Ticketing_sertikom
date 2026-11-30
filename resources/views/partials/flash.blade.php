@if (session('success'))
    <div role="status" class="mb-6 rounded-xl border border-leaf/30 bg-leaf-soft px-4 py-3 text-sm font-semibold text-leaf">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ session('error') }}</div>
@endif
@if ($errors->has('general'))
    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ $errors->first('general') }}</div>
@endif
