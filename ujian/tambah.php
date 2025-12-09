<?php
$host="localhost";
$db="ujian_khalil";
$user="root";
$pass="";

$conn=mysqli_connect($host,$user,$pass,$db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $nama_lengkap = $_POST['nama_lengkap'];
    $nis = $_POST['nis'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    $sql= "INSERT INTO siswa (nama_lengkap, nis, kelas, jurusan) VALUES ('$nama_lengkap', '$nis', '$kelas', '$jurusan')";

    if ($conn->query($sql)) {
        echo "Berhasil";
    } else {
        echo "Gagal: " . $conn->error;
    }

    mysqli_close($conn);
}
?>