<?php
declare(strict_types=1); // Activa el modo estricto para evitar errores de tipo

// Título descriptivo
echo "<h1>Problema #5 — Clasificación por edades</h1>";
?>

<!-- Formulario para ingresar las edades de 5 personas -->
<form method="post" action="?p=5">
  <fieldset style="max-width:520px; padding:1rem; border:1px solid #ddd; border-radius:12px">
    <legend>Ingrese la edad de 5 personas</legend>

    <?php
    // Genera dinámicamente 5 campos de entrada
    for ($i = 1; $i <= 5; $i++): ?>
      <label for="edad<?= $i ?>">Edad <?= $i ?>:</label>
      <input type="number" name="edades[]" id="edad<?= $i ?>" min="0" required>
      <br><br>
    <?php endfor; ?>

    <button type="submit">Procesar</button>
  </fieldset>
</form>

<?php
// Solo ejecuta la lógica si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Captura y valida el arreglo de edades
    $raw = $_POST['edades'] ?? [];
    $raw = is_array($raw) ? array_slice($raw, 0, 5) : [];

    $edades = [];   // Edades válidas
    $errores = [];  // Mensajes de error

    // Validación individual de cada edad ingresada
    foreach ($raw as $idx => $v) {
        $pos = $idx + 1;
        $edad = filter_var($v, FILTER_VALIDATE_INT);
        if ($edad === false || $edad < 0) {
            $errores[] = "La edad #{$pos} debe ser un número entero positivo.";
        } else {
            $edades[] = $edad;
        }
    }

    // Si las 5 edades son válidas, procede con la clasificación
    if (count($edades) === 5 && empty($errores)) {
        echo "<h2>Clasificación</h2>";

        // Categorías base y contadores
        $categorias = [
            'Niño (0-12)' => 0,
            'Adolescente (13-17)' => 0,
            'Adulto (18-64)' => 0,
            'Adulto mayor (65+)' => 0
        ];

        echo "<ul>";
        // Clasifica cada edad en su categoría
        foreach ($edades as $edad) {
            if ($edad <= 12) {
                $categoria = 'Niño (0-12)';
            } elseif ($edad <= 17) {
                $categoria = 'Adolescente (13-17)';
            } elseif ($edad <= 64) {
                $categoria = 'Adulto (18-64)';
            } else {
                $categoria = 'Adulto mayor (65+)';
            }

            // Muestra clasificación individual
            echo "<li>Edad: {$edad} → {$categoria}</li>";
            $categorias[$categoria]++; // Incrementa contador de la categoría
        }
        echo "</ul>";

        // Estadísticas: edades repetidas
        $repetidas = array_count_values($edades);
        echo "<h2>Estadísticas</h2>";
        foreach ($repetidas as $valor => $repeticiones) {
            if ($repeticiones > 1) {
                echo "<p>La edad {$valor} se repite {$repeticiones} veces.</p>";
            }
        }

        // Genera una gráfica simple con barras horizontales (CSS inline)
        echo "<h2>Gráfica de categorías</h2>";
        echo "<div style='max-width:520px;'>";
        foreach ($categorias as $nombre => $cantidad) {
            $ancho = $cantidad * 80; // Cada unidad equivale a 80px
            echo "<div style='margin:4px 0;'>
                    <strong>{$nombre}:</strong> {$cantidad}
                    <div style='background:#007bff; height:20px; width:{$ancho}px; border-radius:4px;'></div>
                  </div>";
        }
        echo "</div>";
    } else {
        // Muestra errores de validación si los hay
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    }
}

// Botón para regresar al menú principal
backLink('index.php');
