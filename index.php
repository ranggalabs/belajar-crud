<?php
// Meng-include file koneksi.php agar script ini dapat mengakses database
include 'koneksi.php';

// Deklarasi variabel-variabel awal (kosong) untuk menampung inputan form nanti
$nim        = "";
$nama       = "";
$alamat     = "";
$fakultas   = "";
// Variabel untuk menampung pesan notifikasi sukses atau error
$sukses     = "";
$error      = "";

// Menangkap aksi/operasi dari URL (GET parameter 'op'). 'op' menandakan operasi apa yang berjalan (misal: 'edit' atau 'delete')
if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

// ==========================================
// BLOK KODE UNTUK DELETE DATA (MENGHAPUS)
// ==========================================
if($op == 'delete'){
    // Menangkap 'id' dari URL (Contoh: index.php?op=delete&id=5)
    $id         = $_GET['id'];
    
    // Menuliskan Query SQL untuk menghapus data berdasarkan ID
    $sql1       = "delete from mahasiswa where id = '$id'";
    // Mengeksekusi/menjalankan query SQL ke database
    $q1         = mysqli_query($koneksi, $sql1);
    
    // Mengecek apakah proses hapus tadi berhasil di database
    if($q1){
        $sukses = "Berhasil hapus data"; // Pesan jika berhasil
    }else{
        $error  = "Gagal melakukan delete data"; // Pesan jika gagal
    }
}

// ==========================================
// BLOK KODE UNTUK MENAMPILKAN DATA DI FORM SAAT DIKLIK TOMBOL EDIT
// ==========================================
if ($op == 'edit') {
    // Menangkap 'id' yang akan diedit dari URL
    $id         = $_GET['id'];
    
    // Query SQL untuk mengambil 1 baris data spesifik berdasarkan ID
    $sql1       = "select * from mahasiswa where id = '$id'";
    $q1         = mysqli_query($koneksi, $sql1);
    
    // Mengubah hasil query database menjadi bentuk Array agar datanya bisa diakses di PHP
    $r1         = mysqli_fetch_array($q1);
    
    // Memasukkan data dari Array tersebut ke dalam variabel, 
    // variabel-variabel ini nantinya akan di-echo (ditampilkan) sebagai value (nilai bawaan) ke dalam form HTML di bawah
    $nim        = $r1['nim'];
    $nama       = $r1['nama'];
    $alamat     = $r1['alamat'];
    $fakultas   = $r1['fakultas'];

    // Validasi sederhana, jika variabel $nim tidak ada nilainya berarti data dengan ID tersebut tidak ditemukan
    if ($nim == '') {
        $error = "Data tidak ditemukan";
    }
}

