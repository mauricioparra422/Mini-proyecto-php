<?php
declare(strict_types=1); // Activa modo estricto: exige tipos correctos para mayor seguridad

// Título descriptivo del ejercicio
echo "<h1>Problema #9 — Potencias del número</h1>";
?>

<!-- Formulario para ingresar un número entre 1 y 9 -->
<form method="post" action="">
  <fieldset style="max-width:420px; padding:1rem; border:1px solid #ddd; border-radius:12px">
    <legend>Ingrese un número (1 al 9)</legend>
    <label for="num">Número:</label>
    <input type="number" name="num" id="num" min="1" max="9" required>
    <br><br>
    <button type="submit">Calcular</button>
  </fieldset>
</form>

<?php
// Solo procesar si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar que el número sea un entero entre 1 y 9
    $num = filter_var($_POST['num'] ?? '', FILTER_VALIDATE_INT);

    if ($num === false || $num < 1 || $num > 9) {
        // Mensaje de error si el valor está fuera de rango o no es válido
        echo "<p style='color:red'>Ingrese un número válido entre 1 y 9.</p>";
    } else {
        // Encabezado de resultados
        echo "<h2>Primeras 15 potencias del número {$num}</h2>";

        // Estructura repetitiva FOR: calcula las potencias del número del 1 al 15
        for ($i = 1; $i <= 15; $i++) {
            $resultado = pow($num, $i); // Función pow() calcula la potencia
            echo "{$num} ^ {$i} = {$resultado}<br>"; // Muestra cada potencia
        }
    }
}

// Incluye el archivo con la función backLink() y muestra el botón de retorno
require_once __DIR__ . '/../includes/navigation.php';
backLink('index.php');
?>
