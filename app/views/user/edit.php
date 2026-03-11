<!DOCTYPE html>
<html>
<head>
<title>Editar Usuario</title>
</head>
<body>

<h2>Editar Usuario</h2>

<form method="POST">

Nombre
<input type="text" name="name" value="<?= $user['name'] ?>">

Email
<input type="email" name="email" value="<?= $user['email'] ?>">

<button type="submit">Actualizar</button>

</form>

<a href="index.php">Volver</a>

</body>
</html>