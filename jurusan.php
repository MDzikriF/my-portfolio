<?php
include 'koneksi.php';

// Handle Create, Update, and Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_jurusan = $_POST['kode_jurusan'];
    $jurusan = $_POST['jurusan'];

    if (isset($_POST['add'])) {
        $sql = "INSERT INTO jurusan (kode_jurusan, jurusan) VALUES ('$kode_jurusan', '$jurusan')";
    } elseif (isset($_POST['update'])) {
        $sql = "UPDATE jurusan SET jurusan='$jurusan' WHERE kode_jurusan='$kode_jurusan'";
    } elseif (isset($_POST['delete'])) {
        $sql = "DELETE FROM jurusan WHERE kode_jurusan='$kode_jurusan'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Operation successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle Read
$result = $conn->query("SELECT * FROM jurusan");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurusan</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e0f7fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            margin: 0;
        }
        h1, h2 {
            color: #00796b;
            margin-bottom: 20px;
        }
        form.jurusan {
            background-color: #ffffff;
            border: 2px solid #00796b;
            border-radius: 10px;
            padding: 20px;
            width: 100%;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }
        form.jurusan label, form.jurusan input, form.jurusan button {
            width: 100%;
            margin: 10px 0;
        }
        form.jurusan input {
            padding: 10px;
            border: 1px solid #00796b;
            border-radius: 5px;
        }
        form.jurusan button {
            background-color: #00796b;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        form.jurusan button:hover {
            background-color: #004d40;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 600px;
        }
        table, th, td {
            border: 1px solid #00796b;
        }
        th, td  {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #00796b;
            color: white;
        }
        td {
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
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
    </style>
</head>
<body>
<h1>Tambah/Edit Jurusan</h1>
    <form method="POST" action="" class="jurusan">
        <label for="kode_jurusan">Kode Jurusan:</label>
        <input type="text" name="kode_jurusan" id="kode_jurusan" required>
        <label for="jurusan">Jurusan:</label>
        <input type="text" name="jurusan" id="jurusan" required>
        <button type="submit" name="add">Tambah Data</button>
        <button type="submit" name="update">Simpan</button>
        <button type="submit" name="delete">Hapus</button>
    </form>

    <h2>Jurusan</h2>
    <table>
        <tr>
            <th>Kode Jurusan</th>
            <th>Jurusan</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['kode_jurusan']; ?></td>
            <td><?php echo $row['jurusan']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php">Kembali</a>
</body>
</html>
