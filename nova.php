<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
require 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST["titulo"];
    $descricao = $_POST["descricao"];

    // Correção: a query exigia 3 colunas para os 3 parâmetros repassados
    $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (?, ?, ?)");
    $stmt->execute([$titulo, $descricao, $_SESSION["usuario_id"]]);
    
    header("Location: index.php");
    exit;
}

require 'header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <h4 class="card-title mb-4">Adicionar Nova Tarefa</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Título (obrigatório)</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Salvar Tarefa</button>
                    <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>