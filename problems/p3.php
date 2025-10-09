<?php
declare(strict_types=1); // Activa el modo estricto para reforzar tipos de datos

// Título descriptivo del problema
echo "<h1>Problema #3 — N primeros múltiplos de 4</h1>";
?>

<!-- Formulario para ingresar el número N -->
<form method="post" action="?p=3">
  <fieldset style="max-width:420px; padding:1rem; border:1px solid #ddd; border-radius:12px">
    <legend>Ingrese un número N</legend>
    <label for="n">N (cantidad de múltiplos):</label>
    <input type="number" name="n" id="n" min="1" required>
    <br><br>
    <button type="submit">Calcular</button>
  </fieldset>
</form>

<?php
// Procesar solo si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nRaw = $_POST['n'] ?? ''; // Captura el valor enviado
    $n = filter_var($nRaw, FILTER_VALIDATE_INT); // Valida que sea entero

    // Validación: N debe ser entero positivo
    if ($n === false || $n <= 0) {
        echo "<p style='color:red'>Ingrese un número entero positivo válido.</p>";
    } else {
        // Título de resultados
        echo "<h2>Primeros {$n} múltiplos de 4</h2>";
        echo "<ul>";

        $desborde = false; // Bandera para detectar si hay desbordamiento

        // Estructura repetitiva FOR: calcula los múltiplos de 4
        for ($i = 1; $i <= $n; $i++) {
            $multiplo = 4 * $i;

            // Verificación opcional de desbordamiento numérico
            if ($multiplo > PHP_INT_MAX) {
                $desborde = true;
                break; // Detiene el ciclo si se supera el límite entero de PHP
            }

            // Muestra el múltiplo actual en lista
            echo "<li>4 × {$i} = {$multiplo}</li>";
        }

        echo "</ul>";

        // Mensaje si ocurrió desbordamiento
        if ($desborde) {
            echo "<p style='color:red'><strong>¡Desbordamiento detectado!</strong> 
                  El valor excede el máximo permitido por PHP_INT_MAX (" . PHP_INT_MAX . ").</p>";
        }
    }
}

// Botón para volver al menú principal
backLink('index.php');
