<?php
// ARQUIVO: listar-venda.php

// Inicia sessão para verificar permissões de login (opcional, mas recomendado)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('config.php');

// Verifica se existe o cookie de gerente ou se o utilizador logado é gerente
$cookie_gerente = ($_COOKIE['acesso_gerente'] ?? '') === 'permitido';
$sessao_gerente = ($_SESSION['usuario']['cargo'] ?? '') === 'Gerente de Finanças' || ($_SESSION['usuario']['cargo'] ?? '') === 'Administrador';

// Define se o acesso à edição está livre
$acesso_liberado = $cookie_gerente || $sessao_gerente;

// Consulta SQL com JOIN para trazer os nomes do Cliente e do Funcionário
// Ordena pela data da venda (mais recente primeiro)
$sql = "SELECT 
            v.id, 
            v.data_venda, 
            v.valor_total, 
            v.status,
            c.nome AS nome_cliente, 
            f.nome AS nome_funcionario 
        FROM venda v
        INNER JOIN cliente c ON v.cliente_id = c.id
        INNER JOIN funcionario f ON v.funcionario_id = f.id
        ORDER BY v.data_venda DESC, v.id DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $qtd = $stmt->rowCount();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Erro ao listar vendas: " . $e->getMessage() . "</div>";
    $qtd = 0;
}
?>

<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.95);">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary"><i class="fa fa-list-alt"></i> Histórico de Vendas</h2>
        <a href="?page=cadastrar-venda" class="btn btn-success btn-lg">
            <i class="fa fa-shopping-cart"></i> Nova Venda (Checkout)
        </a>
    </div>
    <hr>

    <script>
        function solicitarAcessoGerente(idVenda) {
            let senha = prompt("🔒 ÁREA RESTRITA AO GERENTE\nPor favor, insira a senha de acesso:");

            // Senha fixa definida como '0000' conforme solicitado
            if (senha === "0000") {
                // Cria um cookie que expira em 1 hora
                document.cookie = "acesso_gerente=permitido; path=/; max-age=3600";
                alert("✅ Acesso autorizado! Redirecionando para edição...");
                window.location.href = "?page=editar-venda&id=" + idVenda;
            } else if (senha !== null) {
                alert("❌ Senha incorreta.");
            }
        }
    </script>

    <?php if ($qtd > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#ID</th>
                        <th>Data</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Valor Total</th>
                        <th class="text-center">Status</th>
                        <th width="15%" class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_OBJ)): ?>
                        <tr>
                            <td><?php echo $row->id; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row->data_venda)); ?></td>
                            <td><?php echo $row->nome_cliente; ?></td>
                            <td><?php echo $row->nome_funcionario; ?></td>

                            <td class="fw-bold text-success">
                                R$ <?php echo number_format($row->valor_total, 2, ',', '.'); ?>
                            </td>

                            <td class="text-center">
                                <?php
                                $classe_badge = 'bg-secondary';
                                $icone = '';

                                switch ($row->status) {
                                    case 'Concluída':
                                        $classe_badge = 'bg-success';
                                        $icone = '<i class="fa fa-check"></i>';
                                        break;
                                    case 'Pendente':
                                        $classe_badge = 'bg-warning text-dark';
                                        $icone = '<i class="fa fa-clock-o"></i>';
                                        break;
                                    case 'Cancelada':
                                        $classe_badge = 'bg-danger';
                                        $icone = '<i class="fa fa-times"></i>';
                                        break;
                                    case 'Em Processamento':
                                        $classe_badge = 'bg-info text-dark';
                                        break;
                                }
                                ?>
                                <span class="badge <?php echo $classe_badge; ?> p-2">
                                    <?php echo $icone . ' ' . $row->status; ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <?php if ($acesso_liberado): ?>
                                    <a href="?page=editar-venda&id=<?php echo $row->id; ?>" class="btn btn-warning btn-sm" title="Editar / Auditar">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                <?php else: ?>
                                    <button onclick="solicitarAcessoGerente(<?php echo $row->id; ?>)" class="btn btn-outline-secondary btn-sm" title="Acesso Restrito">
                                        <i class="fa fa-lock"></i>
                                    </button>
                                <?php endif; ?>

                                <button onclick="if(confirm('Tem a certeza que deseja EXCLUIR a venda #<?php echo $row->id; ?>?\n\n⚠️ O estoque dos livros será DEVOLVIDO automaticamente.')){ location.href='?page=salvar-venda&acao=excluir&id=<?php echo $row->id; ?>'; }" class="btn btn-danger btn-sm" title="Excluir">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center p-4">
            <h4><i class="fa fa-info-circle"></i> Nenhuma venda registada.</h4>
            <p>Clique no botão "Nova Venda" para começar.</p>
        </div>
    <?php endif; ?>
</div>