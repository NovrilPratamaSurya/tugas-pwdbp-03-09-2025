<?php
include 'config.php';

// Search
$search = '';
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

$sql = "SELECT * FROM siswa 
        WHERE nama LIKE '%$search%' 
        OR sekolah LIKE '%$search%' 
        OR jurusan LIKE '%$search%'";
$result = $conn->query($sql);

// Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM siswa WHERE id=$id");
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Daftar Siswa</title>
 <style>
 body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin:0; padding:20px; }
 h2 { text-align:center; color:#333; }
 table { width:100%; border-collapse:collapse; margin:20px 0; background:#fff; }
 th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
 th { background:#4CAF50; color:white; }
 tr:hover { background:#f5f5f5; }
 .btn { display:inline-block; padding:6px 12px; border-radius:4px; text-decoration:none; color:white; }
 .btn-edit { background:#4CAF50; }
 .btn-edit:hover { background:#45a049; }
 .btn-del { background:#f44336; }
 .btn-del:hover { background:#e53935; }
 .btn-add { background:#2196F3; margin-top:10px; }
 .btn-add:hover { background:#1976D2; }
 .container { max-width:1000px; margin:0 auto; padding:20px; background:#fff; border-radius:5px; }
 </style>
</head>
<body>
<div class="container">
 <h2>Daftar Siswa</h2>
 <form method="POST" action="">
   <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari siswa...">
   <input type="submit" value="Cari">
 </form>
 <table>
   <tr>
     <th>ID</th>
     <th>Nama</th>
     <th>Sekolah</th>
     <th>Jurusan</th>
     <th>No HP</th>
     <th>Alamat</th>
     <th>Aksi</th>
   </tr>
   <?php
   if ($result->num_rows > 0) {
       while ($row = $result->fetch_assoc()) {
           echo "<tr>";
           echo "<td>" . $row["id"] . "</td>";
           echo "<td>" . $row["nama"] . "</td>";
           echo "<td>" . $row["sekolah"] . "</td>";
           echo "<td>" . $row["jurusan"] . "</td>";
           echo "<td>" . $row["no_hp"] . "</td>";
           echo "<td>" . $row["alamat"] . "</td>";
           echo "<td>
                   <a href='update.php?id=" . $row["id"] . "' class='btn btn-edit'>Edit</a>
                   <a href='index.php?delete=" . $row["id"] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\");' class='btn btn-del'>Hapus</a>
                 </td>";
           echo "</tr>";
       }
   } else {
       echo "<tr><td colspan='7'>Tidak ada data</td></tr>";
   }
   ?>
 </table>
 <a href="create.php" class="btn btn-add">Tambah Data Siswa</a>
</div>
</body>
</html>
<?php
$conn->close();
?>
