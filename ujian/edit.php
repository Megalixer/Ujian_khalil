<?php
$host="localhost";
$db="ujian_khalil";
$user="root";
$pass="";

$conn=mysqli_connect($host,$user,$pass,$db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['id'])) {
        $id = (int)$_POST['id'];

        $nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
        $nis = isset($_POST['nis']) ? trim($_POST['nis']) : '';
        $kelas = isset($_POST['kelas']) ? trim($_POST['kelas']) : '';
        $jurusan = isset($_POST['jurusan']) ? trim($_POST['jurusan']) : '';


        $stmt = mysqli_prepare($conn, "UPDATE siswa SET nama_lengkap = ?, nis = ?, kelas = ?, jurusan = ? WHERE id = ?");
        if ($stmt === false) {
            echo "Error " . mysqli_error($conn);
            exit;
        }

        mysqli_stmt_bind_param($stmt, "ssssi", $nama_lengkap, $nis, $kelas, $jurusan, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header('Location: ujian.php');
            exit;
        } else {
            echo "Error updating record: " . mysqli_error($conn);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            exit;
        }
    } else {
        echo "Error";
    }
} else {
    echo "Error";
}

?>