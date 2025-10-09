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
