<?php
declare(strict_types=1);

/**
 * Límite de intentos de login (fuerza bruta), guardado en la tabla tbl_login_intento.
 * - 5 fallos por usuario+IP en 15 minutos, o 20 fallos por IP en 15 minutos => bloqueo temporal.
 * Si la tabla aún no existe (no se ejecutó database/agregar_seguridad.sql) no rompe el login:
 * deja un aviso en el log de errores y no aplica el límite.
 */
final class LoginThrottle
{
    private const MAX_POR_USUARIO = 5;
    private const MAX_POR_IP      = 20;
    private const VENTANA_MIN     = 15;

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private static function ip(): string
    {
        // Solo REMOTE_ADDR: X-Forwarded-For lo puede falsear cualquiera.
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
    }

    private static function normalizar(string $identificador): string
    {
        return mb_substr(mb_strtolower(trim($identificador)), 0, 100);
    }

    public function bloqueado(string $identificador): bool
    {
        try {
            $sql = sprintf(
                "SELECT COALESCE(SUM(identificador = :i), 0) AS por_usuario, COUNT(*) AS por_ip
                 FROM tbl_login_intento
                 WHERE ip = :ip AND fecha > (NOW() - INTERVAL %d MINUTE)",
                self::VENTANA_MIN
            );
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':i' => self::normalizar($identificador), ':ip' => self::ip()]);
            $fila = $stmt->fetch();
            return (int) ($fila['por_usuario'] ?? 0) >= self::MAX_POR_USUARIO
                || (int) ($fila['por_ip'] ?? 0) >= self::MAX_POR_IP;
        } catch (PDOException $e) {
            error_log('[sistema_abarrotes] LoginThrottle::bloqueado: ' . $e->getMessage());
            return false;
        }
    }

    public function registrarFallo(string $identificador): void
    {
        try {
            $this->db->prepare("INSERT INTO tbl_login_intento (identificador, ip) VALUES (:i, :ip)")
                     ->execute([':i' => self::normalizar($identificador), ':ip' => self::ip()]);
            $this->db->exec("DELETE FROM tbl_login_intento WHERE fecha < (NOW() - INTERVAL 1 DAY)");
        } catch (PDOException $e) {
            error_log('[sistema_abarrotes] LoginThrottle::registrarFallo: ' . $e->getMessage());
        }
    }

    public function limpiar(string $identificador): void
    {
        try {
            $this->db->prepare("DELETE FROM tbl_login_intento WHERE identificador = :i AND ip = :ip")
                     ->execute([':i' => self::normalizar($identificador), ':ip' => self::ip()]);
        } catch (PDOException $e) {
            error_log('[sistema_abarrotes] LoginThrottle::limpiar: ' . $e->getMessage());
        }
    }
}
