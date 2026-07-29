<?php
// ARQUIVO: editar-funcionario.php

// Inclui a conexão com o banco de dados (PDO)
include_once "config.php";

// =========================================================================
// 1. BUSCA DOS DADOS DO FUNCIONÁRIO
// =========================================================================

$id_funcionario = $_GET['id'] ?? null;
$dados = null;

if ($id_funcionario) {
    // Query com PDO Prepared Statement: Inclui o campo 'cpf'
    $sql_busca = "SELECT id, nome, cargo, email, cpf, telefone FROM funcionario WHERE id = :id";

    try {
        $stmt = $conn->prepare($sql_busca);
        $stmt->bindParam(':id', $id_funcionario, PDO::PARAM_INT);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$dados) {
            echo "<p class='alert alert-danger'>❌ Funcionário não encontrado ou ID inválido!</p>";
            return;
        }
    } catch (PDOException $e) {
        echo "<p class='alert alert-danger'>❌ Erro ao buscar dados: " . $e->getMessage() . "</p>";
        return;
    }
} else {
    echo "<p class='alert alert-warning'>⚠️ ID do funcionário não fornecido na URL.</p>";
    return;
}

?>

<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.9);">
    <h1>✏️ Editar Funcionário (ID: <?php echo $dados->id; ?>)</h1>
    <hr>

    <form action="?page=salvar-funcionario&acao=editar" method="POST">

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
                <input type="text" name="cpf" id="cpf" class="form-control" value="<?php echo htmlspecialchars($dados->cpf); ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" name="telefone" id="telefone" class="form-control" value="<?php echo htmlspecialchars($dados->telefone); ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label for="cargo" class="form-label">Cargo</label>
                <select name="cargo" id="cargo" class="form-select" required>
                    <option value="Vendedor" <?php echo ($dados->cargo == 'Vendedor') ? 'selected' : ''; ?>>Vendedor</option>
                    <option value="Gerente de Finanças" <?php echo ($dados->cargo == 'Gerente de Finanças') ? 'selected' : ''; ?>>Gerente de Finanças</option>
                    <option value="Administrador" <?php echo ($dados->cargo == 'Administrador') ? 'selected' : ''; ?>>Administrador</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">Nova Senha (Deixe em branco para não alterar)</label>
            <input type="password" name="senha" id="senha" class="form-control" placeholder="Digite uma nova senha se quiser alterar">
            <small class="form-text text-muted">A senha atual não será exibida por segurança.</small>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-warning w-100">Salvar Alterações do Funcionário</button>
        </div>
    </form>
</div>