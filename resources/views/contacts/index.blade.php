
<!DOCTYPE html>
<html>
<head>
    <title>Contact List</title>
</head>
<body>

    <h2>Contact Management System</h2>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('contacts.create') }}">
        Add New Contact
    </a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Number</th>
            <th>Email</th>
            <th>Address</th>
            <th>Action</th>
        </tr>

        @foreach($contacts as $contact)

        <tr>
            <td>{{ $contact->id }}</td>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->number }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->address }}</td>

            <td>

                <a href="{{ route('contacts.edit', $contact->id) }}">
                    Edit
                </a>

                <form action="{{ route('contacts.destroy', $contact->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        onclick="return confirm('Are you sure you want to delete?')">
                        Delete
                    </button>

                </form>

            </td>
        </tr>

        @endforeach

    </table>

</body>
</html>
