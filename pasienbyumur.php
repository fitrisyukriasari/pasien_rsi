<?php


include_once "koneksi.php";

$query = mysqli_query($conn,"SELECT MIN(YEAR(tgl_lahir_pasien)) AS tahun_tertua FROM tbl_pasien");
$data = mysqli_fetch_all($query,MYSQLI_ASSOC);
echo json_encode($data);

?>