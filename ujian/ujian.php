
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian</title>
    <style>
        body
        {
            background-color: white;
        }
        .container
        {
            background-color: gray;
            width: 425px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 10px;
            height: auto;
            color: white;
            box-shadow:0 1px 4px rgba(10,10,10,0.04);
        }
    </style>
</head>
<body>
    <form action="tambah.php" method="post">
        Nama Lengkap: <input type="text" name="nama_lengkap"><br><br>
        NIS: <input type="text" name="nis"><br><br>
        Kelas: <input type="text" name="kelas"><br><br>
        Jurusan: <input type="text" name="jurusan"><br><br>
        <button type="submit" name="submit" value="submit">Submit</button>
    </form>
    
    <?php
        $conn = new mysqli("localhost", "root", "", "ujian_khalil");
        $result = $conn->query("SELECT * FROM siswa");
        while ($row = $result->fetch_assoc()) {
            ?>
            <div class="container">
                <h2>Nama:<?php echo $row['nama_lengkap']; ?></h2>
                <p>NIS:<?php echo $row['nis']; ?></p>
                <p>Kelas:<?php echo $row['kelas']; ?></p>
                <p>Jurusan:<?php echo $row['jurusan']; ?></p>

                <form method="post" action="hapus.php">
                    <input type="hidden" name="action" value="hapus">
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                    <button type="submit">Hapus</button>
                </form>

                <form method="post" action="ujian.php">
                    <input type="hidden" name="action" value="Edit">
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                    <button type="submit">Edit</button>
                </form>

                <?php
                    if (isset($_POST['action']) && $_POST['action'] === 'Edit' && (int)$_POST['id'] === (int)$row['id']) {
                        ?>
                        <form method="POST" action="edit.php">
                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                            Nama: <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($row['nama_lengkap']); ?>"><br>
                            NIS: <input type="text" name="nis" value="<?php echo htmlspecialchars($row['nis']); ?>"><br>
                            Kelas: <input type="text" name="kelas" value="<?php echo htmlspecialchars($row['kelas']); ?>"><br>
                            Jurusan: <input type="text" name="jurusan" value="<?php echo htmlspecialchars($row['jurusan']); ?>"><br>
                            <button type="submit">Simpan</button>
                        </form>
                        <?php
                    }
               ?>
            </div>
            <?php
        }
        ?>
</body>
</html>