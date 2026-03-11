<!DOCTYPE html>
<html>
<head><title>Clientes</title></head>
<body>
<h2>Lista de Clientes</h2>
<a href="index.php?resource=clientes&action=create">Crear Cliente</a>
<table border="1">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Fecha Primera Compra</th>
<th>Dirección</th>
<th>Edad</th>
<th>Monto Gastado</th>
<th>Num Compras</th>
<th>Puntos Socio</th>
<th>Acciones</th>
</tr>
<?php foreach($clientes as $c): ?>
<tr>
<td><?= $c['id'] ?></td>
<td><?= $c['nombre'] ?></td>
<td><?= $c['fecha_primera_compra'] ?></td>
<td><?= $c['direccion'] ?></td>
<td><?= $c['edad'] ?></td>
<td><?= $c['monto_gastado'] ?></td>
<td><?= $c['numero_compras'] ?></td>
<td><?= $c['numero_puntos_socio'] ?></td>
<td>
<a href="index.php?resource=clientes&action=edit&id=<?= $c['id'] ?>">Editar</a>
<a href="index.php?resource=clientes&action=delete&id=<?= $c['id'] ?>">Eliminar</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<a href="index.php">Volver al inicio</a>
</body>
</html>