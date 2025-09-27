<?php
include 'koneksi.php';

// Ambil data siswa dari database
$sql = "SELECT * FROM students ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Data Siswa</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #ffe6f0; /* pink muda */
    margin: 0; padding: 0;
  }
  header {
    background-color: #ac3060ff; /* pink agak gelap */
    color: white;
    padding: 20px;
    text-align: center;
  }
  main {
    max-width: 900px;
    margin: 30px auto;
    background-color: white;
    padding: 25px 40px;
    border-radius: 8px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
  }
  h1, h2 {
    margin: 0 0 20px 0;
  }
  form label {
    display: block;
    margin-top: 15px;
    font-weight: 600;
  }
  form input[type=text], form input[type=date], form select {
    width: 100%;
    padding: 8px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
  }
  form button {
    margin-top: 20px;
    background-color: #6b6969ff; /* pink */
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 600;
  }
  form button:hover {
    background-color: #b80470ff; /* pink lebih gelap */
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
  }
  th, td {
    border: 1px solid #bb0f65ff; /* pink muda */
    padding: 12px 15px;
    text-align: center;
  }
  th {
    background-color: #72234bff; /* pink */
    color: white;
  }
  tr:nth-child(even) {
    background-color: #fff0f6; /* pink sangat muda */
  }
  .btn-edit, .btn-delete {
    border: none;
    border-radius: 4px;
    padding: 6px 12px;
    color: white;
    cursor: pointer;
    font-weight: 600;
  }
  .btn-edit {
    background-color: #7c1f4dff; /* pink gelap */
    margin-right: 6px;
  }
  .btn-edit:hover {
    background-color: #d1d1d1ff;
  }
  .btn-delete {
    background-color: #862445ff; /* pink agak gelap */
  }
  .btn-delete:hover {
    background-color: #6e233cff;
  }
</style>
</head>
<body>
<header>
  <h1>Data Siswa</h1>
</header>
<main>
  <h2>Form Input Data Siswa</h2>
  <form action="proses.php" method="post" id="formSiswa">
    <input type="hidden" name="action" value="add" id="formAction" />
    <input type="hidden" name="old_id" value="" id="oldId" />
    
    <label for="nama">Nama</label>
    <input type="text" name="nama" id="nama" placeholder="Masukkan Nama" required />
    
    <label for="jekel">Jenis Kelamin</label>
    <select name="jekel" id="jekel" required>
      <option value="" disabled selected>Pilih Jenis Kelamin</option>
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select>
    
    <label for="kelas">kelas</label>
    <input type="date" name="kelas" id="kelas" required />
    
    <button type="submit" id="btnSubmit">Tambah</button>
    <button type="button" onclick="resetForm()" style="margin-left:10px; background-color:#ffb3d9;">Batal</button>
  </form>

  <h2>Daftar Siswa</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nama</th><th>Jenis Kelamin</th><th>Tanggal Lahir</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['jekel']) ?></td>
            <td><?= htmlspecialchars($row['tgl_lahir']) ?></td>
            <td>
              <button class="btn-edit" onclick='editSiswa(<?= json_encode($row) ?>)'>Edit</button>
              <a href="proses.php?action=delete&id=<?= urlencode($row['id']) ?>" onclick="return confirm('Hapus data ini?')" class="btn-delete" style="text-decoration:none; padding:6px 12px; display:inline-block;">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">Tidak ada data</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</main>

<script>
function editSiswa(data) {
  document.getElementById('formAction').value = 'edit';
  document.getElementById('oldId').value = data.id;
  document.getElementById('nama').value = data.nama;
  document.getElementById('jekel').value = data.jekel;
  document.getElementById('tgl_lahir').value = data.tgl_lahir;
  document.getElementById('btnSubmit').textContent = 'Update';
}

function resetForm() {
  document.getElementById('formAction').value = 'add';
  document.getElementById('oldId').value = '';
  document.getElementById('nama').value = '';
  document.getElementById('jekel').value = '';
  document.getElementById('tgl_lahir').value = '';
  document.getElementById('btnSubmit').textContent = 'Tambah';
}
</script>
</body>
</html>