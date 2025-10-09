<?php
declare(strict_types=1); // Modo estricto: ayuda a detectar errores de tipo

// Título del ejercicio
echo "<h1>Problema #8 — Estación del Año</h1>";
?>

<!-- Formulario: solicita una fecha para determinar la estación -->
<form method="post" action="?p=8">
  <fieldset style="max-width:420px; padding:1rem; border:1px solid #ddd; border-radius:12px;">
    <legend>Ingrese una fecha</legend>
    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" id="fecha" required>
    <br><br>
    <button type="submit">Determinar estación</button>
  </fieldset>
</form>

<?php
// Procesar solo cuando se envía el formulario por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'] ?? ''; // Captura la fecha enviada

    // Validación mínima: que exista un valor
    if (!$fecha) {
        echo "<p style='color:red;'>Por favor, ingrese una fecha válida.</p>";
    } else {
        // Extrae mes y día de la fecha suministrada
        $mes = (int)date('m', strtotime($fecha));
        $dia = (int)date('d', strtotime($fecha));

        // Variables de salida
        $estacion = "";
        $imagen = "";

        // Determina la estación según la tabla dada (rangos de fechas)
        if (($mes == 12 && $dia >= 21) || $mes == 1 || $mes == 2 || ($mes == 3 && $dia <= 20)) {
            $estacion = "Verano";
            $imagen = "imagenes/verano.jpg";
        } elseif (($mes == 3 && $dia >= 21) || $mes == 4 || $mes == 5 || ($mes == 6 && $dia <= 21)) {
            $estacion = "Otoño";
            $imagen = "imagenes/otoño.jpg";
        } elseif (($mes == 6 && $dia >= 22) || $mes == 7 || $mes == 8 || ($mes == 9 && $dia <= 22)) {
            $estacion = "Invierno";
            $imagen = "imagenes/invierno.jpg";
        } else {
            $estacion = "Primavera";
            $imagen = "imagenes/primavera.png";
        }

        // Muestra el resultado: estación detectada, descripción (si existe) e imagen
        echo "
        <div style='margin-top:2rem; text-align:center;'>
            <h2>La estación correspondiente es: <span style=\"color:#4b0082;\">$estacion</span></h2>
            <img src='$imagen' alt='$estacion' style='max-width:400px; width:100%; border-radius:10px; margin-top:1rem; box-shadow:0 3px 8px rgba(0,0,0,0.3);'>
        </div>
        ";
    }
}

// Botón para volver al menú principal (función global en includes/navigation.php)
backLink('index.php');
?>
