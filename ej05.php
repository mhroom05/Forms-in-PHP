<!DOCTYPE html>
<html>
<body>

<?php
if (isset($_GET['nombre'])) {
    $nombre = htmlspecialchars($_GET['nombre']);
    $n1 = htmlspecialchars($_GET['n1']);
    $n2 = htmlspecialchars($_GET['n2']);

    // Validación del intervalo
    if ($n1 < 0 || $n2 < 0 || $n1 > 15 || $n2 > 15) {
        echo "<p style='color:red;'>Los números deben ser entre el intervalo de 0 a 15.</p>"; 
     } else {

        // Mensaje de bienvenida
        echo "<h3>Welcome $nombre!</h3>";

        // Determinar par/impar
        $estado1 = ($n1 % 2 == 0) ? "even" : "odd";
        $estado2 = ($n2 % 2 == 0) ? "even" : "odd";

        echo "<h3>$n1 is $estado1 and $n2 is $estado2.</h3>";

        // Mostrar progresión con los colores
        if ($n1 < $n2) {

            for ($i = $n1; $i <= $n2; $i++) {

                // Color según par/impar
                if ($i % 2 == 0) {
                    $color = "green";
                } else {
                    $color = "orange";
                }

                echo "<div style='color:$color; font-size:20px;'>$i</div>";
            }

        } else {

            for ($i = $n2; $i <= $n1; $i++) {

                if ($i % 2 == 0) {
                    $color = "green";
                } else {
                    $color = "orange";
                }

                echo "<div style='color:$color; font-size:20px;'>$i</div>";
            }
        }
     }
}
?>

<h2>Introduce Numeros (0-15)</h2>
<form method="get">
  Nombre <input type="text" name="nombre"> 
  Numero 1 <input type="text" name="n1"> 
  Numero 2 <input type="text" name="n2"> 
  <input type="submit" value="Enviar">
</form>

</body>
</html>
