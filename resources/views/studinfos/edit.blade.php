@extends('layouts.studinfo')

@section('content')
    <form action="{{ route('studinfos.update', $studinfo) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <table class="page-section">
            <tr>
                <td><strong>Edit Student</strong></td>
            </tr>
            @if ($errors->any())
                <tr>
                    <td>
                        <table>
                            @foreach ($errors->all() as $error)
                                <tr>
                                    <td>{{ $error }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>
            @endif
        </table>

        @include('studinfos.form', ['studinfo' => $studinfo])

        <table class="page-section">
            <tr>
                <td>
                    <button type="submit">Update</button>
                </td>
            </tr>
        </table>
    </form>
@endsection