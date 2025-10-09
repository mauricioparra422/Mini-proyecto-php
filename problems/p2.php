<?php
declare(strict_types=1); // Modo estricto: fuerza tipos correctos y ayuda a prevenir errores

// Título descriptivo del problema
echo "<h1>Problema #2 — Suma de los números del 1 al 1000</h1>";
?>

<!-- Formulario con un único botón para ejecutar el cálculo -->
<form method="post" action="?p=2">
  <button type="submit">Calcular suma</button>
</form>

<?php
// Verifica si el formulario fue enviado mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $suma = 0;

    // Estructura repetitiva FOR: suma los números del 1 al 1000
    for ($i = 1; $i <= 1000; $i++) {
        $suma += $i;
    }

    // Función anónima para imprimir de forma segura (evita inyección HTML)
    $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    // Muestra el resultado en pantalla
    echo "<h2>Resultado</h2>";
    echo "<p>La suma de los números del 1 al 1000 es: <strong>" . $h(number_format($suma, 0)) . "</strong></p>";
}

// Llama a la función global que genera el botón de retorno al menú principal
backLink('index.php');

