
<?php
include "koneksi.php";

$password = password_hash("admin123", PASSWORD_DEFAULT);

$query = mysqli_query($koneksi, "
    UPDATE admin
    SET password='$password'
    WHERE username='admin'
");

if ($query) {
    echo "Password admin berhasil diamankan!";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>
