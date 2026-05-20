<?php
$conn = new mysqli("localhost", "root", "", "osn_db");

$nama = $_POST['nama'];
$email = $_POST['email'];

$sql = "INSERT INTO peserta (nama, email) VALUES ('$nama', '$email')";

if ($conn->query($sql) === TRUE) {
  echo "Pendaftaran berhasil!";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>