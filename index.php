<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rockstore</title>
</head>
<body>
    <h1>Aplicación web con electron</h1>
    <h3>Catálogo de álbumes disponibles</h3>
</body>
</html>

<!--importar la conexión a la base de datos-->
<?php
    include 'conn.php';

    //Consulta a SQL
    $sqlConsultarock = $conn->query ("SELECT al.id_album, al.titulo, al.precio, ar.nombre_banda FROM album al INNER JOIN artista ar ON al.id_artista = ar.id_artista");
    

    //Verifiaca errores
    if($sqlConsultarock === false) {
        die("Error de consulta sql: " . $conn->error);
    }
    
    if($sqlConsultarock->num_rows === 0) {
        echo "No se encontraron albumes en el cat;alogo. ";
    }
    else {
            ?>
            <Table border="1">
                <th>
                    <td>Album ID</td>
                    <td>Banda</td>
                    <td>Título</td>
                    <td>Costo</td>
                </th>
                <?php
                while($fila = $sqlConsultarock->fetch_assoc()){
                    ?>
                    <tr>
                        <td></td>
                        <td><?php echo $fila["id_album"]; ?></td>
                        <td><?php echo $fila["nombre_banda"]; ?></td>
                        <td><?php echo $fila["titulo"]; ?></td>
                        <td><?php echo $fila["precio"]; ?></td>
                    </tr>
                    <?php
                }
                ?>
            </Table>
            <?php
        
    }
    //Consulta a SQL
?>