<?php
declare(strict_types=1);

class Categoria
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function getAll(string $q = ''): array
    {
        $q = trim($q);
        if ($q === '') {
            return $this->db->query("SELECT * FROM tbl_categoria ORDER BY id_categoria DESC")->fetchAll();
        }
        $stmt = $this->db->prepare("SELECT * FROM tbl_categoria WHERE nombre_categoria LIKE :q1 OR descripcion LIKE :q2 ORDER BY id_categoria DESC");
        $like = "%$q%";
        $stmt->execute([':q1' => $like, ':q2' => $like]);
        return $stmt->fetchAll();
    }

    public function getActivas(): array
    {
        return $this->db->query("SELECT * FROM tbl_categoria WHERE estado = 1 ORDER BY nombre_categoria ASC")->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM tbl_categoria WHERE id_categoria = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $nombre, string $descripcion, int $estado): bool
    {
        $stmt = $this->db->prepare("INSERT INTO tbl_categoria (nombre_categoria, descripcion, estado) VALUES (:n, :d, :e)");
        return $stmt->execute([':n' => trim($nombre), ':d' => trim($descripcion), ':e' => $estado]);
    }

    public function update(int $id, string $nombre, string $descripcion, int $estado): bool
    {
        $stmt = $this->db->prepare("UPDATE tbl_categoria SET nombre_categoria = :n, descripcion = :d, estado = :e WHERE id_categoria = :id");
        return $stmt->execute([':n' => trim($nombre), ':d' => trim($descripcion), ':e' => $estado, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        return $this->db->prepare("DELETE FROM tbl_categoria WHERE id_categoria = :id")->execute([':id' => $id]);
    }
}
