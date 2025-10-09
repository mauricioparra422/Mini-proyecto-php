<?php
declare(strict_types=1);

echo "<h1>Problema #10 — Ventas por Vendedor y Producto (Arreglo Bidimensional)</h1>";
?>

<!-- Paso 1: cuántas notas vas a ingresar -->
<form method="post" action="?p=10">
  <fieldset style="max-width:720px; padding:1rem; border:1px solid #ddd; border-radius:12px">
    <legend>Cantidad de notas de ventas del último mes</legend>
    <label for="cant">Número de notas (registros):</label>
    <input type="number" name="cant" id="cant" min="0" required>
    <br><br>
    <button type="submit">Continuar</button>
  </fieldset>
</form>

<?php
// Paso 2: mostrar formulario de Vendedores + captura de Notas
// (si ya se envió "cant" y aún no hay "notas")

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cant']) && !isset($_POST['notas'])) {
    $cant = filter_var($_POST['cant'], FILTER_VALIDATE_INT);
    if ($cant === false || $cant < 0) {
        echo "<p style='color:red'>Ingrese una cantidad válida (0 o más).</p>";
    } else {
        echo "<h2>Datos de los 4 vendedores</h2>";
        echo "<form method='post' action='?p=10'>";
        echo "<input type='hidden' name='cant' value='{$cant}'>";

        // Bloque: datos de vendedores (Nombre, Apellido, Número fijo 1..4)
        echo "<fieldset style='max-width:720px; padding:1rem; border:1px solid #ddd; border-radius:12px; margin-bottom:1rem'>";
        echo "<legend>Vendedores (Nombre, Apellido, Número)</legend>";
        for ($v = 1; $v <= 4; $v++) {
            echo "<div style='display:grid; grid-template-columns: 1fr 1fr 120px; gap:.5rem; align-items:end; margin-bottom:.5rem; max-width:720px'>
                    <div>
                      <label>Nombre Vendedor {$v}:</label>
                      <input type='text' name='vendedores[{$v}][nombre]' pattern='[\\p{L} \\-]+' title='Solo letras, espacios y guiones' required>
                    </div>
                    <div>
                      <label>Apellido Vendedor {$v}:</label>
                      <input type='text' name='vendedores[{$v}][apellido]' pattern='[\\p{L} \\-]+' title='Solo letras, espacios y guiones' required>
                    </div>
                    <div>
                      <label>Número:</label>
                      <input type='number' value='{$v}' readonly style='width:100%'>
                      <input type='hidden' name='vendedores[{$v}][numero]' value='{$v}'>
                    </div>
                  </div>";
        }
        echo "</fieldset>";

        // Bloque: captura de notas
        echo "<h2>Ingrese las {$cant} notas</h2>";
        echo "<table style='border-collapse:collapse; min-width:720px'>";
        echo "<tr>
                <th style='border-bottom:1px solid #ccc; text-align:left; padding:.25rem .5rem'>#</th>
                <th style='border-bottom:1px solid #ccc; text-align:left; padding:.25rem .5rem'>Vendedor (1-4)</th>
                <th style='border-bottom:1px solid #ccc; text-align:left; padding:.25rem .5rem'>Producto (1-5)</th>
                <th style='border-bottom:1px solid #ccc; text-align:left; padding:.25rem .5rem'>Monto (USD)</th>
              </tr>";
        for ($i = 1; $i <= $cant; $i++) {
            echo "<tr>
                    <td style='padding:.25rem .5rem'>{$i}</td>
                    <td style='padding:.25rem .5rem'><input type='number' name='notas[{$i}][vend]' min='1' max='4' required></td>
                    <td style='padding:.25rem .5rem'><input type='number' name='notas[{$i}][prod]' min='1' max='5' required></td>
                    <td style='padding:.25rem .5rem'><input type='number' name='notas[{$i}][monto]' step='any' min='0' required></td>
                  </tr>";
        }
        echo "</table><br>";
        echo "<button type='submit'>Procesar ventas</button>";
        echo "</form>";
    }
}

