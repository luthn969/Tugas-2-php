<!DOCTYPE html>
<html>
<head>
    <title>Data Authors</title>
</head>
<body>
    <h1>Daftar Author</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
        </tr>
        @foreach ($authors as $author)
        <tr>
            <td>{{ $author->id }}</td>
            <td>{{ $author->name }}</td>
            <td>{{ $author->email }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
