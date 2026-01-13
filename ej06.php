<!DOCTYPE html>
<html>
<body>

<?php
if (isset($_POST["submit"])) {

    // Recoger extensión seleccionada
    $extension = strtolower($_POST["extension"]);
    $maxsize = intval($_POST["maxsize"]) * 1024; 

    // Revisar si se seleccionó archivo
    if (isset($_FILES["archivo"]) && is_uploaded_file($_FILES["archivo"]["tmp_name"])) {

        $filename = $_FILES["archivo"]["name"];
        $filesize = $_FILES["archivo"]["size"];
        $file_tmp = $_FILES["archivo"]["tmp_name"];

        // Validación tamaño
        if ($filesize > $maxsize) {
            echo "<p style='color:red;'>No se ha seleccionado archivo o hubo un error en la subida.</p>";
        }
        else {

            // Crear carpeta si no existe
            $target_dir = "upload/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir);
            }

            $target_file = $target_dir . basename($filename);

            // Guardar archivo
            if (move_uploaded_file($file_tmp, $target_file)) {
                echo "<h3>Archivo subido correctamente.</h3>";
            }
        }

    } else {
        echo "<p style='color:red;'>No se ha seleccionado archivo o hubo un error en la subida.</p>";
    }
}
?>

<h2>Subir archivo validado</h2>
<form method="post" enctype="multipart/form-data">

  Archivo: 
  <input type="file" name="archivo"><br><br>

  Extensión:
  <select name="extension">
      <option value="jpg">jpg</option>
      <option value="png">png</option>
      <option value="pdf">pdf</option>
  </select><br><br>

  Tamaño MAX (KB):
  <input type="number" name="maxsize"><br><br>

  <input type="submit" name="submit" value="UPLOAD">

</form>

</body>
</html>
