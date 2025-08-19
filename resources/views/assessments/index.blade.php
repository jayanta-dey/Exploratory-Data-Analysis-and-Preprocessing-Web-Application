@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-4">Dashboard</h1>
<div class="bg-white rounded-2xl shadow overflow-hidden">
<table class="w-full text-sm">
<thead class="bg-gray-100">
<tr>
<th class="text-left p-3">#</th>
<th class="text-left p-3">Created</th>
<th class="text-left p-3">Age(mid)</th>
<th class="text-left p-3">Gender(bin)</th>
<th class="text-left p-3">CGPA(mid)</th>
<th class="text-left p-3">PHQ</th>
<th class="text-left p-3">GAD</th>
<th class="text-left p-3">PSS</th>
<th class="text-left p-3"></th>
</tr>
</thead>
<tbody>
@foreach ($assessments as $a)
<tr class="border-b">
<td class="p-3">{{ $a->id }}</td>
<td class="p-3">{{ $a->created_at->format('Y-m-d H:i') }}</td>
<td class="p-3">{{ $a->age_midpoint }}</td>
<td class="p-3">{{ $a->gender_bin ?? 'N/A' }}</td>
<td class="p-3">{{ $a->cgpa_midpoint }}</td>
<td class="p-3">{{ $a->phq_total }} ({{ $a->phq_severity }})</td>
<td class="p-3">{{ $a->gad_total }} ({{ $a->gad_severity }})</td>
<td class="p-3">{{ $a->pss_total }} ({{ $a->pss_severity }})</td>
<td class="p-3"><a class="text-indigo-600" href="{{ route('assessments.show',$a) }}">View</a></td>
</tr>
@endforeach
</tbody>
</table>
</div>
<div class="mt-4">{{ $assessments->links() }}</div>
@endsection