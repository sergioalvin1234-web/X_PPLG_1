n <?php
include 'koneksi.php';

// Tambah barang baru
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_barang'];
    $stok = $_POST['stok_sekarang'];

    mysqli_query($conn, "INSERT INTO barang (nama_barang, stok_barang) VALUES ('$nama', '$stok')");
    header("Location: index.php");
}

// Tambah stok +1
if (isset($_GET['tambah'])) {
    $id = $_GET['tambah'];
    mysqli_query($conn, "UPDATE barang SET stok = stok + 1 WHERE id = $id");
    header("Location: index.php");
}

// Kurangi stok -1 (tidak boleh minus)
if (isset($_GET['kurang'])) {
    $id = $_GET['kurang'];

    mysqli_query($conn, "UPDATE barang SET stok = IF(stok > 0, stok - 1, 0) WHERE id = $id");
    header("Location: index.php");
}
?>