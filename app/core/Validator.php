<?php
declare(strict_types=1);

class Validator
{
    private static function tieneRepeticionInvalida(string $texto): bool
    {
        // 1. Rechaza 3 o más letras iguales seguidas (ej. "Rojasss", "aaa")
        if (preg_match('/(\p{L})\1{2,}/iu', $texto)) {
            return true;
        }
        // 2. Rechaza doble "ss" al final de palabra (ej. "Rojass", "Casass")
        if (preg_match('/ss(?=\s|$)/iu', $texto)) {
            return true;
        }
        // 3. Rechaza dobles de letras que casi nunca se repiten en nombres/palabras en español.
        //    Se permiten ll, rr, cc, nn, ss intermedio, aa, ee, oo, ii, uu, dd, tt, mm, pp (ej. Leer, Emma, Pepper).
        if (preg_match('/([bfghjkqvwxyz])\1/iu', $texto)) {
            return true;
        }
        return false;
    }

    public static function validarNombres(string $texto): bool
    {
        $limpio = trim($texto);
        if (!preg_match('/^\p{L}{2,30}(?:\s+\p{L}{2,30}){0,2}$/u', $limpio)) {
            return false;
        }
        if (self::tieneRepeticionInvalida($limpio)) {
            return false;
        }
        return true;
    }

    public static function validarTextoSoloLetras(string $texto, int $min = 2, int $max = 100): bool
    {
        $limpio = trim($texto);
        if (!preg_match('/^[\p{L}\s]{' . $min . ',' . $max . '}$/u', $limpio)) {
            return false;
        }
        if (self::tieneRepeticionInvalida($limpio)) {
            return false;
        }
        return true;
    }

    public static function validarNombreProducto(string $texto): bool
    {
        $limpio = trim($texto);
        if (!preg_match('/^[\p{L}0-9\s\.\-\/\(\)\,\%\&\+]{2,150}$/u', $limpio)) {
            return false;
        }
        if (self::tieneRepeticionInvalida($limpio)) {
            return false;
        }
        return true;
    }

    public static function validarRazonSocial(string $texto): bool
    {
        $limpio = trim($texto);
        return (bool) preg_match('/^[\p{L}0-9\s\.\-&,]{2,150}$/u', $limpio);
    }

    public static function validarUsuario(string $usuario): bool
    {
        return (bool) preg_match('/^[a-zA-Z0-9_]{3,50}$/', trim($usuario));
    }

    public static function validarCorreo(string $correo): bool
    {
        $correo = trim($correo);
        return (bool) preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', $correo)
            && (bool) filter_var($correo, FILTER_VALIDATE_EMAIL);
    }

    public static function validarPassword(string $password): ?string
    {
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
            return 'La contraseña debe tener mínimo 8 caracteres, una mayúscula, una minúscula y un número.';
        }
        return null;
    }

    public static function validarNit(string $nit): bool
    {
        return (bool) preg_match('/^[0-9\-]{5,20}$/', trim($nit));
    }

    public static function validarTelefono(string $tel): bool
    {
        return (bool) preg_match('/^[0-9+\-\s]{6,20}$/', trim($tel));
    }

    public static function validarCodigo(string $codigo): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9\-_]{2,50}$/', trim($codigo));
    }

    public static function validarDecimalPositivo(string $valor, bool $permitirCero = false): bool
    {
        $v = trim($valor);
        if (!preg_match('/^\d+(\.\d{1,2})?$/', $v)) {
            return false;
        }
        return $permitirCero ? ((float) $v >= 0) : ((float) $v > 0);
    }

    public static function validarEnteroNoNegativo(string $valor): bool
    {
        return (bool) preg_match('/^\d{1,7}$/', trim($valor));
    }
}
