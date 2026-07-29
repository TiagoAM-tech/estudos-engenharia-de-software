<?php
// ARQUIVO: editar-venda.php

// Inicia sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once "config.php";

// =========================================================================
// 1. SEGURANÇA: VERIFICAÇÃO DE ACESSO RESTRITO
// =========================================================================
$acesso_por_senha = ($_COOKIE['acesso_gerente'] ?? '') === 'permitido';
$cargo_usuario = $_SESSION['usuario']['cargo'] ?? '';
$e_gerente = ($cargo_usuario === 'Gerente de Finanças' || $cargo_usuario === 'Administrador');

// Se não tiver senha e não for gerente logado, bloqueia
if (!$acesso_por_senha && !$e_gerente) {
    die("<div class='alert alert-danger mt-5 text-center'>
            <h1>⛔ ACESSO NEGADO</h1>
            <p>Você não tem permissão para acessar o painel de auditoria financeira.</p>
            <a href='?page=listar-venda' class='btn btn-dark'>Voltar</a>
         </div>");
}

// =========================================================================
// 2. BUSCA OS DADOS DA VENDA E DOS ITENS
// =========================================================================
$id_venda = $_GET['id'] ?? null;

if (!$id_venda) {
    print "<p class='alert alert-danger'>ID da venda não informado.</p>";
    exit;
}

// BUSCA A VENDA (SELECT * garante que 'status' venha junto)
$sql_venda = "SELECT * FROM venda WHERE id = :id";
$stmt = $conn->prepare($sql_venda);
$stmt->execute([':id' => $id_venda]);
$venda = $stmt->fetch(PDO::FETCH_OBJ);

if (!$venda) {
    print "<p class='alert alert-danger'>Venda não encontrada.</p>";
    exit;
}

// Garante que o status tenha um valor padrão se vier nulo do banco (Prevenção de erro)
$status_atual = $venda->status ?? 'Pendente';

// Listas para os Selects
$clientes = $conn->query("SELECT id, nome FROM cliente ORDER BY nome")->fetchAll(PDO::FETCH_OBJ);
$funcionarios = $conn->query("SELECT id, nome FROM funcionario ORDER BY nome")->fetchAll(PDO::FETCH_OBJ);

// Busca os ITENS da venda (Para visualização de auditoria)
$sql_itens = "SELECT i.*, l.titulo 
              FROM item_venda i 
              JOIN livro l ON i.livro_id = l.id 
              WHERE i.venda_id = :id";
$stmt_itens = $conn->prepare($sql_itens);
$stmt_itens->execute([':id' => $id_venda]);
$itens = $stmt_itens->fetchAll(PDO::FETCH_OBJ);
?>

<div class="row">
    <div class="col-md-7">
        <div class="card p-4 shadow text-bg-light border-warning">
            <h3 class="text-warning"><i class="fa fa-lock"></i> Auditoria / Edição de Venda</h3>
            <p class="text-muted small">Acesso restrito: Gerente de Finanças</p>
            <hr>

            <form action="?page=salvar-venda&acao=editar" method="POST">
                <input type="hidden" name="id_venda" value="<?php echo $venda->id; ?>">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Cliente</label>
                        <select name="cliente_id" class="form-select">
                            <?php foreach ($clientes as $c): ?>
                                <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $venda->cliente_id) ? 'selected' : ''; ?>>
                                    <?php echo $c->nome; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vendedor</label>
                        <select name="funcionario_id" class="form-select">
                            <?php foreach ($funcionarios as $f): ?>
                                <option value="<?php echo $f->id; ?>" <?php echo ($f->id == $venda->funcionario_id) ? 'selected' : ''; ?>>
                                    <?php echo $f->nome; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Data da Venda</label>
                    <input type="date" name="data_venda" class="form-control" value="<?php echo $venda->data_venda; ?>">
                </div>

                <hr>

                <h5 class="text-danger">Ajuste Financeiro & Status</h5>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Valor Total (R$)</label>
                        <input type="number" step="0.01" name="valor_total" class="form-control border-warning fw-bold"
                            value="<?php echo $venda->valor_total; ?>" required>
                        <small class="text-muted">Pode ser alterado manualmente.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status da Venda</label>
                        <select name="status" class="form-select border-warning fw-bold">
                            <option value="Pendente" <?php echo ($status_atual == 'Pendente') ? 'selected' : ''; ?>>Pendente</option>
                            <option value="Concluída" <?php echo ($status_atual == 'Concluída') ? 'selected' : ''; ?>>Concluída (Pago)</option>
                            <option value="Em Processamento" <?php echo ($status_atual == 'Em Processamento') ? 'selected' : ''; ?>>Em Processamento</option>
                            <option value="Cancelada" <?php echo ($status_atual == 'Cancelada') ? 'selected' : ''; ?>>Cancelada</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Observações Internas</label>
                    <textarea name="observacoes" class="form-control" rows="3" placeholder="Motivo da alteração..."><?php echo $venda->observacoes ?? ''; ?></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning btn-lg">💾 Salvar Alterações de Gerente</button>
                    <a href="?page=listar-venda" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card p-3 shadow-sm h-100">
            <h5>📦 Itens Originais da Venda</h5>
            <p class="small text-muted">Lista para conferência. O estoque já foi baixado.</p>

            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Livro</th>
                            <th>Qtd</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $soma_itens = 0;
                        if (count($itens) > 0):
                            foreach ($itens as $item):
                                $subtotal = $item->quantidade * $item->preco_unitario;
                                $soma_itens += $subtotal;
                        ?>
                                <tr>
                                    <td><?php echo $item->titulo; ?></td>
                                    <td><?php echo $item->quantidade; ?></td>
                                    <td>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                            endforeach;
                        else:
                            ?>
                            <tr>
                                <td colspan="3" class="text-center">Nenhum item encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-secondary">
                            <td colspan="2" class="text-end fw-bold">Soma Itens:</td>
                            <td class="fw-bold">R$ <?php echo number_format($soma_itens, 2, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <?php if (abs($soma_itens - $venda->valor_total) > 0.01): ?>
                <div class="alert alert-danger mt-3 small">
                    <i class="fa fa-exclamation-triangle"></i> <strong>Atenção:</strong>
                    O valor total da venda (R$ <?php echo number_format($venda->valor_total, 2, ',', '.'); ?>)
                    é diferente da soma dos itens (R$ <?php echo number_format($soma_itens, 2, ',', '.'); ?>).
                    <br>Isso indica que houve alteração manual de preço.
                </div>
            <?php else: ?>
                <div class="alert alert-success mt-3 small">
                    <i class="fa fa-check-circle"></i> Os valores batem com a soma dos itens.
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>