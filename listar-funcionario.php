<?php
// ARQUIVO: listar-funcionario.php

// Inclui a conexão com o banco de dados
include('config.php');

// Inicializa a variável para evitar o "Undefined variable" warning
$qtd = 0;
$stmt = null;

// Query SQL atualizada para INCLUIR o campo cpf
$sql = "SELECT id, nome, cargo, email, cpf, telefone FROM funcionario ORDER BY nome ASC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $qtd = $stmt->rowCount(); // Conta quantos registros foram encontrados

} catch (PDOException $e) {
    echo "<p class='alert alert-danger'>❌ Erro ao buscar dados dos funcionários: " . $e->getMessage() . "</p>";
    $qtd = 0;
}
?>

<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.9);">

    <h2>👥 Listar Funcionários</h2>
    <hr>

    <h5 class="mb-3">Encontrados: <?php echo $qtd; ?> registros</h5>

    <div class="mb-4">
        <a href="?page=cadastrar-funcionario" class="btn btn-success">
            + Cadastrar Novo Funcionário
        </a>
    </div>

    <?php if ($qtd > 0 && $stmt): // Verifica se há registros e se o statement existe 
    ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#ID</th>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>E-mail</th>
                        <th>**CPF**</th>
                        <th>Telefone</th>
                        <th style="width: 150px;">Ações</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    // Loop para exibir os dados
                    while ($funcionario = $stmt->fetch(PDO::FETCH_OBJ)):
                    ?>
                        <tr>
                            <td><?php echo $funcionario->id; ?></td>
                            <td><?php echo $funcionario->nome; ?></td>
                            <td><?php echo $funcionario->cargo; ?></td>
                            <td><?php echo $funcionario->email; ?></td>
                            <td>**<?php echo $funcionario->cpf; ?>**</td>
                            <td><?php echo $funcionario->telefone; ?></td>

                            <td>
                                <a href="?page=editar-funcionario&id=<?php echo $funcionario->id; ?>" class="btn btn-sm btn-warning">
                                    Editar
                                </a>

                                <button
                                    onclick="if(confirm('Tem certeza que deseja excluir o Funcionário <?php echo $funcionario->nome; ?>?')){ 
                                location.href='?page=salvar-funcionario&acao=excluir&id=<?php echo $funcionario->id; ?>'; 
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
            Não há funcionários registrados no momento.
        </div>
    <?php endif; ?>

</div>