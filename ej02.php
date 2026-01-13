<!DOCTYPE html>
<html>
<body>

<?php
if (isset($_GET['n1'])) {
    $n1 = htmlspecialchars($_GET['n1']);
    $n2 = htmlspecialchars($_GET['n2']);
    if ($n1 > $n2) {
        echo "<h3>$n1 es el valor superior<h3>"; 
    } else if ($n1 < $n2) {
        echo "<h3>$n2 es el valor superior<h3>";
    } else {
        echo "<h3>El numero $n1 es igual que el numero $n2<h3>";
    }
}
?>

<h2>Introduce Numeros</h2>
<form method="get">
  Numero 1 <input type="text" name="n1"> 
  Numero 2 <input type="text" name="n2"> 
  <input type="submit" value="Enviar">
</form>

</body>
</html>