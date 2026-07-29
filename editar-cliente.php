<?php
// ARQUIVO: editar-cliente.php

// Inclui a conexão com o banco de dados (PDO)
include_once "config.php";

// =========================================================================
// 1. BUSCA DOS DADOS DO CLIENTE
// =========================================================================

$id_cliente = $_GET['id'] ?? null;
$dados = null;

if ($id_cliente) {
    // 🚨 LINHA CRÍTICA CORRIGIDA: Inclui explicitamente CPF, ENDERECO, CIDADE, ESTADO na busca
    $sql_busca = "SELECT id, nome, cpf, telefone, email, endereco, cidade, estado 
                  FROM cliente 
                  WHERE id = :id";

    try {
        $stmt = $conn->prepare($sql_busca);
        $stmt->bindParam(':id', $id_cliente, PDO::PARAM_INT);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$dados) {
            echo "<p class='alert alert-danger'>❌ Cliente não encontrado ou ID inválido!</p>";
            return;
        }
    } catch (PDOException $e) {
        // Se a coluna ainda não existe no banco, este erro aparece.
        echo "<p class='alert alert-danger'>❌ Erro ao buscar dados: " . $e->getMessage() . "</p>";
        return;
    }
} else {
    echo "<p class='alert alert-warning'>⚠️ ID do cliente não fornecido na URL.</p>";
    return;
}

?>

<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.9);">
    <h1>✏️ Editar Cliente (ID: <?php echo $dados->id; ?>)</h1>
    <hr>

    <form action="?page=salvar-cliente&acao=editar" method="POST">

        <input type="hidden" name="id" value="<?php echo $dados->id; ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nome" class="form-label">Nome Completo</label>
                <input type="text" name="nome" id="nome" class="form-control" required value="<?php echo htmlspecialchars($dados->nome); ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" required value="<?php echo htmlspecialchars($dados->email); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="cpf" class="form-label">CPF</label>
                <input type="text" name="cpf" id="cpf" class="form-control" value="<?php echo htmlspecialchars($dados->cpf ?? ''); ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" name="telefone" id="telefone" class="form-control" value="<?php echo htmlspecialchars($dados->telefone); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="endereco" class="form-label">Endereço</label>
                <input type="text" name="endereco" id="endereco" class="form-control" value="<?php echo htmlspecialchars($dados->endereco ?? ''); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="cidade" class="form-label">Cidade</label>
                <input type="text" name="cidade" id="cidade" class="form-control" value="<?php echo htmlspecialchars($dados->cidade ?? ''); ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label for="estado" class="form-label">Estado (UF)</label>
                <input type="text" name="estado" id="estado" class="form-control" maxlength="2" value="<?php echo htmlspecialchars($dados->estado ?? ''); ?>">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-warning w-100">Salvar Alterações do Cliente</button>
        </div>
    </form>
</div>