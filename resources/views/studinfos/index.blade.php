@extends('layouts.studinfo')

@section('content')
    <div class="page-section">
        <strong>Students Information</strong>
    </div>

    @if (session('success'))
        <div class="page-section">{{ session('success') }}</div>
    @endif

    <div class="page-section">
        <a href="{{ route('studinfos.create') }}"><i class="fa-solid fa-plus"></i> Add Student</a>
    </div>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Student No.</th>
                <th>Full Name</th>
                <th>Course</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>
                        @if ($student->photo)
                            <img src="{{ asset($student->photo) }}" alt="Student photo" width="60">
                        @else
                            No photo
                        @endif
                    </td>
                    <td>{{ $student->student_no }}</td>
                    <td>{{ $student->full_name }}</td>
                    <td>{{ $student->course }}</td>
                    <td>{{ $student->age }}</td>
                    <td>
                        <a href="{{ route('studinfos.show', $student) }}"><i class="fa-solid fa-eye"></i> View</a>
                        <br>
                        <a href="{{ route('studinfos.edit', $student) }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                        <br>
                        <form action="{{ route('studinfos.destroy', $student) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No student records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection