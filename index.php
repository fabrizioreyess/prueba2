<?php
$conn = new mysqli("localhost", "root", "fabrizio", "crud_simple");
if ($conn->connect_error){
    die("Error de conexion: ". $conn->connect_error);

}

//INSERT 

if (isset($_POST['agregar'])){
$nombre =$_POST['nombre'];
$correo = $_POST['correo'];

$conn->query("INSERT INTO usuarios  (nombre,correo) VALUES ('$nombre', '$correo')");


}

//ACTUALIZAR 
if (isset($_POST["actualizar"])){

     $id =$_POST["id"];
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $conn->query("UPDATE usuarios SET nombre='$nombre', correo='$correo' WHERE id=$id");

}

//ELIMINAR 

if (isset($_GET["eliminar"])){

  
    $id= $_GET["eliminar"];
    $conn->query( "DELETE FROM usuarios WHERE id=$id");
}



$resultado = $conn->query("SELECT * FROM usuarios"); 
?>

<!DOCTYPE html>
<html lang = "es"> 
<head>
<meta charset="UTF 8">
<title>REGISTRO</title>
</head>
<body>
<h2>REGISTRO</h2>

<form method="POST">
<input type = "text" name = "nombre" placeholder="Nombre" required>
<input type = "email" name = "correo" placeholder="Corre" required>
<button type="submit" name="agregar">agregar</button>

</form>

<table borde="1" cellpadding ="5" cellspacing ="5">

<tr>
   <th>ID</th>
   <th>NOMBRE</th>
   <th>CORREO</th>
   <th>ACCIONES</th>

</tr>

<?php while ($fila = $resultado->fetch_assoc()) { ?>

    <tr>
        <td><?php echo $fila['id']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['correo']; ?></td>
          <td>
            <form method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
            <input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>" required>
            <input type="email" name="correo" value="<?php echo $fila['correo']; ?>" required>
            <button type="submit" name="actualizar">Actualizar</button>
         </form>
          <a href="?eliminar=<?php echo $fila['id']; ?>" onclick="return confirm('¿Eliminar este registro?');">Eliminar</a>
          
        </td>

    </tr>

<?php } ?>



</table>

</body>
</html>
