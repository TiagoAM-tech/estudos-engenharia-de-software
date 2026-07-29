<div class="card p-4 shadow-lg" style="background-color: rgba(255,255,255,0.9);">
    <h2 class="text-dark"><i class="fa fa-user-tie"></i> Cadastrar Novo Funcionário</h2>
    <hr>

    <form action="?page=salvar-funcionario&acao=cadastrar" method="POST">

        <div class="mb-3">
            <label for="nome" class="form-label">Nome Completo</label>
            <input type="text" name="nome" id="nome" class="form-control" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="cpf" class="form-label">CPF</label>
                <input type="text" name="cpf" id="cpf" class="form-control" required maxlength="14" placeholder="000.000.000-00">
            </div>

            <div class="col-md-6 mb-3">
                <label for="cargo" class="form-label">Cargo</label>
                <select name="cargo" id="cargo" class="form-select" required>
                    <option value="" disabled selected>Selecione o Cargo</option>
                    <option value="Vendedor">Vendedor</option>
                    <option value="Gerente">Gerente</option>
                    <option value="Caixa">Caixa</option>
                    <option value="Administrativo">Administrativo</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" name="telefone" id="telefone" class="form-control" placeholder="(00) 00000-0000">
            </div>
        </div>


        <div class="mb-3">
            <label for="endereco" class="form-label">Endereço (Rua e Número)</label>
            <input type="text" name="endereco" id="endereco" class="form-control" placeholder="Rua, Número, Bairro">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="cidade" class="form-label">Cidade</label>
                <input type="text" name="cidade" id="cidade" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label for="estado" class="form-label">Estado (UF)</label>
                <input type="text" name="estado" id="estado" class="form-control" maxlength="2" placeholder="Ex: SP">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-dark w-100 btn-lg">Cadastrar Funcionário</button>
        </div>
    </form>
</div>