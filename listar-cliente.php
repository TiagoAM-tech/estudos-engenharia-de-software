<?php
// ARQUIVO: listar-cliente.php (Versão Final e Completa)

include('config.php');

// A consulta SQL seleciona todos os campos, incluindo ID, CPF, cidade e estado
$sql = "SELECT 
            id, 
            nome, 
            cpf, 
            endereco, 
            cidade, 
            estado, 
            telefone, 
            email 
        FROM cliente 
        ORDER BY nome";
$res = $conn->query($sql);
$qtd = $res->rowCount();
?>

<div class="card p-4 shadow-lg">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-dark"><i class="fa fa-users"></i> Listagem de Clientes</h2>
        <a href="?page=cadastrar-cliente" class="btn btn-dark"><i class="fa fa-plus"></i> Novo Cliente</a>
    </div>
    <hr>

    <?php if ($qtd > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#ID</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Endereço Completo</th>
                        <th width="15%" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $res->fetch(PDO::FETCH_OBJ)): ?>
                        <tr>
                            <td><?php echo $row->id; ?></td>
                            <td class="fw-bold"><?php echo $row->nome; ?></td>
                            <td><?php echo $row->cpf; ?></td>
                            <td><?php echo $row->email; ?></td>
                            <td><?php echo $row->telefone; ?></td>

                            <td>
                                <?php echo $row->endereco; ?><br>
                                <small class="text-muted">
                                    <?php echo $row->cidade; ?>/<?php echo $row->estado; ?>
                                </small>
                            </td>

                            <td class="text-center">
                                <a href="?page=editar-cliente&id=<?php echo $row->id; ?>" class="btn btn-warning btn-sm" title="Editar">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <button onclick="if(confirm('Tem a certeza que deseja EXCLUIR o cliente <?php echo $row->nome; ?>?')) location.href='?page=salvar-cliente&acao=excluir&id=<?php echo $row->id; ?>';" class="btn btn-danger btn-sm" title="Excluir">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="alert alert-info text-center">Nenhum cliente cadastrado. Clique em "Novo Cliente" para começar.</p>
    <?php endif; ?>
</div>