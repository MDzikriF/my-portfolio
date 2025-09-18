<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "kampus_try";

// Create connection
$conn = new mysqli($server, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

function registrasi($data) {
    global $conn;
    // stripslashes berfungsi untuk menghilangkan karakter tertentu dalam database
    // strtolower berfungsi untuk memaksa user mengetik huruf kecil
    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $password2 = mysqli_real_escape_string($conn, $data["password2"]);

    // cek username sudah ada atau belum
    $result= mysqli_query($conn, "SELECT username FROM users WHERE username= '$username'");
    if(mysqli_fetch_assoc($result)) {
        echo "<script>
            alert('username sudah ada!')
        </script>";
        return false;
    }

    // konfirmasi password
    if( $password !== $password2) {
        echo "<script>
            alert('konfirmasi password tidak sesuai!');
        </script>";
        return false;
    }

    // enkripsi password
    // password_hash berfungsi untuk mengacak string menggunkana algoritma enkripsi tertentu
    $password = password_hash($password, PASSWORD_DEFAULT);

    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO users VALUES('', '$username', '$password')");

    return mysqli_affected_rows($conn);


}

?>
