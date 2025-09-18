<?php
include 'koneksi.php';

// Handle Create, Update, and Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_dosen = $_POST['kode_dosen'];
    $dosen = $_POST['dosen'];

    if (isset($_POST['add'])) {
        $sql = "INSERT INTO dosen (kode_dosen, dosen) VALUES ('$kode_dosen', '$dosen')";
    } elseif (isset($_POST['update'])) {
        $sql = "UPDATE dosen SET dosen='$dosen' WHERE kode_dosen='$kode_dosen'";
    } elseif (isset($_POST['delete'])) {
        $sql = "DELETE FROM dosen WHERE kode_dosen='$kode_dosen'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Operation successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle Read
$result = $conn->query("SELECT * FROM dosen");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dosen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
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
            width: 50%;
            max-width: 600px;
        }
        h2, h1 {
            color: #00796b;
            text-align: center;
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
        form label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }
        form input[type=text] {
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
            margin-left: 250px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah/Edit Dosen</h2>
        <form method="POST" action="" class="dosen">
            <label for="kode_dosen">Kode Dosen:</label>
            <input type="text" name="kode_dosen" id="kode_dosen" required>
            <label for="dosen">Dosen:</label>
            <input type="text" name="dosen" id="dosen" required>
            <button type="submit" name="add">Tambah Data</button>
            <button type="submit" name="update">Simpan</button>
            <button type="submit" name="delete">Hapus</button>
        </form>

        <h1>Dosen</h1>
        <table>
            <tr>
                <th>Kode Dosen</th>
                <th>Dosen</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['kode_dosen']; ?></td>
                <td><?php echo $row['dosen']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="index.php">Kembali</a>
    </div>
</body>
</html>
