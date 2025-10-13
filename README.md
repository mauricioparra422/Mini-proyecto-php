# Mini-Proyecto PHP — Estructuras de Control, Validación y Buenas Prácticas

> Autor(es): [Tu Nombre] — [Compañero/a]
> Curso: [Nombre del curso] — [Profesor/a]
> Fecha: [dd/mm/aaaa]
> Licencia sugerida: MIT

## Tabla de Contenido

1. [Objetivo del proyecto](#objetivo-del-proyecto)
2. [Requisitos y ejecución](#requisitos-y-ejecución)
3. [Estructura del repositorio](#estructura-del-repositorio)
4. [Arquitectura y flujo general](#arquitectura-y-flujo-general)
5. [Buenas prácticas de seguridad y estilo](#buenas-prácticas-de-seguridad-y-estilo)
6. [Archivos comunes](#archivos-comunes)

   * [index.php (router + layout)](#indexphp-router--layout)
   * [includes/navigation.php (componente backLink)](#includesnavigationphp-componente-backlink)
   * [includes/Utils.php (clase de utilidades)](#includesutilsphp-clase-de-utilidades)
   * [partials/footer.php (footer externo con fecha/hora)](#partialsfooterphp-footer-externo-con-fechahora)
7. [Problemas (p1.php a p10.php): explicación por línea](#problemas-p1php-a-p10php-explicación-por-línea)

   * [p1.php — Media, Desviación, Mín, Máx](#p1php--media-desviación-mín-máx)
   * [p2.php — Suma 1..1000](#p2php--suma-11000)
   * [p3.php — N múltiplos de 4](#p3php--n-múltiplos-de-4)
   * [p4.php — Suma de pares e impares](#p4php--suma-de-pares-e-impares)
   * [p5.php — Clasificación por edades + barras CSS](#p5php--clasificación-por-edades--barras-css)
   * [p6.php — Reparto de presupuesto hospitalario](#p6php--reparto-de-presupuesto-hospitalario)
   * [p7.php — Estadística de N notas + barras CSS](#p7php--estadística-de-n-notas--barras-css)
   * [p8.php — Estación del año por fecha](#p8php--estación-del-año-por-fecha)
   * [p9.php — Primeras 15 potencias (1..9)](#p9php--primeras-15-potencias-19)
   * [p10.php — Ventas por vendedor y producto (matriz 5×4)](#p10php--ventas-por-vendedor-y-producto-matriz-54)
8. [Pruebas manuales sugeridas](#pruebas-manuales-sugeridas)
9. [Checklist de evaluación del docente](#checklist-de-evaluación-del-docente)
10. [Notas y mejoras futuras](#notas-y-mejoras-futuras)

---

## Objetivo del proyecto

Este mini-proyecto implementa diez ejercicios en **PHP** para **dominar** estructuras de control (`if/elseif/else`, `switch`, `for`, `foreach`, y opcionalmente `while`), **arreglos**, **funciones** y **clases**, junto a **validación y sanitización** de datos. El enfoque es **didáctico**: cada pieza del código está pensada para ser **explicable** y **mantenible**.

## Requisitos y ejecución

* **PHP** 8.x recomendado (funciona desde 7.4+).
* Servidor local (MAMP/XAMPP/LAMP) o `php -S localhost:8000` desde consola.
* Abrir `http://localhost/.../index.php` y seleccionar un problema del menú.

## Estructura del repositorio

```
Mini-proyecto-php/
├── imagenes/
│   ├── invierno.jpg
│   ├── otoño.jpg
│   ├── primavera.jpg
│   └── Verano.jpg       # ver nota de mayúsculas/extensiones en p8
├── includes/
│   ├── navigation.php   # componente backLink()
│   └── Utils.php        # clase Utils (validación/sanitización)
├── partials/
│   └── footer.php       # footer externo con fecha/hora
├── problems/
│   ├── p1.php ... p10.php
└── index.php            # router + layout + menú
```

## Arquitectura y flujo general

* `index.php` funciona como **router** mediante `switch ($p)`: carga `problems/p#.php` según `?p=N`.
* **Componentes compartidos**: `includes/navigation.php` (botón “Volver”) y `partials/footer.php` (fecha/hora).
* **Disciplina de tipos**: casi todos los archivos inician con `declare(strict_types=1)`.
* **Validación/seguridad**: entradas con `filter_var`, nombres con `preg_match` y salida con `htmlspecialchars`.

## Buenas prácticas de seguridad y estilo

* **XSS**: se escapan todas las salidas dinámicas con `htmlspecialchars`.
* **Validación**: `FILTER_VALIDATE_INT/FLOAT` según corresponda; regex para texto.
* **Estilo**: `camelCase` en funciones/variables; comentarios explicativos; layout minimalista.
* **Reutilización**: funciones helper locales (`$h = fn($s) => ...`) y clase `Utils`.

---

## Archivos comunes

### index.php (router + layout)

**Rol**: punto de entrada. Define el título, el layout general (header/main/footer) y usa `switch ($p)` para incluir cada problema.
**Por qué**: centraliza navegación y evita duplicar HTML y `require` en cada problema.
**Cómo**: lee `$_GET['p']`, lo valida como entero, y decide qué archivo incluir.

```php
<?php
declare(strict_types=1);
```

Activa tipado estricto: forzará coincidencia de tipos en funciones/métodos.

```php
require_once __DIR__ . '/includes/Utils.php';
require_once __DIR__ . '/includes/navigation.php';
```

Incluye dependencias: utilidades y el componente `backLink`.

```php
$p = filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT);
$title = $p ? "Mini Proyecto PHP — Problema #{$p}" : "Mini Proyecto PHP — Menú Principal";
```

* Usa `filter_input` para validar `p` como entero.
* Calcula el título dinámico (operador ternario).

```html
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style> ... </style>
</head>
<body>
<header> ... </header>
<main>
```

* HTML base. El `<title>` se **escapa** para evitar XSS si un usuario manipula `p`.
* CSS minimalista para tarjetas y responsividad.

```php
<?php
switch ($p) {
  case 1: require __DIR__ . '/problems/p1.php'; break;
  case 2: require __DIR__ . '/problems/p2.php'; break;
  ...
  case 10: require __DIR__ . '/problems/p10.php'; break;

  default:
    echo '<h2>Seleccione un problema para ejecutar:</h2>';
    echo '<div class="menu">';
    for ($i = 1; $i <= 10; $i++) {
      echo "<a class='card p{$i}' href='?p={$i}'>Problema #{$i}</a>";
    }
    echo '</div>';
}
?>
```

* **switch/case**: router simple y claro.
* En `default` se genera el **menú** con un `for` que crea 10 tarjetas.

```php
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
```

Incluye el **footer externo** (requisito de evaluación) y cierra la página.

---

### includes/navigation.php (componente `backLink`)

**Rol**: imprimir un botón “Volver al menú principal” con estilo y efectos hover.
**Por qué**: reutilización (evitar duplicar HTML/CSS en cada problema).
**Cómo**: función `backLink($url, $texto)` que `echo` un bloque `<a>`.

```php
<?php
/**
 * Archivo: includes/navigation.php
 * Contiene funciones reutilizables para navegación del mini proyecto.
 */

/**
 * Genera un botón para volver al menú principal.
 *
 * @param string $url   Ruta de retorno (por defecto index.php)
 * @param string $texto Texto que mostrará el botón
 */
function backLink(string $url = 'index.php', string $texto = '« Volver al menú principal'): void {
    echo "
    <div style='margin-top:2rem; text-align:center;'>
        <a href='{$url}' 
           style=\"
              display:inline-block;
              background:linear-gradient(90deg, #4b0082, #287bb5);
              color:white;
              text-decoration:none;
              padding:10px 18px;
              border-radius:8px;
              font-weight:bold;
              box-shadow:0 3px 6px rgba(0,0,0,0.2);
              transition:all 0.25s ease;
              font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
           \"
           onmouseover=\"this.style.filter='brightness(1.15)'; this.style.transform='scale(1.05)';\"
           onmouseout=\"this.style.filter='none'; this.style.transform='none';\">
           {$texto}
        </a>
    </div>
    ";
}
?>
```

* Docblocks: explican **qué** y **para qué**.
* Parámetros con tipos y **default values** para uso flexible.
* HTML en `echo` multilínea para mantener el archivo autocontenido.
* Efectos `onmouseover/onmouseout` para un feedback visual rápido.

---

### includes/Utils.php (clase de utilidades)

**Rol**: centralizar validaciones y sanitizaciones reutilizables.
**Por qué**: separar la **lógica transversal** (validación, limpieza) de la lógica de cada problema.
**Cómo**: clase `final` con **métodos estáticos** (no requiere instanciar).

```php
<?php
declare(strict_types=1);

final class Utils
{
    /** Sanitiza cadenas para evitar XSS */
    public static function sanitize(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
```

* `final`: evita herencia accidental.
* `sanitize`: envoltorio estándar para escapar salida.

```php
    /** Valida por regex: devuelve true si hace match */
    public static function matches(string $pattern, string $value): bool
    {
        return preg_match($pattern, $value) === 1;
    }
```

* Helper para expresiones regulares.

```php
    /** Valida email con filter_var */
    public static function isEmail(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }
```

* Validación robusta de correos.

```php
    /** Valida entero en rango [min, max] */
    public static function intInRange(mixed $value, int $min, int $max): bool
    {
        $int = filter_var($value, FILTER_VALIDATE_INT);
        return $int !== false && $int >= $min && $int <= $max;
    }
```

* Valida formato **y** rango en una sola función.

```php
    /** Valida float */
    public static function isFloat(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_FLOAT) !== false;
    }
```

* Chequeo de decimales.

```php
    /** NVL estilo PHP: si $var no está definida o vacía, retorna $default */
    public static function nvl(mixed $var, mixed $default = ''): mixed
    {
        return isset($var) && $var !== '' ? $var : $default;
    }
```

* Útil para formularios: evita `undefined index` y da valores por defecto.

```php
    /** Valida que un valor esté en una lista permitida (idéntico/estricto) */
    public static function validarEnLista(mixed $valor, array $listaPermitida): bool
    {
        return in_array($valor, $listaPermitida, true);
    }
}
```

* Comparación **estricta** (`true` como 3er parámetro) para mayor seguridad.

---

### partials/footer.php (footer externo con fecha/hora)

**Rol**: imprimir **fecha y hora** reales de ejecución en un archivo externo (requisito).
**Por qué**: evidencia de ejecución y separación de responsabilidades.
**Cómo**: fija zona horaria y usa `date()`.

```php
<?php
date_default_timezone_set('America/Panama');
?>
<footer style="background-color:#0a1f44; color:white; text-align:center; padding:1rem 0; margin-top:2rem;">
  <small>
    Ejecutado el <?= date('Y-m-d H:i:s'); ?> |
    © <?= date('Y'); ?> Mini Proyecto PHP
  </small>
</footer>
```

* `date_default_timezone_set`: evita que el servidor use una zona distinta a la del curso.
* `date('Y-m-d H:i:s')`: marca de tiempo precisa.
* `<?= ... ?>`: atajo de `echo`.

---

## Problemas (p1.php a p10.php): explicación por línea

> Convención: cuando el HTML cierra etiquetas, lo explico junto con la apertura para no repetir ruido. Donde hay patrones repetidos (por ejemplo, 5 inputs idénticos), detallo la **primera** instancia y explico el **patrón** del bucle.

### p1.php — Media, Desviación, Mín, Máx

**Objetivo**: pedir 5 números positivos y calcular estadísticas.
**Estructuras**: `for`, `foreach`, `if/else`, arreglos, funciones nativas de agregación.
**Seguridad/validación**: `filter_var` (float), `htmlspecialchars` en salida.

```php
<?php
declare(strict_types=1); // Modo estricto: ayuda a detectar tipos incorrectos
```

* Forzamos tipos: si más adelante pasáramos strings donde se esperan enteros/floats, obtendríamos avisos/errores en vez de conversiones silenciosas.

```php
// Título de la página
echo "<h1>Problema #1 — Media, Desviación Estándar, Mín y Máx</h1>";
```

* Contexto visual para el usuario.

```html
<!-- Formulario para capturar 5 números positivos -->
<form method="post" action="?p=1">
  <fieldset ...>
    <legend>Ingrese 5 números positivos</legend>
```

* El formulario se envía a **la misma pantalla** (`?p=1`) por POST.

```php
<?php
// Genera 5 campos con un bucle (estructura repetitiva)
for ($i = 1; $i <= 5; $i++): ?>
  <label for="n<?= $i ?>">Número <?= $i ?>:</label>
  <input type="number" name="nums[]" id="n<?= $i ?>" step="any" required>
  <br><br>
<?php endfor; ?>
```

* **Por qué**: reducir duplicación (5 inputs).
* **Para qué**: capturar un **arreglo** `nums[]`.
* **Cómo**: el `for` genera etiquetas y `<input>` con IDs únicos (`n1..n5`), `step="any"` permite decimales, `required` fuerza ingreso.

```html
    <button type="submit">Calcular</button>
  </fieldset>
</form>
```

* Dispara el procesamiento.

```php
// Solo procesar cuando se envía el formulario por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
```

* Garantiza que no se procese en un GET inicial.

```php
    // Tomamos solo los primeros 5 valores enviados
    $raw = $_POST['nums'] ?? [];
    $raw = is_array($raw) ? array_slice($raw, 0, 5) : [];
```

* **Por qué**: robustez ante manipulaciones (si envían más de 5).
* **Para qué**: limitar a 5 elementos.

```php
    $nums = [];     // Números válidos (floats positivos)
    $errores = [];  // Mensajes de error de validación
```

* Contenedores para resultados limpios y mensajes a usuario.

```php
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
```

* **Cómo**: `FILTER_VALIDATE_FLOAT` devuelve `false` si no es número; se exige `> 0`.
* **Por qué**: evitar dividir por cero, min/max incoherentes, etc.

```php
    // Si hay exactamente 5 números válidos y no hay errores, calculamos estadísticas
    if (count($nums) === 5 && empty($errores)) {
        $n = 5;
        $suma  = array_sum($nums);
        $media = $suma / $n;
```

* Definimos `$n` explícito para claridad.
* Calculamos media aritmética.

```php
        // Varianza poblacional: sum((x - media)^2) / n
        $acum = 0.0;
        foreach ($nums as $x) {
            $acum += ($x - $media) ** 2;
        }
        $desv = sqrt($acum / $n);    // desviación estándar (poblacional)
```

* **Por qué**: mostrar **cálculo explícito** (didáctico), no usar directamente `stats_*` u otras extensiones.
* **Para qué**: que el estudiante vea la fórmula.

```php
        // Valores mínimo y máximo
        $min = min($nums);
        $max = max($nums);
```

* Funciones nativas optimizadas.

```php
        // Helper para imprimir de forma segura (evita XSS)
        $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

* **Por qué**: toda salida con datos del usuario debe escaparse.

```php
        // Salida con 2 decimales
        echo "<h2>Resultados</h2>";
        echo "<p>Datos: " . $h(implode(', ', $nums)) . "</p>";
        echo "<p>Media: " . $h(number_format($media, 2)) . "</p>";
        echo "<p>Desviación estándar: " . $h(number_format($desv, 2)) . "</p>";
        echo "<p>Mínimo: " . $h(number_format($min, 2)) . "</p>";
        echo "<p>Máximo: " . $h(number_format($max, 2)) . "</p>";
```

* **Cómo**: `number_format` produce presentación amigable, `$h(...)` protege.

```php
    } else {
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    }
}
```

* Muestra errores si los hubo (escapados).

```php
// Botón estilizado para regresar al menú
backLink('index.php');
```

* Reutiliza componente de navegación.

---

### p2.php — Suma 1..1000

**Objetivo**: sumar los enteros de 1 a 1000.
**Estructuras**: `for` (y sugerencia de `while`).
**Seguridad**: salida escapada.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #2 — Suma de los números del 1 al 1000</h1>";
```

```html
<form method="post" action="?p=2">
  <button type="submit">Calcular suma</button>
</form>
```

* Enfoque UX: un botón ejecuta el cálculo (no hay entrada del usuario).

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $suma = 0;
    for ($i = 1; $i <= 1000; $i++) {
        $suma += $i;
    }
```

* **Por qué**: práctica de acumuladores y límites inclusivos `<=`.

```php
    // Alternativa con while (opcional, si necesitas demostrar while)
    // $sumaWhile = 0; $j = 1;
    // while ($j <= 1000) { $sumaWhile += $j; $j++; }
```

* Agregar si el docente exige `while`.

```php
    $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo "<h2>Resultado</h2>";
    echo "<p>La suma de los números del 1 al 1000 es: <strong>" . $h(number_format($suma, 0)) . "</strong></p>";
}
backLink('index.php');
```

---

### p3.php — N múltiplos de 4

**Objetivo**: listar los primeros N múltiplos de 4.
**Estructuras**: `for`, `if`, bandera de desbordamiento.
**Validación**: `FILTER_VALIDATE_INT`.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #3 — N primeros múltiplos de 4</h1>";
```

```html
<form method="post" action="?p=3">
  <fieldset ...>
    <legend>Ingrese un número N</legend>
    <label for="n">N (cantidad de múltiplos):</label>
    <input type="number" name="n" id="n" min="1" required>
    ...
  </fieldset>
</form>
```

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nRaw = $_POST['n'] ?? '';
    $n = filter_var($nRaw, FILTER_VALIDATE_INT);
    if ($n === false || $n <= 0) {
        echo "<p style='color:red'>Ingrese un número entero positivo válido.</p>";
    } else {
        echo "<h2>Primeros {$n} múltiplos de 4</h2>";
        echo "<ul>";
        $desborde = false;
        for ($i = 1; $i <= $n; $i++) {
            $multiplo = 4 * $i;
            if ($multiplo > PHP_INT_MAX) { $desborde = true; break; }
            echo "<li>4 × {$i} = {$multiplo}</li>";
        }
        echo "</ul>";
        if ($desborde) {
            echo "<p style='color:red'><strong>¡Desbordamiento!</strong> PHP_INT_MAX = " . PHP_INT_MAX . "</p>";
        }
    }
}
backLink('index.php');
```

* **Por qué**: el check contra `PHP_INT_MAX` es didáctico (en práctica, para N razonables no ocurre); enseña **defensiva**.

---

### p4.php — Suma de pares e impares

**Objetivo**: sumar pares e impares en [1,200] por separado.
**Estructuras**: `for`, `if/else`, acumuladores.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #4 — Suma de pares e impares entre 1 y 200</h1>";
```

```html
<form method="post" action="?p=4">
  <button type="submit">Calcular</button>
</form>
```

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sumaPares = 0; $sumaImpares = 0;
    for ($i = 1; $i <= 200; $i++) {
        if ($i % 2 === 0) { $sumaPares += $i; } else { $sumaImpares += $i; }
    }
    $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo "<h2>Resultados</h2>";
    echo "<p>Suma de números pares: <strong>" . $h(number_format($sumaPares, 0)) . "</strong></p>";
    echo "<p>Suma de números impares: <strong>" . $h(number_format($sumaImpares, 0)) . "</strong></p>";
}
backLink('index.php');
```

* **Para qué**: practicar `%` (módulo) y ramas mutuamente excluyentes.

---

### p5.php — Clasificación por edades + barras CSS

**Objetivo**: leer 5 edades, clasificarlas y graficar categorías.
**Estructuras**: `for`, `foreach`, `if/elseif`, conteos, visualización CSS.
**Validación**: `FILTER_VALIDATE_INT` y no negativos.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #5 — Clasificación por edades</h1>";
```

```html
<form method="post" action="?p=5">
  <fieldset ...>
    <legend>Ingrese la edad de 5 personas</legend>
```

```php
<?php for ($i = 1; $i <= 5; $i++): ?>
  <label for="edad<?= $i ?>">Edad <?= $i ?>:</label>
  <input type="number" name="edades[]" id="edad<?= $i ?>" min="0" required>
  <br><br>
<?php endfor; ?>
<button type="submit">Procesar</button>
```

* **Cómo**: patrón de input basado en arreglo `edades[]` para simplificar el procesamiento.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = $_POST['edades'] ?? [];
    $raw = is_array($raw) ? array_slice($raw, 0, 5) : [];
    $edades = []; $errores = [];
    foreach ($raw as $idx => $v) {
        $pos = $idx + 1;
        $edad = filter_var($v, FILTER_VALIDATE_INT);
        if ($edad === false || $edad < 0) {
            $errores[] = "La edad #{$pos} debe ser un número entero positivo.";
        } else { $edades[] = $edad; }
    }
```

```php
    if (count($edades) === 5 && empty($errores)) {
        echo "<h2>Clasificación</h2>";
        $categorias = [
            'Niño (0-12)' => 0,
            'Adolescente (13-17)' => 0,
            'Adulto (18-64)' => 0,
            'Adulto mayor (65+)' => 0
        ];
        echo "<ul>";
        foreach ($edades as $edad) {
            if ($edad <= 12)       { $categoria = 'Niño (0-12)'; }
            elseif ($edad <= 17)   { $categoria = 'Adolescente (13-17)'; }
            elseif ($edad <= 64)   { $categoria = 'Adulto (18-64)'; }
            else                   { $categoria = 'Adulto mayor (65+)'; }
            echo "<li>Edad: {$edad} → {$categoria}</li>";
            $categorias[$categoria]++;
        }
        echo "</ul>";
```

* **Por qué**: categorías mutuamente excluyentes usando `elseif`.

```php
        $repetidas = array_count_values($edades);
        echo "<h2>Estadísticas</h2>";
        foreach ($repetidas as $valor => $repeticiones) {
            if ($repeticiones > 1) {
                echo "<p>La edad {$valor} se repite {$repeticiones} veces.</p>";
            }
        }
```

* **Para qué**: mostrar frecuencia de valores iguales.

```php
        echo "<h2>Gráfica de categorías</h2>";
        echo "<div style='max-width:520px;'>";
        foreach ($categorias as $nombre => $cantidad) {
            $ancho = $cantidad * 80; // escala simple
            echo "<div style='margin:4px 0;'>
                    <strong>{$nombre}:</strong> {$cantidad}
                    <div style='background:#007bff; height:20px; width:{$ancho}px; border-radius:4px;'></div>
                  </div>";
        }
        echo "</div>";
    } else {
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    }
}
backLink('index.php');
```

---

### p6.php — Reparto de presupuesto hospitalario

**Objetivo**: distribuir un monto en 3 áreas por porcentaje.
**Estructuras**: `foreach`, tabla HTML y barras CSS.
**Validación**: `FILTER_VALIDATE_FLOAT` y no negativos.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #6 — Reparto de presupuesto del hospital</h1>";
```

```html
<form method="post" action="?p=6">
  <fieldset ...>
    <legend>Ingrese el presupuesto anual</legend>
    <label for="pres">Presupuesto (monto positivo):</label>
    <input type="number" name="pres" id="pres" step="any" min="0" required>
    <button type="submit">Calcular</button>
  </fieldset>
</form>
```

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw  = $_POST['pres'] ?? '';
    $pres = filter_var($raw, FILTER_VALIDATE_FLOAT);
    if ($pres === false || $pres < 0) {
        echo "<p style='color:red'>Ingrese un monto válido (número positivo).</p>";
    } else {
        $porc = [ 'Ginecología' => 0.40, 'Traumatología' => 0.35, 'Pediatría' => 0.25 ];
        $montos = [];
        foreach ($porc as $area => $p) { $montos[$area] = $pres * $p; }
```

* **Por qué**: separar **porcentajes** del cálculo permite reusabilidad y claridad.

```php
        $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo "<h2>Distribución del presupuesto</h2>";
        echo "<p>Presupuesto total: <strong>$" . $h(number_format($pres, 2)) . "</strong></p>";
        echo "<table ...>";
        echo "<tr> ... </tr>";
        foreach ($montos as $area => $monto) {
            $pLabel = number_format($porc[$area] * 100, 0) . '%';
            echo "<tr>
                    <td>{$h($area)}</td>
                    <td style='text-align:right'>{$h($pLabel)}</td>
                    <td style='text-align:right'>$" . $h(number_format($monto, 2)) . "</td>
                  </tr>";
        }
        echo "</table>";
```

* **Para qué**: presentación clara y segura (escape + formateo monetario).

```php
        echo "<h2>Gráfica</h2>";
        echo "<div style='max-width:520px;'>";
        foreach ($montos as $area => $monto) {
            $width = (int)round($porc[$area] * 100) * 4; // 4 px por 1%
            echo "<div style='margin:6px 0;'>
                    <div style='display:flex; justify-content:space-between; font-weight:600'>
                      <span>{$h($area)}</span>
                      <span>$" . $h(number_format($monto, 2)) . "</span>
                    </div>
                    <div style='background:#e9ecef; height:18px; border-radius:6px; overflow:hidden'>
                      <div style='height:18px; width:{$width}px; background:#007bff'></div>
                    </div>
                  </div>";
        }
        echo "</div>";
    }
}
backLink('index.php');
```

---

### p7.php — Estadística de N notas + barras CSS

**Objetivo**: pedir cantidad `N`, luego `N` notas, calcular estadísticas y graficar.
**Estructuras**: doble POST, `for` dinámico, `foreach`, validaciones.
**Seguridad**: `htmlspecialchars` y filtrado de floats.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #7 — Calculadora de Datos Estadísticos</h1>";
```

```html
<form method="post" action="?p=7">
  <fieldset ...>
    <legend>Cantidad de notas</legend>
    <label for="cant">¿Cuántas notas desea ingresar?</label>
    <input type="number" name="cant" id="cant" min="1" required>
    <button type="submit">Continuar</button>
  </fieldset>
</form>
```

```php
// PASO 1: generar inputs según N
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cant']) && !isset($_POST['notas'])) {
    $cant = filter_var($_POST['cant'], FILTER_VALIDATE_INT);
    if ($cant === false || $cant <= 0) {
        echo "<p style='color:red'>Ingrese una cantidad válida (entero positivo).</p>";
    } else {
        echo "<h2>Ingrese las {$cant} notas</h2>";
        echo "<form method='post' action='?p=7'>";
        echo "<input type='hidden' name='cant' value='{$cant}'>";
        echo "<fieldset ...>";
        for ($i = 1; $i <= $cant; $i++) {
            echo "<label for='nota{$i}'>Nota {$i}:</label>
                  <input type='number' name='notas[]' id='nota{$i}' step='any' required><br><br>";
        }
        echo "<button type='submit'>Calcular</button>";
        echo "</fieldset></form>";
    }
}
```

* **Por qué**: UX progresiva.
* **Cómo**: preserva `cant` en un input oculto para la segunda fase.

```php
// PASO 2: procesar notas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notas'])) {
    $raw = $_POST['notas'] ?? [];
    $raw = is_array($raw) ? $raw : [];
    $notas = []; $errores = [];
    foreach ($raw as $idx => $valor) {
        $pos = $idx + 1;
        $num = filter_var($valor, FILTER_VALIDATE_FLOAT);
        if ($num === false) { $errores[] = "La nota #{$pos} no es válida."; }
        else { $notas[] = $num; }
    }
```

```php
    if (!empty($errores)) {
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    } elseif (!empty($notas)) {
        $n = count($notas);
        $prom = array_sum($notas) / $n;
        $acum = 0.0; foreach ($notas as $nota) { $acum += ($nota - $prom) ** 2; }
        $desv = sqrt($acum / $n);
        $min = min($notas); $max = max($notas);
        $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

```php
        echo "<h2>Resultados</h2>";
        echo "<p>Notas ingresadas: " . $h(implode(', ', $notas)) . "</p>";
        echo "<p>Promedio: <strong>" . $h(number_format($prom, 2)) . "</strong></p>";
        echo "<p>Desviación estándar: <strong>" . $h(number_format($desv, 2)) . "</strong></p>";
        echo "<p>Nota mínima: <strong>" . $h(number_format($min, 2)) . "</strong></p>";
        echo "<p>Nota máxima: <strong>" . $h(number_format($max, 2)) . "</strong></p>";
```

```php
        echo "<h2>Gráfica de Notas</h2>";
        echo "<div style='max-width:520px;'>";
        foreach ($notas as $i => $nota) {
            $width = $nota * 4; // escala simple
            echo "<div style='margin:4px 0;'>
                    <strong>Nota " . ($i+1) . ":</strong> " . $h(number_format($nota, 2)) . "
                    <div style='background:#007bff; height:18px; width:{$width}px; border-radius:4px;'></div>
                  </div>";
        }
        echo "</div>";
    }
}
backLink('index.php');
```

---

### p8.php — Estación del año por fecha

**Objetivo**: determinar estación a partir de fecha, mostrar imagen.
**Estructuras**: `if/elseif` por rangos (mes/día).
**Validación**: presencia de fecha; conversión con `strtotime`.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #8 — Estación del Año</h1>";
```

```html
<form method="post" action="?p=8">
  <fieldset ...>
    <legend>Ingrese una fecha</legend>
    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" id="fecha" required>
    <button type="submit">Determinar estación</button>
  </fieldset>
</form>
```

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'] ?? '';
    if (!$fecha) {
        echo "<p style='color:red;'>Por favor, ingrese una fecha válida.</p>";
    } else {
        $mes = (int)date('m', strtotime($fecha));
        $dia = (int)date('d', strtotime($fecha));
        $estacion = ""; $imagen = "";
```

```php
        if (($mes == 12 && $dia >= 21) || $mes == 1 || $mes == 2 || ($mes == 3 && $dia <= 20)) {
            $estacion = "Verano";
            $imagen = "imagenes/verano.jpg";     // Nota: en disco es 'Verano.jpg'
        } elseif (($mes == 3 && $dia >= 21) || $mes == 4 || $mes == 5 || ($mes == 6 && $dia <= 21)) {
            $estacion = "Otoño";
            $imagen = "imagenes/otoño.jpg";
        } elseif (($mes == 6 && $dia >= 22) || $mes == 7 || $mes == 8 || ($mes == 9 && $dia <= 22)) {
            $estacion = "Invierno";
            $imagen = "imagenes/invierno.jpg";
        } else {
            $estacion = "Primavera";
            $imagen = "imagenes/primavera.png";  // Nota: en disco es .jpg
        }
```

* **Nota importante**: en sistemas Linux, las rutas son **case-sensitive**. Ajustar a `imagenes/Verano.jpg` y `imagenes/primavera.jpg`.

```php
        echo "
        <div style='margin-top:2rem; text-align:center;'>
            <h2>La estación correspondiente es: <span style=\"color:#4b0082;\">$estacion</span></h2>
            <img src='$imagen' alt='$estacion' style='max-width:400px; width:100%; border-radius:10px; margin-top:1rem; box-shadow:0 3px 8px rgba(0,0,0,0.3);'>
        </div>
        ";
    }
}
backLink('index.php');
```

---

### p9.php — Primeras 15 potencias (1..9)

**Objetivo**: dado un número 1..9, calcular potencias 1..15.
**Estructuras**: `for`, `if`.
**Validación**: `FILTER_VALIDATE_INT` + rango.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #9 — Potencias del número</h1>";
```

```html
<form method="post" action="">
  <fieldset ...>
    <legend>Ingrese un número (1 al 9)</legend>
    <label for="num">Número:</label>
    <input type="number" name="num" id="num" min="1" max="9" required>
    <button type="submit">Calcular</button>
  </fieldset>
</form>
```

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num = filter_var($_POST['num'] ?? '', FILTER_VALIDATE_INT);
    if ($num === false || $num < 1 || $num > 9) {
        echo "<p style='color:red'>Ingrese un número válido entre 1 y 9.</p>";
    } else {
        echo "<h2>Primeras 15 potencias del número {$num}</h2>";
        for ($i = 1; $i <= 15; $i++) {
            $resultado = pow($num, $i);
            echo "{$num} ^ {$i} = {$resultado}<br>";
        }
    }
}
require_once __DIR__ . '/../includes/navigation.php';
backLink('index.php');
```

* `require_once navigation.php`: redundante si ya se incluyó en `index.php`, pero no daña.

---

### p10.php — Ventas por vendedor y producto (matriz 5×4)

**Objetivo**: capturar vendedores (4) y notas de ventas (múltiples), acumular ventas por **producto (1..5)** y **vendedor (1..4)**, calcular totales por fila/columna y gran total.
**Estructuras**: inputs dinámicos, `preg_match` para nombres Unicode, matriz bidimensional, sumatorias.
**Validación**: enteros en rangos, montos float positivos, texto por regex.

```php
<?php
declare(strict_types=1);
echo "<h1>Problema #10 — Ventas por Vendedor y Producto (Arreglo Bidimensional)</h1>";
```

**Paso 1 — cuántas notas capturar**

```html
<form method="post" action="?p=10">
  <fieldset ...>
    <legend>Cantidad de notas de ventas del último mes</legend>
    <label for="cant">Número de notas (registros):</label>
    <input type="number" name="cant" id="cant" min="0" required>
    <button type="submit">Continuar</button>
  </fieldset>
</form>
```

**Paso 2 — formulario de vendedores e ingreso de notas**

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cant']) && !isset($_POST['notas'])) {
    $cant = filter_var($_POST['cant'], FILTER_VALIDATE_INT);
    if ($cant === false || $cant < 0) {
        echo "<p style='color:red'>Ingrese una cantidad válida (0 o más).</p>";
    } else {
        echo "<h2>Datos de los 4 vendedores</h2>";
        echo "<form method='post' action='?p=10'>";
        echo "<input type='hidden' name='cant' value='{$cant}'>";
```

* **Por qué**: flujo en dos etapas; se preserva `cant` con un `hidden`.

```php
        echo "<fieldset ...>";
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
```

* **Cómo**: índices 1..4, inputs con **pattern Unicode** (letras y guiones).
* **Para qué**: crear etiquetas amigables (`vendLabels`) con nombre+apellido más adelante.

```php
        echo "<h2>Ingrese las {$cant} notas</h2>";
        echo "<table ...>";
        echo "<tr> ... </tr>";
        for ($i = 1; $i <= $cant; $i++) {
            echo "<tr>
                    <td>{$i}</td>
                    <td><input type='number' name='notas[{$i}][vend]' min='1' max='4' required></td>
                    <td><input type='number' name='notas[{$i}][prod]' min='1' max='5' required></td>
                    <td><input type='number' name='notas[{$i}][monto]' step='any' min='0' required></td>
                  </tr>";
        }
        echo "</table><br>";
        echo "<button type='submit'>Procesar ventas</button>";
        echo "</form>";
    }
}
```

* **Por qué**: validar **desde el front** los rangos permite UX mejor, aunque **el back** vuelve a validar.

**Paso 3 — procesamiento y tabla resumen**

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notas'])) {
    $notas = $_POST['notas'] ?? [];
    $vendedores = $_POST['vendedores'] ?? [];
```

```php
    // Normalizar etiquetas de vendedores
    $vendLabels = [];
    for ($v = 1; $v <= 4; $v++) {
        $nombre   = trim((string)($vendedores[$v]['nombre'] ?? ''));
        $apellido = trim((string)($vendedores[$v]['apellido'] ?? ''));
        $okNombre   = (bool)preg_match('/^[\p{L} \-]+$/u', $nombre);
        $okApellido = (bool)preg_match('/^[\p{L} \-]+$/u', $apellido);
        $vendLabels[$v] = ($okNombre && $okApellido) ? ($nombre . ' ' . $apellido) : "Vendedor {$v}";
    }
```

* **Por qué**: si el nombre es inválido, usar un fallback seguro (“Vendedor N”).

```php
    // Matriz [producto 1..5][vendedor 1..4]
    $ventas = array_fill(1, 5, array_fill(1, 4, 0.0));
```

* **Cómo**: inicializa matriz con ceros en índices **1-based** para que coincida con inputs.

```php
    // Validación de notas
    $errores = [];
    foreach ($notas as $idx => $n) {
        $vendedor = filter_var($n['vend'] ?? null, FILTER_VALIDATE_INT);
        $producto = filter_var($n['prod'] ?? null, FILTER_VALIDATE_INT);
        $monto    = filter_var($n['monto'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($vendedor === false || $vendedor < 1 || $vendedor > 4) {
            $errores[] = "Registro #{$idx}: Vendedor debe estar entre 1 y 4."; continue;
        }
        if ($producto === false || $producto < 1 || $producto > 5) {
            $errores[] = "Registro #{$idx}: Producto debe estar entre 1 y 5."; continue;
        }
        if ($monto === false || $monto < 0) {
            $errores[] = "Registro #{$idx}: Monto debe ser un número positivo."; continue;
        }
        $ventas[$producto][$vendedor] += (float)$monto;
    }
```

* **Por qué**: nunca confiamos solo en la validación del front; el back **re-valida**.

```php
    if (!empty($errores)) {
        echo "<h2>Errores</h2><ul>";
        foreach ($errores as $e) {
            echo "<li>" . htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    }
```

```php
    $totCol = array_fill(1, 4, 0.0);
    $granTotal = 0.0;

    echo "<h2>Resumen de ventas (último mes)</h2>";
    echo "<table ...>";
    echo "<tr><th>Producto</th>";
    for ($vend = 1; $vend <= 4; $vend++) {
        $label = htmlspecialchars($vendLabels[$vend], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo "<th>{$label}</th>";
    }
    echo "<th>Total Producto</th></tr>";
```

* **Cómo**: prepara totales por columnas y el gran total.

```php
    for ($prod = 1; $prod <= 5; $prod++) {
        $totFila = 0.0;
        echo "<tr>";
        echo "<td>Producto {$prod}</td>";
        for ($vend = 1; $vend <= 4; $vend++) {
            $val = $ventas[$prod][$vend];
            $totFila += $val; $totCol[$vend] += $val;
            echo "<td style='text-align:right'>$" . number_format($val, 2) . "</td>";
        }
        $granTotal += $totFila;
        echo "<td style='text-align:right'><strong>$" . number_format($totFila, 2) . "</strong></td>";
        echo "</tr>";
    }
```

* **Para qué**: totales por **fila** (producto) y por **columna** (vendedor) en un solo recorrido.

```php
    echo "<tr>
            <td><strong>Total por vendedor</strong></td>";
    for ($vend = 1; $vend <= 4; $vend++) {
        echo "<td style='text-align:right'><strong>$" . number_format($totCol[$vend], 2) . "</strong></td>";
    }
    echo "<td style='text-align:right'><strong>$" . number_format($granTotal, 2) . "</strong></td>
          </tr>";
    echo "</table>";
}
backLink('index.php');
```

* Fila final de totales y botón de regreso.

---

## Pruebas manuales sugeridas

1. **p1**: introducir un valor no numérico o negativo para ver el mensaje de error; luego 5 decimales válidos.
2. **p2**: presionar el botón y verificar suma `500500`.
3. **p3**: `N=10` y comprobar que la lista termina en `40`.
4. **p4**: verificar que `sumaPares` y `sumaImpares` coincidan con fórmulas conocidas:

   * Pares 2..200: 2*(1+2+…+100)=2*(5050)=10100; Impares 1..199: 100²=10000 (verifica).
5. **p5**: ingresar edades con repeticiones para comprobar `array_count_values`.
6. **p6**: ingresar `100000` y comprobar `40% / 35% / 25%`.
7. **p7**: `N=3`, notas `5, 4, 6` para validar promedio `5.00` y desvío correcto.
8. **p8**: probar fechas límite (20/03, 21/03, 21/06, 22/06, 22/09, etc.); corregir rutas a `Verano.jpg` y `primavera.jpg`.
9. **p9**: número fuera de rango (0 o 10) para ver el error; `num=2` para ver potencias.
10. **p10**: nombres con caracteres inválidos (deberían caer al fallback), vendedor=5 (error), producto=6 (error), monto negativo (error), y un caso válido con varios registros.

---

## Checklist de evaluación del docente

* Estructuras:

  * `if/elseif/else` ✔
  * `switch/case` ✔ (`index.php`)
  * `for` ✔ (varios problemas)
  * `foreach` ✔ (p1, p5, p6, p7, p10)
  * `while` ◻ (opcional; sugerido agregar snippet en p2)
  * Arreglos ✔
  * Funciones ✔ (incluye closures y `backLink`)
  * Clases ✔ (`Utils`)
* Footer externo con **fecha del día** ✔ (`partials/footer.php`)
* Validación/sanitización:

  * `filter_var` ✔
  * `preg_match` ✔ (p10)
  * `htmlspecialchars` ✔
* Estilo **camelCase** ✔ (recomendación: unificar variables cortas como `$pres` a `$presupuestoTotal` si desean máxima consistencia).
* Imágenes p8: corregir **mayúsculas/extensión** para Linux (recomendado). ✔/◻

---

## Notas y mejoras futuras

* Añadir en `p2.php` un bloque visible con `while` para completar el set de estructuras.
* Unificar nombres de variables a camelCase completo (`$presupuestoTotal`) para estética y consistencia.
* Internacionalización: permitir `,` como separador decimal (configurar `locale` o reemplazar comas antes de validar).
* Tests automáticos (PHPUnit) para validar funciones de `Utils`.
* Separar CSS a un archivo `assets/styles.css` si el proyecto crece.


¿Quieres que convierta este README en una versión con **índice clicable** (Markdown TOC generado) y agregue un **anexo de “guion de exposición”** con frases exactas para cada diapositiva? Puedo extenderlo con esa sección si lo necesitas.
