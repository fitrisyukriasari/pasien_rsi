<html>
<head>
	<title>Tambah Pasien</title>
</head>
 
<body>
 
	<form action="tambahpasien.php" method="post" name="form1">
		<table width="25%" border="0">
			<tr> 
				<td>Nama Pasien</td>
				<td><input type="text" name="nama"></td>
			</tr>
			<tr> 
				<td>Jenis Kelamin</td>
				<td><input type="text" name="jenkel"></td>
			</tr>
			<tr> 
				<td>Tanggal Lahir</td>
				<td><input type="date" name="tglahir"></td>
			</tr>
			<tr> 
            <tr> 
				<td>Alamat</td>
				<td><input type="text" name="alamat"></td>
			</tr>
			<tr> 
				<td></td>
				<td><input type="submit" name="Submit" value="Tambah"></td>
			</tr>
		</table>
	</form>
	
	<?php
 
	if(isset($_POST['Submit'])) {
		$nama = $_POST['nama'];
		$jenkel = $_POST['jenkel'];
		$tglahir = $_POST['tglahir'];
		$alamat = $_POST['alamat'];
		
		include_once("koneksi.php");
				
		$result = mysqli_query($mysqli, "INSERT INTO tbl_pasien(nama_pasien,jenis_kelamin_pasien,tgl_lahir_pasien,alamat_pasien) VALUES('$nama','$jenkel','$tglahir','$alamat')");
		
		echo "Tambah berhasil. <a href='index.php'>Lihat Pasien</a>";
	}
	?>
</body>
</html>