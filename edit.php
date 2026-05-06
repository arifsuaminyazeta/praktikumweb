<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Data</h2>

<form method="POST">
    Nama: <br>
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br>

    Npm: <br>
    <input type="number" name="npm" value="<?php echo $row['npm']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $npm = $_POST['npm'];

    mysqli_query($conn, "UPDATE mahasiswa 
        SET nama='$nama', npm='$npm' 
        WHERE id='$id'");

    header("Location: index.php");
}
?>