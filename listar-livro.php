<?php
// ARQUIVO: listar-livro.php

// Inclui a conexão com o banco de dados
include('config.php');

// Inicializa variáveis para evitar o "Undefined variable" warning
$qtd = 0;
$stmt = null;

// Query SQL para selecionar os campos da tabela livro
$sql = "SELECT id, titulo, autor, editora, isbn, preco, estoque 
        FROM livro 
        ORDER BY titulo ASC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $qtd = $stmt->rowCount(); // Conta quantos registros foram encontrados

} catch (PDOException $e) {
    echo "<p class='alert alert-danger'>❌ Erro ao buscar dados dos livros: " . $e->getMessage() . "</p>";
    $qtd = 0;
}
?>

<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.9);">

    <h2>📚 Listar Livros</h2>
    <hr>

    <h5 class="mb-3">Encontrados: <?php echo $qtd; ?> registros</h5>

    <div class="mb-4">
        <a href="?page=cadastrar-livro" class="btn btn-success">
            + Cadastrar Novo Livro
        </a>
    </div>

    <?php if ($qtd > 0 && $stmt): // Verifica se há registros e se o statement existe 
    ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editora</th>
                        <th>ISBN</th>
                        <th>Preço (R$)</th>
                        <th>Estoque</th>
                        <th style="width: 150px;">Ações</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    // Loop para exibir os dados
                    while ($livro = $stmt->fetch(PDO::FETCH_OBJ)):
                    ?>
                        <tr>
                            <td><?php echo $livro->id; ?></td>
                            <td><?php echo $livro->titulo; ?></td>
                            <td><?php echo $livro->autor; ?></td>
                            <td><?php echo $livro->editora; ?></td>
                            <td><?php echo $livro->isbn; ?></td>

                            <td>R$ <?php echo number_format($livro->preco, 2, ',', '.'); ?></td>

                            <td>
                                <?php
                                $badge_class = ($livro->estoque <= 5) ? 'bg-danger' : 'bg-primary';
                                ?>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $livro->estoque; ?>
                                </span>
                            </td>

                            <td>
                                <a href="?page=editar-livro&id=<?php echo $livro->id; ?>" class="btn btn-sm btn-warning">
                                    Editar
                                </a>

                                <button
                                    onclick="if(confirm('Tem certeza que deseja excluir o Livro: <?php echo $livro->titulo; ?>?')){ 
                                location.href='?page=salvar-livro&acao=excluir&id=<?php echo $livro->id; ?>'; 
                            } else { 
                                return false; 
                            }"
                                    class="btn btn-sm btn-danger">
                                    Excluir
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                </tbody>
            </table>
        </div>

    <?php else: ?>
        <div class="alert alert-info">
            Não há livros cadastrados no estoque.
        </div>
    <?php endif; ?>

</div>