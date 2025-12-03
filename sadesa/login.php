<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<title>Login Sadesa - Sistem Administrasi Desa</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	
	<div class="container">
		<div class="login-box">

			<h2 class="judul"> Sadesa</h2>
			<p class="subjudul">Sistem Administrasi Desa</p>

			<?php 
			if(isset($_GET['pesan'])){
				if($_GET['pesan']=="gagal"){
					echo "<div class='alert'>❗ Username atau password salah</div>";
				}
			}
			?>

			<form action="cek_login.php" method="post">
				
				<label>Username</label>
				<input type="text" name="username" class="form_login" placeholder="Masukkan username..." required>

				<label>Password</label>
				<input type="password" name="password" class="form_login" placeholder="Masukkan password..." required>

				<button type="submit" class="tombol_login">Login</button>
			</form>

		</div>
	</div>

</body>
</html>
