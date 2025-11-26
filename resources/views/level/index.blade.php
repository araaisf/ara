<!DOCTYPE html>
<html>
<head>
    <title>Data Level</title>
</head>
<body>
    <h1>Data Level</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Kode</th>
            <th>Nama</th>
        </tr>

        @foreach ($data as $level)
        <tr>
            <td>{{ $level->level_id }}</td>
            <td>{{ $level->level_kode }}</td>
            <td>{{ $level->level_nama }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
