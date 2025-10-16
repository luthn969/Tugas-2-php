<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Harga</th>
            <th>Author ID</th>
        </tr>
        @foreach ($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->price }}</td>
            <td>{{ $book->author_id }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>