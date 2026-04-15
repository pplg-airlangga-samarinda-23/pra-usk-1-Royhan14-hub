<?php include 'koneksi.php'; ?>

<h2>LOGIN</h2>

<form method="POST">
<table border="1">
    <tr><td>Username</td><td><input name="username"></td></tr>
    <tr><td>Password</td><td><input type="password" name="password"></td></tr>
    <tr><td colspan="2"><button name="login">Login</button></td></tr>
</table>
</form>

<?php
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");

    if ($q->num_rows > 0) {
        $_SESSION['user'] = $q->fetch_assoc();
        header("Location: dashboard.php");
    } else {
        echo "Login gagal";
    }
}

?>
<p>Belum punya akun?
    <a href="registrasi.php">Daftar di sini</a> 
</p>