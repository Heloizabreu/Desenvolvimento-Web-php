<<?php 

// Removed duplicate namespace declaration

use App\Models\Chamado;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        $this->chamadoModel = new Chamado();
    }

    public function index(): void
    {
        $this->apiListar();
    }

    public function filtrar(string $status = ''): void
    {
        $status = urldecode($status);
        $permitidos = ['Aberto', 'Em Andamento', 'Concluido'];

        if (!in_array($status, $permitidos, true)) {
            $this->jsonResponse(['erro' => 'Status inválido.'], 400);
        }

        $this->jsonResponse($this->chamadoModel->listarPorStatus($status));
    }

    public function criar(): void
    {
        echo "<h1>Formulário para novo chamado</h1>";
    }

    public function exibir(string $id = '0'): void
    {
        echo "<h2>Detalhes do chamado #{$id}</h2>";
    }

    public function editar(string $id = '0'): void
    {
        $id = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($id);

        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $this->render('chamados/editar', compact('chamado'));
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $chamado = $this->chamadoModel->buscarPorId($id);

        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $prioridade = trim($_POST['prioridade'] ?? '');
        $status = trim($_POST['status'] ?? '');

        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        $prioridades = ['Baixa', 'Media', 'Alta'];

        if (strlen($titulo) < 5 || strlen($titulo) > 120 ||
            strlen($descricao) < 10 ||
            !in_array($prioridade, $prioridades, true) ||
            !in_array($status, $statusPermitidos, true)) {

            $_SESSION['flash_mensagem'] = 'Dados inválidos.';
            $this->redirect("?url=chamado/editar/{$id}");
        }

        if ($chamado['status'] === 'Concluido' &&
            $chamado['prioridade'] !== $prioridade) {
            $_SESSION['flash_mensagem'] = 'Não é permitido alterar a prioridade de chamados concluídos.';
            $this->redirect('?url=chamado/index');
        }

        $this->chamadoModel->atualizar(
            $id, $titulo, $descricao, $prioridade,
            $status, $chamado['tecnico_id']
        );

        $_SESSION['flash_mensagem'] = 'Chamado atualizado com sucesso!';
        $this->redirect('?url=chamado/index');
    }

    public function excluir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $chamado = $this->chamadoModel->buscarPorId($id);

        if (!$chamado || $chamado['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado ou concluído.';
            $this->redirect('?url=chamado/index');
        }

        $this->chamadoModel->excluir($id);

        $_SESSION['flash_mensagem'] = 'Chamado excluído com sucesso.';
        $this->redirect('?url=chamado/index');
    }

    public function apiListar(): void
    {
        $this->jsonResponse($this->chamadoModel->listarTodos());
    }
}
?>