<?php
declare(strict_types=1);

final class Utils
{
    /** Sanitiza cadenas para evitar XSS */
    public static function sanitize(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Valida por regex: devuelve true si hace match */
    public static function matches(string $pattern, string $value): bool
    {
        return preg_match($pattern, $value) === 1;
    }

    /** Valida email con filter_var */
    public static function isEmail(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    /** Valida entero en rango [min, max] */
    public static function intInRange(mixed $value, int $min, int $max): bool
    {
        $int = filter_var($value, FILTER_VALIDATE_INT);
        return $int !== false && $int >= $min && $int <= $max;
    }

    /** Valida float */
    public static function isFloat(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_FLOAT) !== false;
    }

    /** NVL estilo PHP: si $var no está definida o vacía, retorna $default */
    public static function nvl(mixed $var, mixed $default = ''): mixed
    {
        return isset($var) && $var !== '' ? $var : $default;
    }

    /** Valida que un valor esté en una lista permitida (idéntico/estricto) */
    public static function validarEnLista(mixed $valor, array $listaPermitida): bool
    {
        return in_array($valor, $listaPermitida, true);
    }
}
