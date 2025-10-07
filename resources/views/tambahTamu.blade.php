<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width= , initial-scale=1.0">
    <title>Form Tamu</title>
</head>
<body>
    <h2>Tambah Tamu</h2>
    <form action="/tambahTamu" method="post">
        @csrf
        <label>Nama:</label>
        <input type="text" name="nama"><br><br>
       
        <label>Umur:</label>
        <input type="number" name="umur"><br><br>
       
        <label>Alamat:</label> 
       <textarea type="text" name="alamat" ></textarea><br><br>

       <button type="submit">Kirim</button>
    
</body>
</html>