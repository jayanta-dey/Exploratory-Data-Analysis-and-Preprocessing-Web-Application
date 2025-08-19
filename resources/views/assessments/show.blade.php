@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-4">Your Result</h1>
<div class="grid md:grid-cols-3 gap-4">
<div class="bg-white p-5 rounded-2xl shadow">
<div class="text-sm text-gray-500">PHQ‑9 (Depression)</div>
<div class="text-3xl font-bold">{{ $assessment->phq_total }}</div>
<div class="mt-1">Severity: <span class="font-semibold">{{ $assessment->phq_severity }}</span></div>
</div>
<div class="bg-white p-5 rounded-2xl shadow">
<div class="text-sm text-gray-500">GAD‑7 (Anxiety)</div>
<div class="text-3xl font-bold">{{ $assessment->gad_total }}</div>
<div class="mt-1">Severity: <span class="font-semibold">{{ $assessment->gad_severity }}</span></div>
</div>
<div class="bg-white p-5 rounded-2xl shadow">
<div class="text-sm text-gray-500">PSS‑10 (Stress)</div>
<div class="text-3xl font-bold">{{ $assessment->pss_total }}</div>
<div class="mt-1">Severity: <span class="font-semibold">{{ $assessment->pss_severity }}</span></div>
</div>
</div>


<div class="mt-6 bg-white p-5 rounded-2xl shadow">
<h2 class="text-xl font-semibold mb-3">Demographics (preprocessed)</h2>
<dl class="grid md:grid-cols-3 gap-4">
<div><dt class="text-gray-500 text-sm">Age Range</dt><dd>{{ $assessment->age_range }} (mid: {{ $assessment->age_midpoint }})</dd></div>
<div><dt class="text-gray-500 text-sm">Gender</dt><dd>{{ $assessment->gender }} (bin: {{ $assessment->gender_bin ?? 'N/A' }})</dd></div>
<div><dt class="text-gray-500 text-sm">Academic Year</dt><dd>{{ $assessment->academic_year }}</dd></div>
<div><dt class="text-gray-500 text-sm">CGPA Range</dt><dd>{{ $assessment->cgpa_range }} (mid: {{ $assessment->cgpa_midpoint }})</dd></div>
<div><dt class="text-gray-500 text-sm">Scholarship</dt><dd>{{ $assessment->scholarship ? 'Yes' : 'No' }}</dd></div>
</dl>
</div>


<div class="mt-6 flex gap-3">
<a href="{{ route('assessments.create') }}" class="px-4 py-2 border rounded">Take Again</a>
<a href="{{ route('assessments.index') }}" class="px-4 py-2 border rounded">Dashboard</a>
</div>
@endsection