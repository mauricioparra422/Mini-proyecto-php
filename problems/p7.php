<?php
declare(strict_types=1); // Modo estricto: exige tipos correctos y evita errores de conversión

// Título del ejercicio
echo "<h1>Problema #7 — Calculadora de Datos Estadísticos</h1>";
?>

<!-- Formulario inicial para ingresar la cantidad de notas -->
<form method="post" action="?p=7">
  <fieldset style="max-width:520px; padding:1rem; border:1px solid #ddd; border-radius:12px">
    <legend>Cantidad de notas</legend>
    <label for="cant">¿Cuántas notas desea ingresar?</label>
    <input type="number" name="cant" id="cant" min="1" required>
    <br><br>
    <button type="submit">Continuar</button>
  </fieldset>
</form>

<?php
// === PASO 1: Solicitar cantidad de notas ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cant']) && !isset($_POST['notas'])) {
    $cant = filter_var($_POST['cant'], FILTER_VALIDATE_INT); // Valida que sea entero positivo
    if ($cant === false || $cant <= 0) {
        echo "<p style='color:red'>Ingrese una cantidad válida (entero positivo).</p>";
    } else {
        // Genera un nuevo formulario para ingresar las notas
        echo "<h2>Ingrese las {$cant} notas</h2>";
        echo "<form method='post' action='?p=7'>";
        echo "<input type='hidden' name='cant' value='{$cant}'>"; // Guarda la cantidad como campo oculto
        echo "<fieldset style='max-width:520px; padding:1rem; border:1px solid #ddd; border-radius:12px'>";

        // Estructura repetitiva: genera N campos de entrada
        for ($i = 1; $i <= $cant; $i++) {
            echo "<label for='nota{$i}'>Nota {$i}:</label>
                  <input type='number' name='notas[]' id='nota{$i}' step='any' required><br><br>";
        }

        echo "<button type='submit'>Calcular</button>";
        echo "</fieldset></form>";
    }
}

// === PASO 2: Procesar las notas ingresadas ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notas'])) {
    $raw = $_POST['notas'] ?? [];
    $raw = is_array($raw) ? $raw : [];

    $notas = [];   // Arreglo de notas válidas
    $errores = []; // Lista de errores de validación

    // Validación de cada nota
    foreach ($raw as $idx => $valor) {
        $pos = $idx + 1;
        $num = filter_var($valor, FILTER_VALIDATE_FLOAT); // Verifica que sea número decimal
        if ($num === false) {
            $errores[] = "La nota #{$pos} no es válida.";
        } else {
            $notas[] = $num;
        }
    }

    // Si existen errores, se muestran
    if (!empty($errores)) {
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    } 
    // Si todas las notas son válidas, se calculan estadísticas
    elseif (!empty($notas)) {
        $n = count($notas);                     // Número de notas
        $prom = array_sum($notas) / $n;         // Promedio
        $acum = 0.0;

        // Desviación estándar poblacional
        foreach ($notas as $nota) {
            $acum += ($nota - $prom) ** 2;
        }
        $desv = sqrt($acum / $n);

        // Valores mínimo y máximo
        $min = min($notas);
        $max = max($notas);

        // Función para imprimir de forma segura
        $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // --- Resultados numéricos ---
        echo "<h2>Resultados</h2>";
        echo "<p>Notas ingresadas: " . $h(implode(', ', $notas)) . "</p>";
        echo "<p>Promedio: <strong>" . $h(number_format($prom, 2)) . "</strong></p>";
        echo "<p>Desviación estándar: <strong>" . $h(number_format($desv, 2)) . "</strong></p>";
        echo "<p>Nota mínima: <strong>" . $h(number_format($min, 2)) . "</strong></p>";
        echo "<p>Nota máxima: <strong>" . $h(number_format($max, 2)) . "</strong></p>";

        // --- Gráfica simple (barras horizontales en CSS) ---
        echo "<h2>Gráfica de Notas</h2>";
        echo "<div style='max-width:520px;'>";
        foreach ($notas as $i => $nota) {
            $width = $nota * 4; // Escala visual (4 px por punto)
            echo "<div style='margin:4px 0;'>
                    <strong>Nota " . ($i+1) . ":</strong> " . $h(number_format($nota, 2)) . "
                    <div style='background:#007bff; height:18px; width:{$width}px; border-radius:4px;'></div>
                  </div>";
        }
        echo "</div>";
    }
}

// Botón para regresar al menú principal
backLink('index.php');
