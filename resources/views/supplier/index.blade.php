<h1>Data Supplier</h1>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Telepon</th>
    </tr>
    @foreach ($data as $item)
    <tr>
        <td>{{ $item->supplier_id }}</td>
        <td>{{ $item->supplier_kode }}</td>
        <td>{{ $item->supplier_nama }}</td>
        <td>{{ $item->supplier_alamat }}</td>
        <td>{{ $item->supplier_telp }}</td>
    </tr> 
    @endforeach
</table> 
