<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    public function listarAtivos(): array
    {
        $sql = "SELECT id, nome, especialidade, ativo, criado_em
                FROM {$this->tabela}
                WHERE ativo = 1
                ORDER BY nome ASC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function criar(string $nome, string $especialidade): bool
    {
        $sql = "INSERT INTO {$this->tabela} (nome, especialidade, ativo)
                VALUES (:nome, :especialidade, 1)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }
}