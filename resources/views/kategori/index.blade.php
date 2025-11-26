<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f3e8ff, #ffe9d6); /* lilac → peach */
            min-height: 100vh;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            width: 90%;
            max-width: 900px;
            background: rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(15px);
            border-radius: 22px;
            box-shadow: 0 10px 35px rgba(123, 92, 214, 0.18);
            padding: 35px;
            animation: fadeIn 0.6s ease;
        }

        h1 {
            text-align: center;
            color: #6b4cd6; 
            font-size: 34px;
            margin-bottom: 25px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
        }

        thead {
            background: linear-gradient(135deg, #d7b6ff, #f5d0ff);
        }

        th {
            padding: 15px;
            color: #4b2fa2;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
        }

        td {
            padding: 15px;
            background: rgba(255, 255, 255, 0.7);
            border-bottom: 1px solid #eadcff;
            color: #4a4a4a;
            font-size: 15px;
            font-weight: 400;
        }

        tr:hover td {
            background: #ffe4d4;
            transition: 0.25s;
        }

        /* Row alternate color */
        tbody tr:nth-child(even) td {
            background: rgba(255, 255, 255, 0.85);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Data Kategori</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Nama</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data as $item)
                <tr>
                    <td>{{ $item->kategori_id }}</td>
                    <td>{{ $item->kategori_kode }}</td>
                    <td>{{ $item->kategori_nama }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
