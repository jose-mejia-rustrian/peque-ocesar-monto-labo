<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <link rel="stylesheet" href="pequñocesar.css">
    <div class="caja">
        <h2>Registro de Usuario</h2>

        <form action="procesar.php" method="POST">
            <input id="nombre" type="text" name="nombre" placeholder="Nombre" required>
            <input id="correo" type="email" name="correo" placeholder="Correo electrónico" required>
            <input id="contraseña" type="password" name="contraseña" placeholder="Contraseña" required>
            <input id="monto" type="number" name="monto" step="0.01" placeholder="Monto a cobrar" required>
            <input type="submit">
        </form>
    </div>

    <?php

    if (empty($_POST['nombre']) || empty($_POST['correo']) || empty($_POST['contraseña'])) {
        echo "<script>alert('Por favor, complete todos los campos');</script>";
    } else {
        echo "<script>alert('Bienvenido, " . $_POST['nombre'] . "');</script>";
    }
   ?>


 <script src="pequeñocesar.js"></script>
</body>

</html>