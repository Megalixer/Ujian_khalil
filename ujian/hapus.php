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
    if (isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $deleteSql = "DELETE FROM siswa WHERE id = $id";

        if (mysqli_query($conn, $deleteSql)) {
            echo "berhasil hapus";
        } else {
            echo "Gagal" . mysqli_error($conn);
        }
    } else {
        echo "Gagal";
    }
}
?>