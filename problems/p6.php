<?php
declare(strict_types=1); // Activa el modo estricto: exige tipos correctos y evita errores silenciosos

// Título descriptivo del ejercicio
echo "<h1>Problema #6 — Reparto de presupuesto del hospital</h1>";
?>

<!-- Formulario para ingresar el presupuesto anual -->
<form method="post" action="?p=6">
  <fieldset style="max-width:520px; padding:1rem; border:1px solid #ddd; border-radius:12px">
    <legend>Ingrese el presupuesto anual</legend>
    <label for="pres">Presupuesto (monto positivo):</label>
    <input type="number" name="pres" id="pres" step="any" min="0" required>
    <br><br>
    <button type="submit">Calcular</button>
  </fieldset>
</form>

<?php
// Procesa el formulario solo cuando se envía (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = $_POST['pres'] ?? '';                         // Captura el valor ingresado
    $pres = filter_var($raw, FILTER_VALIDATE_FLOAT);     // Valida que sea un número decimal

    // Si el valor no es válido, muestra mensaje de error
    if ($pres === false || $pres < 0) {
        echo "<p style='color:red'>Ingrese un monto válido (número positivo).</p>";
    } else {
        // Distribución porcentual por área (según tabla del enunciado)
        $porc = [
            'Ginecología'   => 0.40,
            'Traumatología' => 0.35,
            'Pediatría'     => 0.25,
        ];

        // Calcula el monto correspondiente a cada porcentaje
        $montos = [];
        foreach ($porc as $area => $p) {
            $montos[$area] = $pres * $p;
        }

        // Función helper para imprimir texto de forma segura (evita XSS)
        $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // Muestra la tabla con resultados numéricos
        echo "<h2>Distribución del presupuesto</h2>";
        echo "<p>Presupuesto total: <strong>$" . $h(number_format($pres, 2)) . "</strong></p>";

        // Tabla con área, porcentaje y monto asignado
        echo "<table style='border-collapse:collapse; min-width:420px'>";
        echo "<tr>
                <th style='text-align:left; border-bottom:1px solid #ccc; padding:.25rem .5rem'>Área</th>
                <th style='text-align:right; border-bottom:1px solid #ccc; padding:.25rem .5rem'>Porcentaje</th>
                <th style='text-align:right; border-bottom:1px solid #ccc; padding:.25rem .5rem'>Monto</th>
              </tr>";

        foreach ($montos as $area => $monto) {
            $pLabel = number_format($porc[$area] * 100, 0) . '%'; // Formatea el porcentaje
            echo "<tr>
                    <td style='padding:.25rem .5rem'>{$h($area)}</td>
                    <td style='padding:.25rem .5rem; text-align:right'>{$h($pLabel)}</td>
                    <td style='padding:.25rem .5rem; text-align:right'>$" . $h(number_format($monto, 2)) . "</td>
                  </tr>";
        }
        echo "</table>";

        // --- Gráfica simple (barras horizontales en CSS) ---
        echo "<h2>Gráfica</h2>";
        echo "<div style='max-width:520px;'>";

        // Cada barra es proporcional al porcentaje asignado (4 px por cada 1%)
        foreach ($montos as $area => $monto) {
            $width = (int)round($porc[$area] * 100) * 4;
            echo "<div style='margin:6px 0;'>
                    <!-- Encabezado con nombre del área y monto -->
                    <div style='display:flex; justify-content:space-between; font-weight:600'>
                      <span>{$h($area)}</span>
                      <span>$" . $h(number_format($monto, 2)) . "</span>
                    </div>
                    <!-- Barra de porcentaje visual -->
                    <div style='background:#e9ecef; height:18px; border-radius:6px; overflow:hidden'>
                      <div style='height:18px; width:{$width}px; background:#007bff'></div>
                    </div>
                  </div>";
        }

        echo "</div>"; // Fin del contenedor de gráficas
    }
}

// Botón para regresar al menú principal
backLink('index.php');

