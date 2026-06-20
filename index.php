<?php


$conn = mysqli_connect('localhost', 'root', '', 'db_barang');

// query isi tabel agar ditampilkan

$result = mysqli_query($conn, "SELECT * FROM tbl_barang");

// ubah data menjadi array asssoc
// kita tampung dulu kedalam array kosong
$rows = [];
while ($hasil = mysqli_fetch_assoc($result)) {
  $rows[] = $hasil;
}
// tampung ke dalam tabel
$barang = $rows;


?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Utama</title>
  <!-- css -->
  <link rel="stylesheet" href="style.css" />
  <!-- Basic Icons -->
  <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css"
    rel="stylesheet" />
</head>

<body>
  <div class="container">
    <!-- side bar left -->
    <div class="sidebar-left">
      <div class="logo">
        <i class="ri-home-office-fill"></i>
        <h3>Inventory GA</h3>
      </div>
      <!-- menu -->
      <div class="menus">
        <div class="menu">
          <i class="ri-folder-user-line"></i>
          <a href="#">Form User</a>
        </div>
        <div class="menu">
          <i class="ri-archive-drawer-line"></i>
          <a href="#">form Barang</a>
        </div>
        <div class="menu">
          <i class="ri-shopping-basket-fill"></i>
          <a href="#">Request</a>
        </div>
        <div class="menu">
          <i class="ri-shopping-cart-2-fill"></i>
          <a href="#">Datang Barang</a>
        </div>
        <div class="menu">
          <i class="ri-logout-box-r-fill"></i>
          <a href="#">Pengeluaran Barang</a>
        </div>
        <div class="menu">
          <i class="ri-folder-chart-fill"></i>
          <a href="#">Report</a>
        </div>
      </div>
      <!-- out settings -->
      <div class="utility">
        <div class="menu">
          <i class="ri-settings-2-fill"></i>
          <a href="#">Settings</a>
        </div>
        <div class="menu">
          <i class="ri-shut-down-line"></i>
          <a href="#">Log Out</a>
        </div>
      </div>
    </div>
    <!-- akhir sidebara kiri -->

    <!-- konten -->
    <div class="konten-nav">
      <!-- Nav Atas dan konten-->
      <div class="nav">
        <div class="tombol">
          <i class="ri-arrow-left-box-fill"></i>
        </div>
        <!-- icons -->
        <div class="icons">
          <i class="ri-calendar-2-line"></i>
          <i class="ri-notification-3-fill"></i>
          <div class="login">
            <i class="ri-user-2-fill"></i>
            <label for="">Denden Asari</label>
          </div>
        </div>
      </div>
      <!-- akhir Nav Atas -->

      <!-- konten isi unutk database -->
      <div class="konten">
        <!-- judul konten -->
        <div class="jdl">
          <!-- 1.judul -->
          <div class="jdl-icon">
            <i class="ri-bar-chart-2-fill"></i>
            <label for="">Stok Data barang</label>
          </div>
          <!-- 2.cari data barang -->
          <div class="cari">
            <i class="ri-search-line"></i>
            <input
              type="search"
              name="cari"
              id="cari"
              placeholder="cari data barang..." />
          </div>
        </div>
        <!-- diisi dengan database, ini yang dirubah dengan php -->
        <div class="tabel">
          <table>
            <!-- filed data base -->
            <thead>
              <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jenis Barang</th>
                <th>Stok Akhir</th>
                <th>Satuan</th>
              </tr>
            </thead>
            <!-- lakukan php disini -->
            <tbody>
              <!-- masukan php dengan perulangan -->
              <?php foreach ($barang as $brg) : ?>
                <tr>
                  <td><?php echo $brg["Kode_Barang"]; ?></td>
                  <td><?php echo $brg["Nama_Barang"]; ?></td>
                  <td><?php echo $brg["Jenis"]; ?></td>
                  <td><?php echo $brg["Stok"]; ?></td>
                  <td><?php echo $brg["Satuan"]; ?></td>
                </tr>
              <?php endforeach; ?>

            </tbody>
          </table>
        </div>
        <!-- div akhir konten -->
      </div>
      <!-- div konten-nav akhir -->
    </div>
    <!-- div container akhir -->
  </div>
</body>

</html>