<?php
include 'koneksi.php';

// Handle Create, Update, and Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nirm = $_POST['nirm'];
    $nama_mahasiswa = $_POST['nama_mahasiswa'];
    $alamat = $_POST['alamat'];
    $kota = $_POST['kota'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $kode_jurusan = $_POST['kode_jurusan'];
    $ipk_akhir = $_POST['ipk_akhir'];

    if (isset($_POST['add'])) {
        $sql = "INSERT INTO mahasiswa (nirm, nama_mahasiswa, alamat, kota, jenis_kelamin, tempat_lahir, tanggal_lahir, kode_jurusan, ipk_akhir) VALUES ('$nirm', '$nama_mahasiswa', '$alamat', '$kota', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$kode_jurusan', '$ipk_akhir')";
    } elseif (isset($_POST['update'])) {
        $sql = "UPDATE mahasiswa SET nama_mahasiswa='$nama_mahasiswa', alamat='$alamat', kota='$kota', jenis_kelamin='$jenis_kelamin', tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', kode_jurusan='$kode_jurusan', ipk_akhir='$ipk_akhir' WHERE nirm='$nirm'";
    } elseif (isset($_POST['delete'])) {
        $sql = "DELETE FROM mahasiswa WHERE nirm='$nirm'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Operation successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle Read
$result = $conn->query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mahasiswa</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 20px;
            width: 80%;
            max-width: 800px;
        }
        h2, h1 {
            color: #00796b;
            text-align: center;
        }
        form {
            margin-bottom: 20px;
        }
        form label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }
        form input[type=text], form input[type=date] {
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form button {
            background-color: #00796b;
            color: white;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin-top: 10px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        form button:hover {
            background-color: #004d40;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
        }
        table th, table td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #00796b;
            color: white;
        }
        table td {
            background-color: #e0f2f1;
        }
        a:link {
            text-decoration: none;
        }
        a {
            background-color: #00796b;
            color: white;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin-top: 10px;
            margin-left: 350px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah/Edit Mahasiswa</h2>
        <form method="POST" action="" class="mhs">
            <label for="nirm">NIRM:</label>
            <input type="text" name="nirm" id="nirm" required>
            <label for="nama_mahasiswa">Nama Mahasiswa:</label>
            <input type="text" name="nama_mahasiswa" id="nama_mahasiswa" required>
            <label for="alamat">Alamat:</label>
            <input type="text" name="alamat" id="alamat" required>
            <label for="kota">Kota:</label>
            <input type="text" name="kota" id="kota" required>
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <input type="text" name="jenis_kelamin" id="jenis_kelamin" required>
            <label for="tempat_lahir">Tempat Lahir:</label>
            <input type="text" name="tempat_lahir" id="tempat_lahir" required>
            <label for="tanggal_lahir">Tanggal Lahir:</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" required>
            <label for="kode_jurusan">Kode Jurusan:</label>
            <input type="text" name="kode_jurusan" id="kode_jurusan" required>
            <label for="ipk_akhir">IPK Akhir:</label>
            <input type="text" name="ipk_akhir" id="ipk_akhir" required>
            <button type="submit" name="add">Tambah Data</button>
            <button type="submit" name="update">Simpan</button>
            <button type="submit" name="delete">Hapus</button>
        </form>

        <h1>Mahasiswa</h1>
        <table>
            <tr>
                <th>NIRM</th>
                <th>Nama Mahasiswa</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Jenis Kelamin</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Kode Jurusan</th>
                <th>IPK Akhir</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['nirm']; ?></td>
                <td><?php echo $row['nama_mahasiswa']; ?></td>
                <td><?php echo $row['alamat']; ?></td>
                <td><?php echo $row['kota']; ?></td>
                <td><?php echo $row['jenis_kelamin']; ?></td>
                <td><?php echo $row['tempat_lahir']; ?></td>
                <td><?php echo $row['tanggal_lahir']; ?></td>
                <td><?php echo $row['kode_jurusan']; ?></td>
                <td><?php echo $row['ipk_akhir']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="index.php">Kembali</a>
    </div>

</body>
</html>
