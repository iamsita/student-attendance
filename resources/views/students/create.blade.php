@extends('layouts.app')
@section('content')
    <h2>Add Student</h2>
    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <div class="mb-3">
            <label>Student ID</label>
            <input type="text" name="StudentID" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="StudentName" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Roll</label>
            <input type="text" name="Roll" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Section</label>
            <input type="text" name="Section" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="Status" class="form-control" required>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>
        </div>
        <button typw="submit" class="btn btn-success">Save</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
