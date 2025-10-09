<?php
declare(strict_types=1); // Activa modo estricto: ayuda a detectar errores de tipo

// Título descriptivo del problema
echo "<h1>Problema #4 — Suma de pares e impares entre 1 y 200</h1>";
?>

<!-- Formulario simple con un botón para ejecutar el cálculo -->
<form method="post" action="?p=4">
  <button type="submit">Calcular</button>
</form>

<?php
// Ejecutar solo cuando se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sumaPares = 0;    // Acumulador de números pares
    $sumaImpares = 0;  // Acumulador de números impares

    // Estructura repetitiva FOR: recorre los números del 1 al 200
    for ($i = 1; $i <= 200; $i++) {
        // Determina si el número es par o impar y acumula en la variable correspondiente
        if ($i % 2 === 0) {
            $sumaPares += $i;
        } else {
            $sumaImpares += $i;
        }
    }

    // Función para imprimir texto de forma segura (previene inyección HTML)
    $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    // Muestra los resultados formateados
    echo "<h2>Resultados</h2>";
    echo "<p>Suma de números pares: <strong>" . $h(number_format($sumaPares, 0)) . "</strong></p>";
    echo "<p>Suma de números impares: <strong>" . $h(number_format($sumaImpares, 0)) . "</strong></p>";
}

// Botón de retorno al menú principal
backLink('index.php');
