<?php

class PacienteDAO
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Cuenta el total de pacientes registrados.
     */
    public function contarTotal(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM pacientes")->fetchColumn();
    }

    /**
     * Devuelve una "página" de pacientes ordenados del más reciente al más antiguo.
     */
    public function listarPaginado(int $pagina, int $porPagina = 5): array
    {
        $pagina = max(1, $pagina);
        $offset = ($pagina - 1) * $porPagina;

        $stmt = $this->pdo->prepare(
            "SELECT * FROM pacientes ORDER BY id DESC LIMIT :limite OFFSET :offset"
        );
        $stmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pacientes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function crear(array $datos): bool
    {
        $sql = "INSERT INTO pacientes
                    (nombre_mascota, especie, raza, peso, nombre_propietario, dni_propietario, observaciones)
                VALUES
                    (:nombre_mascota, :especie, :raza, :peso, :nombre_propietario, :dni_propietario, :observaciones)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos);
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = "UPDATE pacientes SET
                    nombre_mascota      = :nombre_mascota,
                    especie             = :especie,
                    raza                = :raza,
                    peso                = :peso,
                    nombre_propietario  = :nombre_propietario,
                    dni_propietario     = :dni_propietario,
                    observaciones       = :observaciones
                WHERE id = :id";

        $datos[':id'] = $id;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($datos);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM pacientes WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
