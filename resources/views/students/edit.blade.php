
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Update Student</h2>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('students.update', $student->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    Name:
    <input type="text" name="name"
           value="{{ old('name', $student->name) }}">
    <br><br>

    Email:
    <input type="email" name="email"
           value="{{ old('email', $student->email) }}">
    <br><br>

    Age:
    <input type="number" name="age"
           value="{{ old('age', $student->age) }}">
    <br><br>

    <button type="submit">Update Student</button>

</form>

<br>

<a href="{{ route('students.index') }}">Back</a>

</body>
</html>
