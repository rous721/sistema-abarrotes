<?php
declare(strict_types=1);

/**
 * Protección CSRF: un token por sesión que se envía en cada formulario POST
 * y se verifica en el router antes de ejecutar cualquier acción.
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(): bool
    {
        $enviado = $_POST['_csrf'] ?? '';
        $guardado = $_SESSION['csrf_token'] ?? '';
        return is_string($enviado) && is_string($guardado)
            && $guardado !== '' && hash_equals($guardado, $enviado);
    }
}

function csrf_field(): string
{
    return Csrf::field();
}

/**
 * JSON seguro para incrustar dentro de atributos HTML (onclick='fn(<?= json_attr($x) ?>)').
 * Escapa < > & ' " para que ningún dato rompa el atributo ni inyecte código.
 */
function json_attr($valor): string
{
    $json = json_encode(
        $valor,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE
    );
    return $json === false ? 'null' : $json;
}
