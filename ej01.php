<!DOCTYPE html>
<html>
<body>

<?php
if (isset($_GET['name'])) { 
    $name = htmlspecialchars($_GET['name']);
    $surname = htmlspecialchars($_GET['surname']);
    echo"<h3>Nombre: $name</h3>";
    echo"<h4>Apellido: $surname</h4>";
}
?>

<h2>Datos Personales</h2>
<form method="get">
  Nombre: <input type="text" name="name"> 
  Apellido: <input type="text" name="surname"> 
  <input type="submit" value="Enviar">
</form>

</body>
</html>