<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name') }}</title>
@vite(['resources/css/app.css','resources/js/app.js'])
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>body{font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial}</style>
</head>
<body class="bg-gray-50 text-gray-900">
<nav class="bg-white border-b px-6 py-4 flex items-center justify-between">
<a href="{{ route('assessments.create') }}" class="font-semibold">{{ config('app.name') }}</a>
<a class="text-sm" href="{{ route('assessments.index') }}">Dashboard</a>
</nav>
<main class="max-w-4xl mx-auto p-6">
@if ($errors->any())
<div class="bg-red-50 border border-red-200 text-red-800 p-3 rounded mb-4">
<ul class="list-disc ml-5">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif
{{ $slot ?? '' }}
@yield('content')
</main>
</body>
</html>