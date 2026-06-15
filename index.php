<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Instituto Educativo</title>
    </head>
    <body>
        
        <h1>Bienvenido al Instituto Educativo
        </h1>

        <h2>Navegación</h2>
        <a href="index.php?seccion=Inicio" onclick="alert('Has seleccionado Inicio')">Inicio</a> |
        <a href="index.php?seccion=Unidades" onclick="alert('Has seleccionado Unidades')">Unidades</a> |
        <a href="index.php?seccion=Contacto" onclick="alert('Has seleccionado Contacto')">Contacto</a>

        <hr>
            <?php
                if (isset($_GET['seccion'])) {
                    echo "<h2>Sección seleccionada: " . $_GET['seccion'] . "</h2>";
                }
        ?>
        <hr>

        <h2>Formulario de Contacto</h2>
        <form method="POST">
            <label>Nombre:</label><br>
            <input type="text" name="nombre"><br><br>

            <label>Correo:</label><br>
            <input type="email" name="correo"><br><br>

            <button type="submit">Enviar</button>
        </form>

        <?php
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
            echo "<h2>Datos recibidos:</h2>";
            echo "Nombre: " . $_POST['nombre'] . "<br>";
            echo "Correo: " . $_POST['correo'];
            }
        ?>
    </body>
</html>