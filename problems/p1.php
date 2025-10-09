<?php
declare(strict_types=1); // Modo estricto: ayuda a detectar tipos incorrectos

// Título de la página
echo "<h1>Problema #1 — Media, Desviación Estándar, Mín y Máx</h1>";
?>

<!-- Formulario para capturar 5 números positivos -->
<form method="post" action="?p=1">
  <fieldset style="max-width:520px; padding:1rem; border:1px solid #ddd; border-radius:12px">
    <legend>Ingrese 5 números positivos</legend>

    <?php
    // Genera 5 campos con un bucle (estructura repetitiva)
    for ($i = 1; $i <= 5; $i++): ?>
      <label for="n<?= $i ?>">Número <?= $i ?>:</label>
      <input type="number" name="nums[]" id="n<?= $i ?>" step="any" required>
      <br><br>
    <?php endfor; ?>

    <button type="submit">Calcular</button>
  </fieldset>
</form>

<?php
// Solo procesar cuando se envía el formulario por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tomamos solo los primeros 5 valores enviados
    $raw = $_POST['nums'] ?? [];
    $raw = is_array($raw) ? array_slice($raw, 0, 5) : [];

    $nums = [];     // Números válidos (floats positivos)
    $errores = [];  // Mensajes de error de validación

    // Validación de cada campo: debe ser número (> 0)
    foreach ($raw as $idx => $v) {
        $pos = $idx + 1;
        $val = filter_var($v, FILTER_VALIDATE_FLOAT); // valida numérico (float)
        if ($val === false || $val <= 0) {
            $errores[] = "El campo #{$pos} debe ser un número positivo.";
        } else {
            $nums[] = (float)$val; // normaliza a float
        }
    }

    // Si hay exactamente 5 números válidos y no hay errores, calculamos estadísticas
    if (count($nums) === 5 && empty($errores)) {
        $n = 5;
        $suma  = array_sum($nums);   // suma total
        $media = $suma / $n;         // promedio

        // Varianza poblacional: sum((x - media)^2) / n
        $acum = 0.0;
        foreach ($nums as $x) {
            $acum += ($x - $media) ** 2;
        }
        $desv = sqrt($acum / $n);    // desviación estándar (poblacional)

        // Valores mínimo y máximo
        $min = min($nums);
        $max = max($nums);

        // Helper para imprimir de forma segura (evita XSS)
        $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // Salida con 2 decimales
        echo "<h2>Resultados</h2>";
        echo "<p>Datos: " . $h(implode(', ', $nums)) . "</p>";
        echo "<p>Media: " . $h(number_format($media, 2)) . "</p>";
        echo "<p>Desviación estándar: " . $h(number_format($desv, 2)) . "</p>";
        echo "<p>Mínimo: " . $h(number_format($min, 2)) . "</p>";
        echo "<p>Máximo: " . $h(number_format($max, 2)) . "</p>";
    } else {
        // Mostrar lista de errores de validación (si los hay)
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    }
}

// Botón estilizado para regresar al menú (función global en includes/navigation.php)
backLink('index.php');

