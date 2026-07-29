<?php
// ARQUIVO: editar-livro.php

// Inclui a conexão com o banco de dados (PDO)
include_once "config.php";

// =========================================================================
// 1. BUSCA DOS DADOS DO LIVRO
// =========================================================================

$id_livro = $_GET['id'] ?? null;
$dados = null;

if ($id_livro) {
    // Query com PDO Prepared Statement: Busca pelo livro
    $sql_busca = "SELECT * FROM livro WHERE id = :id";

    try {
        $stmt = $conn->prepare($sql_busca);
        $stmt->bindParam(':id', $id_livro, PDO::PARAM_INT);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$dados) {
            echo "<p class='alert alert-danger'>❌ Livro não encontrado ou ID inválido!</p>";
            return;
        }
    } catch (PDOException $e) {
        echo "<p class='alert alert-danger'>❌ Erro ao buscar dados: " . $e->getMessage() . "</p>";
        return;
    }
} else {
    echo "<p class='alert alert-warning'>⚠️ ID do livro não fornecido na URL.</p>";
    return;
}

?>

<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.9);">
    <h1>✏️ Editar Livro (ID: <?php echo $dados->id; ?>)</h1>
    <hr>

    <form action="?page=salvar-livro&acao=editar" method="POST">

        <input type="hidden" name="id" value="<?php echo $dados->id; ?>">

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" name="titulo" id="titulo" class="form-control" required value="<?php echo htmlspecialchars($dados->titulo); ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" name="isbn" id="isbn" class="form-control" value="<?php echo htmlspecialchars($dados->isbn); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="autor" class="form-label">Autor</label>
                <input type="text" name="autor" id="autor" class="form-control" required value="<?php echo htmlspecialchars($dados->autor); ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="editora" class="form-label">Editora</label>
                <input type="text" name="editora" id="editora" class="form-control" value="<?php echo htmlspecialchars($dados->editora); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="preco" class="form-label">Preço (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" class="form-control" required value="<?php echo $dados->preco; ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="estoque" class="form-label">Estoque Atual</label>
                <input type="number" name="estoque" id="estoque" class="form-control" required value="<?php echo $dados->estoque; ?>">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-warning w-100">Salvar Alterações do Livro</button>
        </div>
    </form>
</div>