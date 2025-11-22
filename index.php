<?php
session_start();

// 1. CONEXIÓN A LA BASE DE DATOS
$conn_string = "host=db dbname=misvisitas user=admin password=password123";
$dbconn = pg_connect($conn_string);

if (!$dbconn) {
    die("<h3>Error: No se pudo conectar al contenedor de Base de Datos.</h3>");
}

// 2. CREAR TABLA SI NO EXISTE (Modificada: Solo ID y Fecha)
$query_create = "CREATE TABLE IF NOT EXISTS historial_visitas (
    id SERIAL PRIMARY KEY,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
pg_query($dbconn, $query_create);

// 3. REGISTRAR LA VISITA (Modificado: Ya no guardamos IP, solo forzamos la fecha actual)
pg_query($dbconn, "INSERT INTO historial_visitas (fecha) VALUES (NOW())");

// 4. LÓGICA DE LOGIN
$mensaje = "";

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];
    
    if ($user == "admin" && $pass == "1234") {
        $_SESSION['loggedin'] = true;
    } else {
        $mensaje = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Visitas Docker</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; text-align: center; padding: 20px; }
        .container { background: white; max-width: 500px; margin: 0 auto; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { color: #336791; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #336791; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        input { padding: 10px; margin: 5px; width: 80%; }
        button { padding: 10px 20px; background-color: #336791; color: white; border: none; cursor: pointer; }
        .logout { background-color: #d9534f; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Registro de Visitas</h1>

    <?php if (!isset($_SESSION['loggedin'])): ?>
        <h3>Acceso Privado</h3>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario (admin)" required><br>
            <input type="password" name="password" placeholder="Contraseña (1234)" required><br>
            <button type="submit">Entrar</button>
        </form>
        <?php if ($mensaje): ?>
            <p style="color: red;"><?php echo $mensaje; ?></p>
        <?php endif; ?>

    <?php else: ?>
        <h3>Historial de Accesos</h3>
        <table>
            <tr>
                <th>ID Visita</th>
                <th>Fecha y Hora</th>
            </tr>
            <?php
            $result = pg_query($dbconn, "SELECT * FROM historial_visitas ORDER BY id DESC LIMIT 10");
            while ($row = pg_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['fecha'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
        <a href="index.php?logout=true"><button class="logout">Cerrar Sesión</button></a>
    <?php endif; ?>
</div>

</body>
</html>