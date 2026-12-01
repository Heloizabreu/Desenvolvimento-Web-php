<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController
{
    public function index(): void
    {
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status = ''): void
    {
        $status = urldecode($status);
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];

        header('Content-Type: application/json; charset=utf-8');

        if (!in_array($status, $statusPermitidos, true)) {
            http_response_code(400);
            echo json_encode([
                'erro' => 'Status inválido.',
                'status_permitidos' => $statusPermitidos
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        $chamadoModel = new Chamado();
        $chamados = $chamadoModel->listarPorStatus($status);

        echo json_encode($chamados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function criar(): void
    {
        echo "<h1>Formulário para novo chamado</h1>";
    }

    public function exibir(string $id = '0'): void
    {
        echo "<h2>Detalhes do chamado técnico #{$id}</h2>";
    }
}

