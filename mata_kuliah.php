<?php
include 'koneksi.php';

// Handle Create, Update, and Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_mata_kuliah = $_POST['kode_mata_kuliah'];
    $mata_kuliah = $_POST['mata_kuliah'];
    $semester = $_POST['semester'];
    $kode_jurusan = $_POST['kode_jurusan'];

    if (isset($_POST['add'])) {
        $sql = "INSERT INTO mata_kuliah (kode_mata_kuliah, mata_kuliah, semester, kode_jurusan) VALUES ('$kode_mata_kuliah', '$mata_kuliah', '$semester', '$kode_jurusan')";
    } elseif (isset($_POST['update'])) {
        $sql = "UPDATE mata_kuliah SET mata_kuliah='$mata_kuliah', semester='$semester', kode_jurusan='$kode_jurusan' WHERE kode_mata_kuliah='$kode_mata_kuliah'";
    } elseif (isset($_POST['delete'])) {
        $sql = "DELETE FROM mata_kuliah WHERE kode_mata_kuliah='$kode_mata_kuliah'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Operation successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle Read
$result = $conn->query("SELECT * FROM mata_kuliah");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah</title>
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
        form.matkul {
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
        form.matkul label, form.matkul input, form.matkul button {
            width: 100%;
            margin: 10px 0;
        }
        form.matkul input {
            padding: 10px;
            border: 1px solid #00796b;
            border-radius: 5px;
        }
        form.matkul button {
            background-color: #00796b;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        form.matkul button:hover {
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
        th, td {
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
<h2>Tambah/Edit Mata Kuliah</h2>
    <form method="POST" action="" class="matkul">
        <label for="kode_mata_kuliah">Kode Mata Kuliah:</label>
        <input type="text" name="kode_mata_kuliah" id="kode_mata_kuliah" required>
        <label for="mata_kuliah">Mata Kuliah:</label>
        <input type="text" name="mata_kuliah" id="mata_kuliah" required>
        <label for="semester">Semester:</label>
        <input type="number" name="semester" id="semester" required>
        <label for="kode_jurusan">Kode Jurusan:</label>
        <input type="text" name="kode_jurusan" id="kode_jurusan" required>
        <button type="submit" name="add">Tambah Data</button>
        <button type="submit" name="update">Simpan</button>
        <button type="submit" name="delete">Hapus</button>
    </form>

    <h1>Mata Kuliah</h1>
    <table>
        <tr>
            <th>Kode Mata Kuliah</th>
            <th>Mata Kuliah</th>
            <th>Semester</th>
            <th>Kode Jurusan</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['kode_mata_kuliah']; ?></td>
            <td><?php echo $row['mata_kuliah']; ?></td>
            <td><?php echo $row['semester']; ?></td>
            <td><?php echo $row['kode_jurusan']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php">Kembali</a>
</body>
</html>
