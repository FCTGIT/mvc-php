<!DOCTYPE html>
<html>
<head><title>Editar Cliente</title></head>
<body>
<h2>Editar Cliente</h2>
<form method="POST">
Nombre: <input type="text" name="nombre" value="<?= $cliente['nombre'] ?>"><br>
Fecha Primera Compra: <input type="date" name="fecha_primera_compra" value="<?= $cliente['fecha_primera_compra'] ?>"><br>
Dirección: <input type="text" name="direccion" value="<?= $cliente['direccion'] ?>"><br>
Edad: <input type="number" name="edad" value="<?= $cliente['edad'] ?>"><br>
Monto Gastado: <input type="number" step="0.01" name="monto_gastado" value="<?= $cliente['monto_gastado'] ?>"><br>
Número de Compras: <input type="number" name="numero_compras" value="<?= $cliente['numero_compras'] ?>"><br>
Puntos de Socio: <input type="number" name="numero_puntos_socio" value="<?= $cliente['numero_puntos_socio'] ?>"><br>
<button type="submit">Actualizar</button>
</form>
<a href="index.php?resource=clientes">Volver</a>
</body>
</html>