
<!DOCTYPE html>
<html>
<head>
    <title>Add Contact</title>
</head>
<body>

    <h2>Contact Registration Form</h2>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('contacts.store') }}" method="POST">

        @csrf

        <label>Name:</label>
        <input type="text" name="name"
               value="{{ old('name') }}">
        <br><br>

        <label>Mobile Number:</label>
        <input type="text" name="number"
               value="{{ old('number') }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="{{ old('email') }}">
        <br><br>

        <label>Address:</label>
        <textarea name="address">{{ old('address') }}</textarea>
        <br><br>

        <button type="submit">Save Contact</button>

    </form>

    <br>

    <a href="{{ route('contacts.index') }}">View Contacts</a>

</body>
</html>
