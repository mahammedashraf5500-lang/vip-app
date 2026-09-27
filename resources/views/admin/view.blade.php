<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Gender</th>
        </tr>
    </thead>
    <tbody>
        @foreach($admins as $admin)
        <tr>
            <td>{{ ++$key }}</td>
            <td>{{ $admin->name }}</td>
            <td>{{ $admin->email }}</td>
            <td>{{ $admin->age }}</td>
            <td>{{ $admin->gender }}</td>
            <td><a href="{{ route('admin.edit', $admin->id) }}">Edit</a></td>
            <td><form action="{{ route('admin.destroy', $admin->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
    </table>