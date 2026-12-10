
<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
</head>
<body>

    <h2>Update Contact Details</h2>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('contacts.update', $contact->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name"
               value="{{ old('name', $contact->name) }}">
        <br><br>

        <label>Mobile Number:</label>
        <input type="text" name="number"
               value="{{ old('number', $contact->number) }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="{{ old('email', $contact->email) }}">
        <br><br>

        <label>Address:</label>
        <textarea name="address">{{ old('address', $contact->address) }}</textarea>
        <br><br>

        <button type="submit">Update Contact</button>

    </form>

</body>
</html>