// ==========================================
// BLOK KODE UNTUK CREATE & UPDATE DATA (SAAT TOMBOL SIMPAN DIKLIK)
// ==========================================
// isset($_POST['simpan']) mengecek apakah ada aksi kirim (submit) data dari form HTML dengan method POST
if (isset($_POST['simpan'])) { 
    // Menangkap data-data yang diketikkan user pada form input HTML
    $nim        = $_POST['nim'];
    $nama       = $_POST['nama'];
    $alamat     = $_POST['alamat'];
    $fakultas   = $_POST['fakultas'];

    // Mengecek apakah semua inputan formulir sudah diisi (tidak ada yang kosong)
    if ($nim && $nama && $alamat && $fakultas) {
        
        // Memeriksa apakah ini aksi UPDATE data (kondisi URL op=edit) atau CREATE data baru
        if ($op == 'edit') { // ---> JIKA PROSES UPDATE DATA LAMA
            // Query SQL untuk mengupdate/merubah data berdasarkan ID
            $sql1       = "update mahasiswa set nim = '$nim', nama='$nama', alamat = '$alamat', fakultas='$fakultas' where id = '$id'";
            // Eksekusi query
            $q1         = mysqli_query($koneksi, $sql1);
            
            // Cek sukses tidaknya proses update
            if ($q1) {
                $sukses = "Data berhasil diupdate";
            } else {
                $error  = "Data gagal diupdate";
            }
        } else { // ---> JIKA PROSES CREATE/INSERT DATA BARU
            // Query SQL untuk memasukkan data baru ke dalam tabel 'mahasiswa'
            $sql1   = "insert into mahasiswa(nim, nama, alamat, fakultas) values ('$nim','$nama','$alamat','$fakultas')";
            // Eksekusi query
            $q1     = mysqli_query($koneksi, $sql1);
            
            // Cek sukses tidaknya proses penambahan data
            if ($q1) {
                $sukses     = "Berhasil memasukan data baru";
            } else {
                $error      = "Gagal memasukan data";
            }
        }
    } else {
        // Pesan jika masih ada kolom form yang belum diisi oleh user
        $error = "Silakan masukan semua data";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Belajar Crud</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <style>
    .mx-auto {
      width: 800px
    }
    .card {
      margin-top: 10px
    }
  </style>
</head>

<body>
  <div class="mx-auto">
    <!-- Untuk memasukan data -->
    <div class="card">
      <div class="card-header text-white bg-secondary">
        Create Or Edit Data
      </div>
      <div class="card-body">
        <?php if ($error) { ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error ?>
            </div>
        <?php header("refresh:2;url=index.php"); } ?>
        <?php if ($sukses) { ?>
            <div class="alert alert-success" role="alert">
                <?php echo $sukses ?>
            </div>
        <?php header("refresh:2;url=index.php"); } ?>
        <form action="" method="post">
          <div class="mb-3 row">
            <label for="nim" class="col-sm-2 col-form-label">NIM</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" id="nim" name="nim" value="<?php echo $nim ?>">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="nama" class="col-sm-2 col-form-label">NAMA</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $nama ?>">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="alamat" class="col-sm-2 col-form-label">ALAMAT</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo $alamat ?>">
            </div>
          </div>
          <div class="mb-3 row">
            <label for="fakultas" class="col-sm-2 col-form-label">FAKULTAS</label>
            <div class="col-sm-10">
              <select class="form-control" id="fakultas" name="fakultas">
                <option value="">- Pilih Fakultas -</option>
                <option value="Saintek" <?php if ($fakultas == "Saintek") echo "selected" ?>>Saintek</option>
                <option value="Soshum" <?php if ($fakultas == "Soshum") echo "selected" ?>>Soshum</option>
              </select>
            </div>
          </div>
          <div class="col-12">
            <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary">
          </div>
        </form>
      </div>
    </div>

    <!-- Untuk mengeluarkan data -->
    <div class="card">
      <div class="card-header text-white bg-secondary">
        Data Mahasiswa
      </div>
      <div class="card-body">
        <table class="table table-striped">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">NIM</th>
              <th scope="col">Nama</th>
              <th scope="col">Alamat</th>
              <th scope="col">Fakultas</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql2   = "select * from mahasiswa order by id desc";
            $q2     = mysqli_query($koneksi, $sql2);
            if ($q2) {
                $urut   = 1;
                while ($r2 = mysqli_fetch_array($q2)) {
                    $id         = $r2['id'];
                    $nim        = $r2['nim'];
                    $nama       = $r2['nama'];
                    $alamat     = $r2['alamat'];
                    $fakultas   = $r2['fakultas'];
            ?>
                    <tr>
                      <th scope="row"><?php echo $urut++ ?></th>
                      <td scope="row"><?php echo $nim ?></td>
                      <td scope="row"><?php echo $nama ?></td>
                      <td scope="row"><?php echo $alamat ?></td>
                      <td scope="row"><?php echo $fakultas ?></td>
                      <td scope="row">
                        <a href="index.php?op=edit&id=<?php echo $id ?>"><button type="button" class="btn btn-warning btn-sm">Edit</button></a>
                        <a href="index.php?op=delete&id=<?php echo $id ?>" onclick="return confirm('Yakin mau delete data?')"><button type="button" class="btn btn-danger btn-sm">Delete</button></a>
                      </td>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>Tidak ada data.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>