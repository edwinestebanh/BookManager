<?php

class Tienda
{
    private PDO $db;
    private string $id_tienda;
    private string $nombre_tienda;
    private string $direcc_tienda;
    private string $ciudad;
    private string $estado;
    private string $pais;
    private string $cod_postal;
    private string $terminos;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function cargarDatos(array $datos): array
    {
        $this->nombre_tienda = trim($datos['nombre_tienda']);
        $this->direcc_tienda = trim($datos['direcc_tienda']);
        $this->ciudad = trim($datos['ciudad']);
        $this->estado = trim($datos['estado']);
        $this->pais = trim($datos['pais']);
        $this->cod_postal = trim($datos['cod_postal']);
        $this->terminos = trim($datos['terminos']);

        return [
            $this->nombre_tienda,
            $this->direcc_tienda,
            $this->ciudad,
            $this->estado,
            $this->pais,
            $this->cod_postal,
            $this->terminos
        ];
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas ORDER BY id_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $this->id_tienda = trim($datos['id_tienda']);
        $valores = $this->cargarDatos($datos);

        $stmt = $this->db->prepare("INSERT INTO tiendas
            (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        return $stmt->execute(array_merge([$this->id_tienda], $valores));
    }

    public function update(string $id, array $datos): bool
    {
        $valores = $this->cargarDatos($datos);

        $stmt = $this->db->prepare("UPDATE tiendas SET
            nombre_tienda = ?, direcc_tienda = ?, ciudad = ?,
            estado = ?, pais = ?, cod_postal = ?, terminos = ?
            WHERE id_tienda = ?");

        return $stmt->execute(array_merge($valores, [$id]));
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = ?");
        return $stmt->execute([$id]);
    }
}
