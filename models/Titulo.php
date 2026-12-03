<?php

class Titulo
{
    private PDO $db;
    private string $id_titulo;
    private string $titulo;
    private string $tipo;
    private string $id_pub;
    private ?string $precio;
    private ?string $avance;
    private ?string $total_ventas;
    private string $notas;
    private string $fecha_pub;
    private string $contrato;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function cargarDatos(array $datos): array
    {
        $this->titulo = trim($datos['titulo']);
        $this->tipo = trim($datos['tipo']);
        $this->id_pub = $datos['id_pub'];
        $this->precio = $datos['precio'] === '' ? null : $datos['precio'];
        $this->avance = $datos['avance'] === '' ? null : $datos['avance'];
        $this->total_ventas = $datos['total_ventas'] === '' ? null : $datos['total_ventas'];
        $this->notas = trim($datos['notas']);
        $this->fecha_pub = str_replace('T', ' ', $datos['fecha_pub']);
        $this->contrato = $datos['contrato'];

        return [
            $this->titulo,
            $this->tipo,
            $this->id_pub,
            $this->precio,
            $this->avance,
            $this->total_ventas,
            $this->notas,
            $this->fecha_pub,
            $this->contrato
        ];
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT t.*, p.nombre_pub
            FROM titulos t
            LEFT JOIN publicadores p ON t.id_pub = p.id_pub
            ORDER BY t.id_titulo");

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM publicadores ORDER BY nombre_pub");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $datos): bool
    {
        $this->id_titulo = trim($datos['id_titulo']);
        $valores = $this->cargarDatos($datos);

        $stmt = $this->db->prepare("INSERT INTO titulos
            (id_titulo, titulo, tipo, id_pub, precio, avance,
            total_ventas, notas, fecha_pub, contrato)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        return $stmt->execute(array_merge([$this->id_titulo], $valores));
    }

    public function update(string $id, array $datos): bool
    {
        $valores = $this->cargarDatos($datos);

        $stmt = $this->db->prepare("UPDATE titulos SET
            titulo = ?, tipo = ?, id_pub = ?, precio = ?,
            avance = ?, total_ventas = ?, notas = ?,
            fecha_pub = ?, contrato = ? WHERE id_titulo = ?");

        return $stmt->execute(array_merge($valores, [$id]));
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = ?");
        return $stmt->execute([$id]);
    }
}
