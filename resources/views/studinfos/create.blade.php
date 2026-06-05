<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h2>Add Student</h2>

    <form action="{{ route('studinfos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Student No.</label>
            <input type="text" name="student_no" value="{{ old('student_no') }}">
            @error('student_no')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>Full Name</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}">
            @error('full_name')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>Course</label>
            <input type="text" name="course" value="{{ old('course') }}">
            @error('course')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>Age</label>
            <input type="number" name="age" value="{{ old('age') }}">
            @error('age')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label>Photo</label>
            <input type="file" name="photo">
            @error('photo')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Save</button>
        <a href="{{ route('studinfos.index') }}">Cancel</a>
    </form>

</body>
</html>