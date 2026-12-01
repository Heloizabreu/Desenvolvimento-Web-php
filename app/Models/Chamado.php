<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Chamado extends BaseModel
{
    protected string $tabela = 'chamados';

    public function listarTodos(): array
    {
        $sql = "SELECT c.id,
                       c.titulo,
                       c.descricao,
                       c.prioridade,
                       c.status,
                       c.tecnico_id,
                       t.nome AS tecnico_nome,
                       c.criado_em
                FROM {$this->tabela} c
                LEFT JOIN tecnicos t ON t.id = c.tecnico_id
                ORDER BY c.id DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function listarPorStatus(string $status): array
    {
        $sql = "SELECT id, titulo, descricao, prioridade, status, tecnico_id, criado_em
                FROM {$this->tabela}
                WHERE status = :status
                ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function criar(
        string $titulo,
        string $descricao,
        string $prioridade = 'Media',
        ?int $tecnicoId = null
    ): bool {
        $sql = "INSERT INTO {$this->tabela} (titulo, descricao, prioridade, tecnico_id)
                VALUES (:titulo, :descricao, :prioridade, :tecnico_id)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);

        if ($tecnicoId === null) {
            $stmt->bindValue(':tecnico_id', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':tecnico_id', $tecnicoId, PDO::PARAM_INT);
        }

        return $stmt->execute();
    }

    public function atualizar(
        int $id,
        string $titulo,
        string $descricao,
        string $prioridade,
        string $status,
        ?int $tecnicoId = null
    ): bool {
        $sql = "UPDATE {$this->tabela}
                SET titulo = :titulo,
                    descricao = :descricao,
                    prioridade = :prioridade,
                    status = :status,
                    tecnico_id = :tecnico_id
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);

        if ($tecnicoId === null) {
            $stmt->bindValue(':tecnico_id', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':tecnico_id', $tecnicoId, PDO::PARAM_INT);
        }

        return $stmt->execute();
    }
}