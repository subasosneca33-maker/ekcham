@extends('layouts.studinfo')

@section('content')
    <table class="page-section">
        <tr>
            <td><strong>Student Details</strong></td>
        </tr>
    </table>

    <table>
        <tr>
            <th>Student No.</th>
            <td>{{ $studinfo->student_no }}</td>
        </tr>
        <tr>
            <th>Full Name</th>
            <td>{{ $studinfo->full_name }}</td>
        </tr>
        <tr>
            <th>Course</th>
            <td>{{ $studinfo->course }}</td>
        </tr>
        <tr>
            <th>Age</th>
            <td>{{ $studinfo->age }}</td>
        </tr>
        <tr>
            <th>Photo</th>
            <td>
                @if ($studinfo->photo)
                    <img src="{{ asset($studinfo->photo) }}" alt="Student photo" width="120">
                @else
                    No photo
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2"><a href="{{ route('studinfos.index') }}">Back</a></td>
        </tr>
    </table>
@endsection