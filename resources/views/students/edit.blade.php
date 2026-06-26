@extends('layouts.app')
@section('content')
    <h2>Add Student</h2>
    <from method="POST" action="{{ route('student.store') }}">
        @csrf
        <div class="mb-3">
            <label>student ID</label>
            <input type ="text" name="StudentID" class="from-control" required>
        </div>
        <div class="mb-3">
            <label>Name</label>
            <input type ="text" name="StudentName" class="from-control" required>
        </div>
        <div class="mb-3">
            <label>ROLL</label>
            <input type="text" name="ROLL" class="frome-control" required>
        </div>
        <div class="mb-3">
            <label>Section</label>
            <input type ="text" name="Section" class="from-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="Status" class="form-control"required>
                <option vaalue="preasent">present</option>
                <option value="Absent">Absent</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a herf="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </from>
@endsection








@endsection()