// Paso 3: procesar y mostrar la tabla de totales

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notas'])) {
    $notas = $_POST['notas'] ?? [];
    $vendedores = $_POST['vendedores'] ?? [];

    // Validar y normalizar vendedores (1..4) -> nombre + apellido
    $vendLabels = [];
    for ($v = 1; $v <= 4; $v++) {
        $nombre   = trim((string)($vendedores[$v]['nombre'] ?? ''));
        $apellido = trim((string)($vendedores[$v]['apellido'] ?? ''));
        // Validación simple: solo letras, espacios y guiones (unicode)
        $okNombre   = (bool)preg_match('/^[\p{L} \-]+$/u', $nombre);
        $okApellido = (bool)preg_match('/^[\p{L} \-]+$/u', $apellido);
        $vendLabels[$v] = ($okNombre && $okApellido) ? ($nombre . ' ' . $apellido) : "Vendedor {$v}";
    }

    // Matriz de ventas [producto 1..5][vendedor 1..4]
    $ventas = array_fill(1, 5, array_fill(1, 4, 0.0));

    // Validación de notas
    $errores = [];
    foreach ($notas as $idx => $n) {
        $vendedor = filter_var($n['vend'] ?? null, FILTER_VALIDATE_INT);
        $producto = filter_var($n['prod'] ?? null, FILTER_VALIDATE_INT);
        $monto    = filter_var($n['monto'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($vendedor === false || $vendedor < 1 || $vendedor > 4) {
            $errores[] = "Registro #{$idx}: Vendedor debe estar entre 1 y 4.";
            continue;
        }
        if ($producto === false || $producto < 1 || $producto > 5) {
            $errores[] = "Registro #{$idx}: Producto debe estar entre 1 y 5.";
            continue;
        }
        if ($monto === false || $monto < 0) {
            $errores[] = "Registro #{$idx}: Monto debe ser un número positivo.";
            continue;
        }

        // Acumular en la matriz
        $ventas[$producto][$vendedor] += (float)$monto;
    }

    if (!empty($errores)) {
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    }

    // Totales por fila (producto) y por columna (vendedor)
    $totCol = array_fill(1, 4, 0.0);
    $granTotal = 0.0;

    echo "<h2>Resumen de ventas (último mes)</h2>";
    echo "<table style='border-collapse:collapse; min-width:920px'>";
    // Encabezados (columnas = vendedores con nombre y apellido)
    echo "<tr>
            <th style='border-bottom:1px solid #ccc; padding:.25rem .5rem'>Producto</th>";
    for ($vend = 1; $vend <= 4; $vend++) {
        $label = htmlspecialchars($vendLabels[$vend], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo "<th style='border-bottom:1px solid #ccc; padding:.25rem .5rem'>{$label}</th>";
    }
    echo "  <th style='border-bottom:1px solid #ccc; padding:.25rem .5rem'>Total Producto</th>
          </tr>";

    // Filas por producto
    for ($prod = 1; $prod <= 5; $prod++) {
        $totFila = 0.0;
        echo "<tr>";
        echo "<td style='padding:.25rem .5rem'>Producto {$prod}</td>";
        for ($vend = 1; $vend <= 4; $vend++) {
            $val = $ventas[$prod][$vend];
            $totFila += $val;
            $totCol[$vend] += $val;
            echo "<td style='padding:.25rem .5rem; text-align:right'>$" . number_format($val, 2) . "</td>";
        }
        $granTotal += $totFila;
        echo "<td style='padding:.25rem .5rem; text-align:right'><strong>$" . number_format($totFila, 2) . "</strong></td>";
        echo "</tr>";
    }

    // Fila de totales por vendedor (con nombres) y gran total
    echo "<tr>
            <td style='padding:.25rem .5rem'><strong>Total por vendedor</strong></td>";
    for ($vend = 1; $vend <= 4; $vend++) {
        echo "<td style='padding:.25rem .5rem; text-align:right'><strong>$" . number_format($totCol[$vend], 2) . "</strong></td>";
    }
    echo "  <td style='padding:.25rem .5rem; text-align:right'><strong>$" . number_format($granTotal, 2) . "</strong></td>
          </tr>";
    echo "</table>";
}

backLink('index.php');
