<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class MedicoModel
{
    public function __construct(private PDO $db)
    {
    }

    public function obtenerTodos(): array
    {
        $sql = 'SELECT m.id_medico, m.id_especialidad,
                       m.numero_colegiado AS colegiado,
                       m.nombres, m.apellidos, m.telefono, m.correo,
                       e.nombre AS especialidad
                FROM medicos m
                INNER JOIN especialidades e
                    ON e.id_especialidad = m.id_especialidad
                ORDER BY m.apellidos, m.nombres';

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorUsuario(int $idUsuario): ?array
    {
        $idMedico = $this->obtenerIdPorUsuario($idUsuario);
        if ($idMedico === null) {
            return null;
        }

        $stmt = $this->db->prepare(
            'SELECT m.id_medico, m.id_especialidad,
                    m.numero_colegiado AS colegiado,
                    m.nombres, m.apellidos, m.telefono, m.correo,
                    e.nombre AS especialidad
             FROM medicos m
             INNER JOIN especialidades e ON e.id_especialidad = m.id_especialidad
             WHERE m.id_medico = ?
             LIMIT 1'
        );
        $stmt->execute([$idMedico]);
        $medico = $stmt->fetch(PDO::FETCH_ASSOC);

        return $medico === false ? null : $medico;
    }

    public function obtenerIdPorUsuario(int $idUsuario): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT m.id_medico
             FROM medicos m
             INNER JOIN usuarios u ON u.id_usuario = ?
             WHERE m.id_usuario = u.id_usuario
                OR (
                    m.id_usuario IS NULL
                    AND m.correo IS NOT NULL
                    AND LOWER(TRIM(m.correo)) = LOWER(TRIM(u.correo))
                )
             LIMIT 2'
        );
        $stmt->execute([$idUsuario]);
        $medicos = $stmt->fetchAll(PDO::FETCH_COLUMN);

        return count($medicos) === 1 ? (int) $medicos[0] : null;
    }

    public function existe(int $idMedico): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM medicos WHERE id_medico = :id LIMIT 1'
        );
        $stmt->execute([':id' => $idMedico]);

        return $stmt->fetchColumn() !== false;
    }

    public function existeEspecialidad(int $idEspecialidad): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM especialidades WHERE id_especialidad = :id LIMIT 1'
        );
        $stmt->execute([':id' => $idEspecialidad]);

        return $stmt->fetchColumn() !== false;
    }

    public function existeColegiado(string $colegiado, ?int $idExcluir = null): bool
    {
        if ($colegiado === '') {
            return false;
        }

        $sql = 'SELECT 1 FROM medicos WHERE numero_colegiado = :colegiado';
        $params = [':colegiado' => $colegiado];

        if ($idExcluir !== null) {
            $sql .= ' AND id_medico <> :id';
            $params[':id'] = $idExcluir;
        }

        $sql .= ' LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    }

    public function crear(array $datos): int
    {
        $sql = 'INSERT INTO medicos
                    (id_especialidad, numero_colegiado, nombres, apellidos, telefono, correo)
                VALUES
                    (:id_especialidad, :colegiado, :nombres, :apellidos, :telefono, :correo)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($datos);

        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $idMedico, array $datos): bool
    {
        $sql = 'UPDATE medicos
                SET id_especialidad = :id_especialidad,
                    numero_colegiado = :colegiado,
                    nombres = :nombres,
                    apellidos = :apellidos,
                    telefono = :telefono,
                    correo = :correo
                WHERE id_medico = :id_medico';

        $datos[':id_medico'] = $idMedico;
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($datos);
    }

    public function eliminar(int $idMedico): bool
    {
        $version = (string) $this->db->getAttribute(PDO::ATTR_SERVER_VERSION);
        if (stripos($version, 'TiDB') !== false) {
            $this->db->exec("SET SESSION tidb_txn_mode = 'pessimistic'");
        }
        $this->db->beginTransaction();

        try {
            $medico = $this->db->prepare('SELECT id_medico FROM medicos WHERE id_medico = ? FOR UPDATE');
            $medico->execute([$idMedico]);
            if ($medico->fetchColumn() === false) {
                $this->db->commit();
                return false;
            }

            $citas = $this->db->prepare('SELECT estado FROM citas WHERE id_medico = ? FOR UPDATE');
            $citas->execute([$idMedico]);
            foreach ($citas->fetchAll(PDO::FETCH_COLUMN) as $estado) {
                if ($estado !== 'Atendida') {
                    throw new DomainException(
                        'No se puede eliminar el médico porque tiene citas que no están atendidas.'
                    );
                }
            }

            $operaciones = [
                'DELETE FROM pagos
                 WHERE id_factura IN (
                     SELECT f.id_factura
                     FROM facturas f
                     INNER JOIN citas c ON c.id_cita = f.id_cita
                     WHERE c.id_medico = ?
                 )',
                'DELETE FROM facturas
                 WHERE id_cita IN (SELECT id_cita FROM citas WHERE id_medico = ?)',
                'DELETE FROM consultas
                 WHERE id_cita IN (SELECT id_cita FROM citas WHERE id_medico = ?)',
                'DELETE FROM bitacora_citas
                 WHERE id_cita IN (SELECT id_cita FROM citas WHERE id_medico = ?)',
                'DELETE FROM citas WHERE id_medico = ?',
                'DELETE FROM horarios WHERE id_medico = ?',
                'DELETE FROM medicos WHERE id_medico = ?',
            ];
            foreach ($operaciones as $sql) {
                $eliminar = $this->db->prepare($sql);
                $eliminar->execute([$idMedico]);
            }

            $eliminado = $eliminar->rowCount() > 0;
            $this->db->commit();
            return $eliminado;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }
}
