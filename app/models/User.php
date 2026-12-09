<?php
declare(strict_types=1);

class User
{
    // Columnas seguras para listados y sesión: nunca incluye password_hash.
    private const COLS = 'u.id_usuario, u.id_rol, u.nombres, u.apellido_paterno, u.apellido_materno,
                          u.usuario, u.correo, u.estado, u.ultimo_acceso, u.fecha_actualizacion';

    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function verifyCredentials(string $identificador, string $password): ?array
    {
        $sql = "SELECT u.*, r.nombre_rol
                FROM tbl_usuario u
                INNER JOIN tbl_rol r ON u.id_rol = r.id_rol
                WHERE u.correo = :c OR u.usuario = :u
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $val = trim($identificador);
        $stmt->execute([':c' => $val, ':u' => $val]);
        $user = $stmt->fetch();

        if (!$user || (int) $user['estado'] !== 1 || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        $this->db->prepare("UPDATE tbl_usuario SET ultimo_acceso = NOW() WHERE id_usuario = :id")
                 ->execute([':id' => $user['id_usuario']]);
        unset($user['password_hash']);
        return $user;
    }

    public function getAll(string $q = ''): array
    {
        $q = trim($q);
        if ($q === '') {
            return $this->db->query(
                "SELECT " . self::COLS . ", r.nombre_rol FROM tbl_usuario u INNER JOIN tbl_rol r ON u.id_rol = r.id_rol ORDER BY u.id_usuario DESC"
            )->fetchAll();
        }
        $stmt = $this->db->prepare(
            "SELECT " . self::COLS . ", r.nombre_rol FROM tbl_usuario u INNER JOIN tbl_rol r ON u.id_rol = r.id_rol
             WHERE CONCAT_WS(' ', u.nombres, u.apellido_paterno, u.apellido_materno) LIKE :q1 OR u.usuario LIKE :q2 OR u.correo LIKE :q3 OR r.nombre_rol LIKE :q4
             ORDER BY u.id_usuario DESC"
        );
        $like = "%$q%";
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT " . self::COLS . ", r.nombre_rol FROM tbl_usuario u INNER JOIN tbl_rol r ON u.id_rol = r.id_rol WHERE u.id_usuario = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Usuario vigente para refrescar la sesión: solo si existe y sigue activo. */
    public function findActiveById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT " . self::COLS . ", r.nombre_rol FROM tbl_usuario u INNER JOIN tbl_rol r ON u.id_rol = r.id_rol WHERE u.id_usuario = :id AND u.estado = 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getRoles(): array
    {
        return $this->db->query("SELECT * FROM tbl_rol WHERE estado = 1 ORDER BY id_rol ASC")->fetchAll();
    }

    public function existsDuplicate(string $correo, string $usuario, ?int $excludeId = null): ?string
    {
        $s1 = $this->db->prepare("SELECT 1 FROM tbl_usuario WHERE correo = :c" . ($excludeId ? " AND id_usuario != :id" : "") . " LIMIT 1");
        $p1 = [':c' => trim($correo)];
        if ($excludeId) $p1[':id'] = $excludeId;
        $s1->execute($p1);
        if ($s1->fetchColumn()) return 'Ese correo ya está registrado.';

        $s2 = $this->db->prepare("SELECT 1 FROM tbl_usuario WHERE usuario = :u" . ($excludeId ? " AND id_usuario != :id" : "") . " LIMIT 1");
        $p2 = [':u' => trim($usuario)];
        if ($excludeId) $p2[':id'] = $excludeId;
        $s2->execute($p2);
        if ($s2->fetchColumn()) return 'Ese nombre de usuario ya está en uso.';

        return null;
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tbl_usuario (id_rol, nombres, apellido_paterno, apellido_materno, usuario, correo, password_hash, estado)
             VALUES (:rol, :nom, :app, :apm, :usu, :cor, :hash, :est)"
        );
        return $stmt->execute([
            ':rol'  => (int) $d['id_rol'],
            ':nom'  => trim($d['nombres']),
            ':app'  => trim($d['apellido_paterno']),
            ':apm'  => trim($d['apellido_materno']),
            ':usu'  => trim($d['usuario']),
            ':cor'  => trim($d['correo']),
            ':hash' => password_hash($d['password'], PASSWORD_DEFAULT),
            ':est'  => (int) $d['estado'],
        ]);
    }

    public function update(int $id, array $d): bool
    {
        $sql = "UPDATE tbl_usuario SET id_rol = :rol, nombres = :nom, apellido_paterno = :app, apellido_materno = :apm, usuario = :usu, correo = :cor, estado = :est";
        $params = [
            ':rol' => (int) $d['id_rol'],
            ':nom' => trim($d['nombres']),
            ':app' => trim($d['apellido_paterno']),
            ':apm' => trim($d['apellido_materno']),
            ':usu' => trim($d['usuario']),
            ':cor' => trim($d['correo']),
            ':est' => (int) $d['estado'],
            ':id'  => $id,
        ];
        if (!empty($d['password'])) {
            $sql .= ", password_hash = :hash";
            $params[':hash'] = password_hash($d['password'], PASSWORD_DEFAULT);
        }
        $sql .= ", fecha_actualizacion = NOW() WHERE id_usuario = :id";
        return $this->db->prepare($sql)->execute($params);
    }

    public function delete(int $id): bool
    {
        return $this->db->prepare("DELETE FROM tbl_usuario WHERE id_usuario = :id")->execute([':id' => $id]);
    }
}
