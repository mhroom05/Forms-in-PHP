<!DOCTYPE html>
<html>
<body>

<?php
if (isset($_GET['n1'])) {//isset: la variable existe; el usuario ha introducido $n1 y le ha dafo al botón enviar
    $n1 = htmlspecialchars($_GET['n1']);
    $n2 = htmlspecialchars($_GET['n2']); 
     // Validar que sean números y estén en el rango
    if ($n1 < 0 || $n2 < 0 || $n1 > 20 || $n2 > 20) {
        echo "<p style='color:red;'>Los números deben ser entre el intervalo de 0 a 20.</p>"; 
        // parrafo con el texto en rojo
    } else {
        echo "<h3>Lista de menor a mayor</h3>";
        echo "<ul style='color:blue;'>";
        // empieza lista con puntitos (u1) en azul
        if ($n1 <= $n2) { //si n1 es MENOR a n2
            for ($i = $n1; $i <= $n2; $i++) {
                echo "<li>$i</li>"; // poner los números del contador en lista
            }
        } else { // si n1 es MAYOR a n2
            for ($i = $n2; $i <= $n1; $i++) {
                echo "<li>$i</li>"; // poner los números del contador en lista
            }
        }
        echo "</ul>"; // empieza lista con puntitos (u1) en azul

        echo "<h3>Lista de mayor a menor</h3>";
        echo "<ul style='color:red;'>";
        // elementos dento de lista con puntitos (u1) en rojo
        if ($n1 >= $n2) { //si n1 es MAYOR al n2
            for ($i = $n1; $i >= $n2; $i--) {
                echo "<li>$i</li>"; // poner los números del contador en lista
            }
        } else { // si n1 es MENOR a n2
            for ($i = $n2; $i >= $n1; $i--) {
                echo "<li>$i</li>"; // poner los números del contador en lista
            }
        }
        echo "</ul>"; // elementos dento de lista con puntitos (u1) en rojo
    }
}
?>

<h2>Introduce Numeros Entre 0 y 20</h2>
<form method="get">
  Numero 1 <input type="text" name="n1"> 
  Numero 2 <input type="text" name="n2"> 
  <input type="submit" value="Enviar">
</form>

</body>
</html>