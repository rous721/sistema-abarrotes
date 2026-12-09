<?php
declare(strict_types=1);

class Producto
{
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function getAll(string $q = ''): array
    {
        $q = trim($q);
        $base = "SELECT p.*, c.nombre_categoria, pr.razon_social
                 FROM tbl_producto p
                 INNER JOIN tbl_categoria c ON p.id_categoria = c.id_categoria
                 INNER JOIN tbl_proveedor pr ON p.id_proveedor = pr.id_proveedor";
        if ($q === '') {
            return $this->db->query($base . " ORDER BY p.id_producto DESC")->fetchAll();
        }
        $stmt = $this->db->prepare($base . " WHERE p.codigo LIKE :q1 OR p.nombre_producto LIKE :q2 OR c.nombre_categoria LIKE :q3 OR pr.razon_social LIKE :q4 ORDER BY p.id_producto DESC");
        $like = "%$q%";
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM tbl_producto WHERE id_producto = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getDashboardStats(): array
    {
        $productos = $this->db->query("SELECT COUNT(*) AS total, COALESCE(SUM(precio_compra * stock), 0) AS valor_inventario, SUM(CASE WHEN stock <= stock_minimo AND estado = 1 THEN 1 ELSE 0 END) AS stock_bajo FROM tbl_producto WHERE estado = 1")->fetch();
        $categorias = $this->db->query("SELECT COUNT(*) FROM tbl_categoria WHERE estado = 1")->fetchColumn();
        $proveedores = $this->db->query("SELECT COUNT(*) FROM tbl_proveedor WHERE estado = 1")->fetchColumn();
        $alertas = $this->db->query(
            "SELECT p.*, c.nombre_categoria, pr.razon_social
             FROM tbl_producto p
             INNER JOIN tbl_categoria c ON p.id_categoria = c.id_categoria
             INNER JOIN tbl_proveedor pr ON p.id_proveedor = pr.id_proveedor
             WHERE p.estado = 1 AND p.stock <= p.stock_minimo
             ORDER BY p.stock ASC"
        )->fetchAll();

        return [
            'total_productos'   => (int) ($productos['total'] ?? 0),
            'valor_inventario'  => (float) ($productos['valor_inventario'] ?? 0),
            'total_stock_bajo'  => (int) ($productos['stock_bajo'] ?? 0),
            'total_categorias'  => (int) $categorias,
            'total_proveedores' => (int) $proveedores,
            'alertas_stock'     => $alertas,
        ];
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tbl_producto (id_categoria, id_proveedor, codigo, nombre_producto, descripcion, precio_compra, precio_venta, stock, stock_minimo, estado)
             VALUES (:cat, :prov, :cod, :nom, :des, :pc, :pv, :st, :sm, :est)"
        );
        return $stmt->execute([
            ':cat'  => (int) $d['id_categoria'],
            ':prov' => (int) $d['id_proveedor'],
            ':cod'  => trim($d['codigo']),
            ':nom'  => trim($d['nombre_producto']),
            ':des'  => trim($d['descripcion']),
            ':pc'   => (float) $d['precio_compra'],
            ':pv'   => (float) $d['precio_venta'],
            ':st'   => (int) $d['stock'],
            ':sm'   => (int) $d['stock_minimo'],
            ':est'  => (int) $d['estado'],
        ]);
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE tbl_producto
             SET id_categoria = :cat, id_proveedor = :prov, codigo = :cod, nombre_producto = :nom,
                 descripcion = :des, precio_compra = :pc, precio_venta = :pv, stock = :st,
                 stock_minimo = :sm, estado = :est, fecha_actualizacion = NOW()
             WHERE id_producto = :id"
        );
        return $stmt->execute([
            ':cat'  => (int) $d['id_categoria'],
            ':prov' => (int) $d['id_proveedor'],
            ':cod'  => trim($d['codigo']),
            ':nom'  => trim($d['nombre_producto']),
            ':des'  => trim($d['descripcion']),
            ':pc'   => (float) $d['precio_compra'],
            ':pv'   => (float) $d['precio_venta'],
            ':st'   => (int) $d['stock'],
            ':sm'   => (int) $d['stock_minimo'],
            ':est'  => (int) $d['estado'],
            ':id'   => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->db->prepare("DELETE FROM tbl_producto WHERE id_producto = :id")->execute([':id' => $id]);
    }
}
