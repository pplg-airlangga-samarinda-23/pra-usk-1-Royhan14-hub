<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
</head>
<body>

<h2>Form Registrasi</h2>

<table border="1" cellpadding="10">
    <form action="registrasi.php" method="POST">
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <button type="submit">Daftar</button>
            </td>
        </tr>
    </form>
</table>

</body>
</html>