<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/Utils.php';
require_once __DIR__ . '/includes/navigation.php';

$p = filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT);
$title = $p ? "Mini Proyecto PHP — Problema #{$p}" : "Mini Proyecto PHP — Menú Principal"; // operador ternario
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
      margin: 0;
      background-color: #ffffff;
    }

    header {
      background-color: #0a1f44; /* azul oscuro */
      color: white;
      text-align: center;
      padding: 1.2rem 0;
    }

    h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    main {
      padding: 2rem;
      background-color: #ffffff;
      min-height: 70vh;
    }

    .menu {
      display: grid;
      gap: 1rem;
      max-width: 650px;
      margin: 0 auto;
    }

    /* Tarjeta base */
    .card {
      border-radius: 10px;
      padding: 1rem;
      text-align: center;
      font-weight: bold;
      transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
      cursor: pointer;
      text-decoration: none;
      color: white;
      display: block;
    }

    .card:hover {
      transform: scale(1.03);
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
      filter: brightness(1.15);
    }

    /* Tonos intercalados: azules y morados */
    .p1  { background-color: #0a1f44; }  /* Azul marino */
    .p2  { background-color: #4b0082; }  /* Índigo profundo */
    .p3  { background-color: #1d5c96; }  /* Azul medio */
    .p4  { background-color: #6f42c1; }  /* Púrpura */
    .p5  { background-color: #287bb5; }  /* Azul brillante */
    .p6  { background-color: #8b5cf6; }  /* Morado violeta */
    .p7  { background-color: #2f9ed8; }  /* Azul claro */
    .p8  { background-color: #a56efc; }  /* Lila */
    .p9  { background-color: #3cb0e6; }  /* Celeste */
    .p10 { background-color: #c19ffb; color:#111; } /* Lavanda, texto oscuro */

    footer {
      background-color: #0a1f44; /* mismo color que header */
      color: white;
      text-align: center;
      padding: 1rem 0;
      margin-top: 2rem;
    }

    /* Diseño responsivo: 2 columnas en pantallas grandes */
    @media (min-width: 600px) {
      .menu {
        grid-template-columns: repeat(2, 1fr);
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Mini Proyecto PHP — Menú Principal</h1>
</header>

<main>
<?php
switch ($p) {
  case 1: require __DIR__ . '/problems/p1.php'; break;
  case 2: require __DIR__ . '/problems/p2.php'; break;
  case 3: require __DIR__ . '/problems/p3.php'; break;
  case 4: require __DIR__ . '/problems/p4.php'; break;
  case 5: require __DIR__ . '/problems/p5.php'; break;
  case 6: require __DIR__ . '/problems/p6.php'; break;
  case 7: require __DIR__ . '/problems/p7.php'; break;
  case 8: require __DIR__ . '/problems/p8.php'; break;
  case 9: require __DIR__ . '/problems/p9.php'; break;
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
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
