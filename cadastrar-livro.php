<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.9);">
    <h1 class="mb-4">Cadastrar Novo Livro</h1>
    <hr>

    <form action="?page=salvar-livro&acao=cadastrar" method="POST" onsubmit="return limparPreco()">

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="titulo" class="form-label fw-bold">Título do Livro</label>
                <input type="text" name="titulo" class="form-control" required placeholder="Ex: Dom Casmurro">
            </div>
            <div class="col-md-4 mb-3">
                <label for="autor" class="form-label fw-bold">Autor</label>
                <input type="text" name="autor" class="form-control" required placeholder="Ex: Machado de Assis">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="genero" class="form-label">Gênero</label>
                <input type="text" name="genero" class="form-control" required placeholder="Ex: Romance">
            </div>
            <div class="col-md-4 mb-3">
                <label for="editora" class="form-label">Editora</label>
                <input type="text" name="editora" class="form-control" placeholder="Ex: Companhia das Letras">
            </div>
            <div class="col-md-4 mb-3">
                <label for="ano_publicacao" class="form-label">Ano</label>
                <input type="number" name="ano_publicacao" class="form-control" placeholder="<?php echo date('Y'); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="isbn" class="form-label fw-bold">ISBN</label>
                <input type="text" name="isbn" class="form-control" required placeholder="Ex: 978-8579800473">
                <div class="form-text" style="font-size: 0.8rem; color: #666;">
                    *Campo obrigatório e único (código de barras).
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label for="preco" class="form-label fw-bold">Preço</label>
                <input type="text"
                    name="preco"
                    id="preco"
                    class="form-control"
                    required
                    placeholder="R$ 0,00"
                    onkeyup="formatarMoeda(this)">
            </div>

            <div class="col-md-4 mb-3">
                <label for="estoque" class="form-label fw-bold">Estoque</label>
                <input type="number"
                    name="estoque"
                    id="estoque"
                    class="form-control"
                    required
                    min="0"
                    max="1000"
                    step="1"
                    placeholder="0 a 1000">
                <div class="form-text" style="font-size: 0.8rem; color: #666;">
                    Digite ou use as setas (Limite: 1000).
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary-custom w-100 mt-2">
            <i class="fa-solid fa-save"></i> 💾 Cadastrar Livro
        </button>
    </form>
</div>

<script>
    // 1. Formata o valor para R$ (Moeda Brasileira)
    function formatarMoeda(i) {
        var v = i.value.replace(/\D/g, '');
        v = (v / 100).toFixed(2) + '';
        v = v.replace(".", ",");
        v = v.replace(/(\d)(\d{3})(\d{3}),/g, "$1.$2.$3,");
        v = v.replace(/(\d)(\d{3}),/g, "$1.$2,");
        i.value = "R$ " + v;
    }

    // 2. Limpa a formatação de moeda antes de enviar para o PHP
    function limparPreco() {
        var precoInput = document.getElementById('preco');
        // Remove "R$", pontos e substitui a vírgula por ponto (formato MySQL)
        var valorLimpo = precoInput.value
            .replace('R$', '')
            .replace(/\./g, '') // Remove pontos
            .replace(',', '.') // Troca vírgula por ponto
            .trim();

        // Define o valor limpo para ser enviado no POST
        precoInput.value = valorLimpo;

        // Retorna true para permitir o envio do formulário
        return true;
    }

    // 3. Validação extra para garantir que o estoque não passe de 1000
    document.getElementById('estoque').addEventListener('input', function() {
        var valor = parseInt(this.value);
        if (valor > 1000) {
            this.value = 1000; // Trava em 1000
            alert('O limite do estoque é 1000 unidades!');
        }
        if (valor < 0 || isNaN(valor)) {
            this.value = 0; // Trava em 0
        }
    });
</script>