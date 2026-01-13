<!DOCTYPE html>
<html>
<body>
    
<?php
if (isset($_POST["submit"])) {

    // Definir carpeta destino
    $target_dir = "upload/";

    // Si no existe la carpeta, la crea
     if (!file_exists($target_dir)) {
        mkdir($target_dir);
    }

    // Verificar si se ha subido un archivo correctamente
    if (isset($_FILES["archivo"]) && is_uploaded_file($_FILES["archivo"]["tmp_name"])) {

        // Ruta destino final del archivo
        $target_file = $target_dir . basename($_FILES["archivo"]["name"]);

        // Mover archivo a la carpeta upload/
        if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $target_file)) {
            echo "<h3>Archivo subido correctamente.</h3>";
        }

    } else {
        echo "<h3 style='color:red;'>No se ha seleccionado archivo o hubo un error en la subida.</h3>";
    }
}
?>

<h2>Subir Archivo</h2>

<form method="post" enctype="multipart/form-data">
    Archivo: <input type="file" name="archivo"><br><br>
    <input type="submit" name="submit" value="Enviar">
</form>

</body>
</html>
