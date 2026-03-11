<!DOCTYPE html>
<html>
<head>
<title>Usuarios</title>
</head>
<body>

<h2>Lista de Usuarios</h2>

<a href="index.php?action=create">Crear Usuario</a>

<table border="1">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Email</th>
<th>Acciones</th>
</tr>

<?php foreach($users as $user): ?>

<tr>
<td><?= $user['id'] ?></td>
<td><?= $user['name'] ?></td>
<td><?= $user['email'] ?></td>

<td>
<a href="index.php?action=edit&id=<?= $user['id'] ?>">Editar</a>

<a href="index.php?action=delete&id=<?= $user['id'] ?>">Eliminar</a>
</td>

</tr>

<?php endforeach; ?>

</table>

</body>
</html>


