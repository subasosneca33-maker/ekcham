<table>
    <tr>
        <th><label for="student_no">Student No.</label></th>
        <td><input id="student_no" name="student_no" type="text" value="{{ old('student_no', $studinfo->student_no ?? '') }}"></td>
    </tr>
    <tr>
        <th><label for="full_name">Full Name</label></th>
        <td><input id="full_name" name="full_name" type="text" value="{{ old('full_name', $studinfo->full_name ?? '') }}"></td>
    </tr>
    <tr>
        <th><label for="course">Course</label></th>
        <td><input id="course" name="course" type="text" value="{{ old('course', $studinfo->course ?? '') }}"></td>
    </tr>
    <tr>
        <th><label for="age">Age</label></th>
        <td><input id="age" name="age" type="number" value="{{ old('age', $studinfo->age ?? '') }}"></td>
    </tr>
    <tr>
        <th><label for="photo">Photo</label></th>
        <td><input id="photo" name="photo" type="file" accept="image/*"></td>
    </tr>
</table>