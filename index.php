<?php
$conn = mysqli_connect("localhost", "root", "", "latihan");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


$pesan = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $umur = $_POST['umur'];

    
    if ($nama == "" || $nim == "" || $jurusan == "" || $umur == "") {
        $pesan = "Semua data harus diisi!";
    } else {
        // INSERT DATA
        $query = "INSERT INTO mahasiswa (nama, nim, jurusan, umur)
                  VALUES ('$nama', '$nim', '$jurusan', '$umur')";
        mysqli_query($conn, $query);
        $pesan = "Data berhasil ditambahkan!";
    }
}

$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan PHP</title>
</head>
<body>

<h2>Form Mahasiswa</h2>

<form method="POST">
    <input type="text" name="nama" placeholder="Nama"><br><br>
    <input type="text" name="nim" placeholder="NIM"><br><br>
    <input type="text" name="jurusan" placeholder="Jurusan"><br><br>
    <input type="number" name="umur" placeholder="Umur"><br><br>
    <button type="submit">Kirim</button>
</form>

<p><?php echo $pesan; ?></p>

<hr>

<h2>Data Mahasiswa</h2>

<?php

while ($row = mysqli_fetch_assoc($data)) {
    echo $row['id'] . ". " . 
         $row['nama'] . " | " . 
         $row['nim'] . " | " . 
         $row['jurusan'] . " | " . 
         $row['umur'] . "<br>";
}
?>

</body>
</html>