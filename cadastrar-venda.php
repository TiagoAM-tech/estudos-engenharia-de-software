<?php
// ARQUIVO: cadastrar-venda.php
include_once "config.php";

// Busca clientes e funcionários
$clientes = $conn->query("SELECT id, nome FROM cliente ORDER BY nome")->fetchAll(PDO::FETCH_OBJ);
$funcionarios = $conn->query("SELECT id, nome FROM funcionario ORDER BY nome")->fetchAll(PDO::FETCH_OBJ);

// Busca livros com preço e estoque para o select
$livros = $conn->query("SELECT id, titulo, preco, estoque FROM livro WHERE estoque > 0 ORDER BY titulo")->fetchAll(PDO::FETCH_OBJ);
?>

<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.95);">
    <h2 class="text-primary"><i class="fa fa-shopping-cart"></i> Nova Venda (Checkout)</h2>
    <hr>

    <form action="?page=salvar-venda&acao=cadastrar" method="POST">

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Cliente</label>
                <select name="cliente_id" class="form-select" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($clientes as $c) echo "<option value='{$c->id}'>{$c->nome}</option>"; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label>Vendedor</label>
                <select name="funcionario_id" class="form-select" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($funcionarios as $f) echo "<option value='{$f->id}'>{$f->nome}</option>"; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label>Data</label>
                <input type="date" name="data_venda" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>

        <hr>

        <h4>Itens da Venda</h4>
        <div id="lista-produtos">
            <div class="row mb-2 item-row">
                <div class="col-md-6">
                    <select name="livros[]" class="form-select livro-select" required onchange="atualizarTotal()">
                        <option value="" data-preco="0">Escolha o Livro...</option>
                        <?php foreach ($livros as $l): ?>
                            <option value="<?php echo $l->id; ?>" data-preco="<?php echo $l->preco; ?>">
                                <?php echo "{$l->titulo} (R$ {$l->preco} | Est: {$l->estoque})"; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="quantidades[]" class="form-control qtd-input" placeholder="Qtd" min="1" value="1" required onchange="atualizarTotal()">
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger" onclick="removerLinha(this)">X</button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-primary btn-sm mt-2" onclick="adicionarLivro()">+ Adicionar Outro Livro</button>

        <hr>

        <div class="alert alert-info text-end">
            <h3>Total Estimado: R$ <span id="total-display">0,00</span></h3>
        </div>

        <button type="submit" class="btn btn-success w-100 btn-lg">FINALIZAR VENDA</button>
    </form>
</div>

<script>
    // Função para calcular o total na tela em tempo real
    function atualizarTotal() {
        let total = 0;
        const linhas = document.querySelectorAll('.item-row');

        linhas.forEach(linha => {
            const select = linha.querySelector('.livro-select');
            const qtd = linha.querySelector('.qtd-input').value;
            const preco = select.options[select.selectedIndex].getAttribute('data-preco');

            if (preco) {
                total += parseFloat(preco) * parseInt(qtd);
            }
        });

        document.getElementById('total-display').innerText = total.toLocaleString('pt-BR', {
            minimumFractionDigits: 2
        });
    }

    // Adiciona nova linha de produto
    function adicionarLivro() {
        const div = document.getElementById('lista-produtos');
        const novaLinha = div.children[0].cloneNode(true);
        novaLinha.querySelector('input').value = 1; // Reseta qtd
        novaLinha.querySelector('select').value = ""; // Reseta select
        div.appendChild(novaLinha);
    }

    // Remove linha
    function removerLinha(btn) {
        const div = document.getElementById('lista-produtos');
        if (div.children.length > 1) {
            btn.parentElement.parentElement.remove();
            atualizarTotal();
        } else {
            alert("A venda precisa ter pelo menos um item.");
        }
    }
</script>