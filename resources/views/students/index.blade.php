@extends('layouts.app')
@section('content')
    <h2>Student Attendance</h2>
    <a href="{{ route('students.create') }}" class="="btn btn-primary mb-3">Add Student</a>

    @if (@session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endsesif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>StudentID</th>
                    <th>Name</th>
                    <th>Roll</th>
                    <th>
                        <Section< /th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($student as $student)
                    <tr>
                        <td>{{ $student->StudentID }}</td>
                        <td>{{ $student->StudentName }}</td>
                        <td>{{ $student->Roll }}</td>
                        <td>{{ $student->Section }}</td>
                        <td>{{ $student->Status }}</td>
                        <td>
                            <a href="{{ route('students.edit', $student->StudentID) }}"
                                class="btn btn-warning btn-sm">Edit</a>
                            <a href="{{ route('students.delete', $student->StudentID) }}" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this student?')">Delete</a>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
