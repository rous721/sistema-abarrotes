<?php
declare(strict_types=1);

class Proveedor
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function getAll(string $q = ''): array
    {
        $q = trim($q);
        if ($q === '') {
            return $this->db->query("SELECT * FROM tbl_proveedor ORDER BY id_proveedor DESC")->fetchAll();
        }
        $stmt = $this->db->prepare("SELECT * FROM tbl_proveedor WHERE razon_social LIKE :q1 OR nit LIKE :q2 OR telefono LIKE :q3 ORDER BY id_proveedor DESC");
        $like = "%$q%";
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);
        return $stmt->fetchAll();
    }

    public function getActivos(): array
    {
        return $this->db->query("SELECT * FROM tbl_proveedor WHERE estado = 1 ORDER BY razon_social ASC")->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM tbl_proveedor WHERE id_proveedor = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare("INSERT INTO tbl_proveedor (razon_social, nit, telefono, direccion, estado) VALUES (:rs, :nit, :tel, :dir, :est)");
        return $stmt->execute([
            ':rs'  => trim($d['razon_social']),
            ':nit' => trim($d['nit']),
            ':tel' => trim($d['telefono']),
            ':dir' => trim($d['direccion']),
            ':est' => (int) $d['estado'],
        ]);
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare("UPDATE tbl_proveedor SET razon_social = :rs, nit = :nit, telefono = :tel, direccion = :dir, estado = :est WHERE id_proveedor = :id");
        return $stmt->execute([
            ':rs'  => trim($d['razon_social']),
            ':nit' => trim($d['nit']),
            ':tel' => trim($d['telefono']),
            ':dir' => trim($d['direccion']),
            ':est' => (int) $d['estado'],
            ':id'  => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->db->prepare("DELETE FROM tbl_proveedor WHERE id_proveedor = :id")->execute([':id' => $id]);
    }
}
