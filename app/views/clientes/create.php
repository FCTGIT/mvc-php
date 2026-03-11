<!DOCTYPE html>
<html>
<head><title>Crear Cliente</title></head>
<body>
<h2>Crear Cliente</h2>
<form method="POST">
Nombre: <input type="text" name="nombre"><br>
Fecha Primera Compra: <input type="date" name="fecha_primera_compra"><br>
Dirección: <input type="text" name="direccion"><br>
Edad: <input type="number" name="edad"><br>
Monto Gastado: <input type="number" step="0.01" name="monto_gastado"><br>
Número de Compras: <input type="number" name="numero_compras"><br>
Puntos de Socio: <input type="number" name="numero_puntos_socio"><br>
<button type="submit">Guardar</button>
</form>
<a href="index.php?resource=clientes">Volver</a>
</body>
</html>