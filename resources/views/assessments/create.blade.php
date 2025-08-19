{{-- resources/views/assessments/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create Assessment')

@section('content')
<div class="container">
    <h1>Create Assessment</h1>

    <form method="POST" action="{{ route('assessments.store') }}">
        @csrf

        <div class="mb-3">
            <label>Age Range</label>
            <select name="age_range" class="form-control">
                <option value="">-- select --</option>
                @foreach($ageRanges as $r)
                    <option value="{{ $r }}" @selected(old('age_range')===$r)>{{ $r }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>CGPA Range</label>
            <select name="cgpa_range" class="form-control">
                <option value="">-- select --</option>
                @foreach($cgpaRanges as $r)
                    <option value="{{ $r }}" @selected(old('cgpa_range')===$r)>{{ $r }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Academic Year</label>
            <select name="academic_year" class="form-control">
                <option value="">-- select --</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" @selected(old('academic_year')===$y)>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Scholarship</label>
            <select name="scholarship" class="form-control" required>
                <option value="1" @selected(old('scholarship')==='1')>Yes</option>
                <option value="0" @selected(old('scholarship')==='0')>No</option>
            </select>
        </div>

        {{-- PHQ/GAD/PSS ইনপুটগুলো এখানে রাখুন --}}

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
