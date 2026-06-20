<!-- membuat koneksi ke data base -->

<?php 

$conn = mysqli_connect('localhost','root','','db_barang');

// query isi tabel agar ditampilkan

$result =mysqli_query($conn, "SELECT * FROM tbl_barang");







?>