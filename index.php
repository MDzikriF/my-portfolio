<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e0f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
            text-align: center;
        }
        h1 {
            color: #00796b;
            margin-bottom: 20px;
        }
        .link {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 400px;
            /* max-width: 300px; */
            border: 2px solid #00796b;
            border-radius: 10px;
            padding: 20px;
            background-color: #ffffff;
        }
        .link h2 {
            color: #00796b;
            margin-bottom: 20px;
        }
        .link a {
            display: block;
            width: 350;
            padding: 15px;
            margin: 10px 0;
            background-color: #00796b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: 2px solid #004d40;
            text-align: center;
            transition: background-color 0.3s;
        }
        .link a:hover {
            background-color: #004d40;
        }
        .link form {
            width: 100%;
        }
    </style>
</head>
<body>
    <h1>Selamat Datang Administrator</h1>
    <div class="link">
        <h2 class="h">Menu Aplikasi Sistem Informasi Kampus</h2>
        <form method="POST" action="">
            <a href="jurusan.php">Jurusan</a>
            <a href="mata_kuliah.php">Mata Kuliah</a>
            <a href="dosen.php">Dosen</a>
            <a href="mahasiswa.php">Mahasiswa</a>
            <a href="registrasi.php">Registrasi</a>
            <a href="logout.php">Logout</a>
        </form>
    </div>
</body>
</html>
