<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Examen Coches</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 20px; }
        table { margin: 0 auto; border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #333; color: white; }
    </style>
</head>
<body>
    <h1>Listado de Coches</h1>
    <table>
        <tr>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Precio</th>
        </tr>
        <?php
        // Conexión segura usando variables de entorno (getenv)
        $host = 'db'; 
        $user = getenv('DB_USER');
        $pass = getenv('DB_PASSWORD');
        $db_name = getenv('DB_NAME');

        $conn = new mysqli($host, $user, $pass, $db_name);

        if ($conn->connect_error) {
            die("<tr><td colspan='3'>Error: " . $conn->connect_error . "</td></tr>");
        }

        $sql = "SELECT * FROM coches";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["marca"] . "</td>
                        <td>" . $row["modelo"] . "</td>
                        <td>" . $row["precio"] . " €</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Sin resultados</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>
