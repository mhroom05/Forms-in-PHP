<!DOCTYPE html>
<html>
<body>
<head>
<style>
/* CSS: ELEMENTOS EN CAJAS + TABLA ---------------------------------------------------------------------------- */
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    text-align: center;
}

fieldset {
    border: 1px solid #000;
    padding: 15px;
    width: 40%;
    display: inline-block;
    vertical-align: top;
    margin: 10px;
}

table {
    border-collapse: collapse;
    margin: 20px auto;
    width: 60%;
}

table, th, td {
    border: 1px solid #000;
}

th, td {
    padding: 8px;
}
</style>
</head>

<?php
// DEFINIR ARRAY ASOCIATIVO (tiradas, caras) OBJETOS ------------------------------------------------------------
$objetos = [
    "Sarten 1d8"   => ["tiradas" => 1, "caras" => 8],
    "Martillo 2d6" => ["tiradas" => 2, "caras" => 6],
    "Dorayaki 2d4" => ["tiradas" => 2, "caras" => 4]
];

// ISSET FORMS HTML A PHP ---------------------------------------------------------------------------------------
if (isset($_GET["luchador1"])) {

    $p1 = $_GET["luchador1"];
    $p2 = $_GET["luchador2"];
    $obj1 = $_GET["objeto1"];
    $obj2 = $_GET["objeto2"];
    $rondas = intval($_GET["rondas"]);

    $victorias1 = 0;
    $victorias2 = 0;
    $empates = 0;

    echo "<h2>Resultados por ronda</h2>";
    echo "<table>
            <tr>
                <th>Ronda</th>
                <th>$p1</th>
                <th>$p2</th>
                <th>Resultado</th>
            </tr>";

    // SIMULACIÓN DE RONDAS -----------------------------------------------------------------------------------
    for ($i=1; $i<=$rondas; $i++) {

        // Tiradas del jugador 1
        $t1 = 0;
        for ($t=0; $t < $objetos[$obj1]["tiradas"]; $t++)
            $t1 += rand(1, $objetos[$obj1]["caras"]);

        // Tiradas del jugador 2
        $t2 = 0;
        for ($t=0; $t < $objetos[$obj2]["tiradas"]; $t++)
            $t2 += rand(1, $objetos[$obj2]["caras"]);

        // Determinar resultado de la ronda
        if ($t1 > $t2) {
            $res = "Gana $p1";
            $victorias1++;
        } elseif ($t2 > $t1) {
            $res = "Gana $p2";
            $victorias2++;
        } else {
            $res = "Empate";
            $empates++;
        }

        echo "<tr>
                <td>$i</td>
                <td>$t1</td>
                <td>$t2</td>
                <td>$res</td>
            </tr>";
    }

    echo "</table>";

    // MENSAJE GANADOR / EMPATE --------------------------------------------------------------------------------
    echo "<div class='resultado-final'>";

    if ($victorias1 > $victorias2)
        echo "<h4>🏆 Ha ganado $p1</h4>";
    elseif ($victorias2 > $victorias1)
        echo "<h4>🏆 Ha ganado $p2</h4>";
    else
        echo "<h4>🤝 La partida ha terminado en EMPATE</h4>";

    echo "</div>";

    echo "<p>Victorias de $p1: <b>$victorias1</b></p>";
    echo "<p>Victorias de $p2: <b>$victorias2</b></p>";
    echo "<p>Rondas empatadas: <b>$empates</b></p>";
}
?>

<!-- FORMULARIO HTML --------------------------------------------------------------------------------------- -->
<h1>Exercise 07</h1>

<form method="get">
    <fieldset>
        <legend><b>Jugador 1</b></legend>

        Luchador:<br>
        <select name="luchador1">
            <option>Doraemon</option>
            <option>Nobita</option>
        </select><br><br>

        Objeto:<br>
        <select name="objeto1">
            <option>Sarten 1d8</option>
            <option>Dorayaki 2d4</option>
            <option>Martillo 2d6</option>
        </select>
    </fieldset>

    <fieldset>
        <legend><b>Jugador 2</b></legend>

        Luchador:<br>
        <select name="luchador2">
            <option>Doraemon</option>
            <option>Nobita</option>
        </select><br><br>

        Objeto:<br>
        <select name="objeto2">
            <option>Sarten 1d8</option>
            <option>Dorayaki 2d4</option>
            <option>Martillo 2d6</option>
        </select>
    </fieldset>

    <br><br>

    Rondas (1–10):<br>
    <input type="number" name="rondas" min="1" max="10" required>

    <br><br>
    <input type="submit" value="¡Luchar!">
</form>

</body>
</html>
