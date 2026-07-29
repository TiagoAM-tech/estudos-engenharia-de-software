<?php
// ARQUIVO: salvar-venda.php
include('config.php');

$acao = $_REQUEST['acao'] ?? '';

switch ($acao) {
    case 'cadastrar':
        // =========================================================================
        // Ação: CADASTRAR (Cria venda, insere itens e baixa estoque)
        // =========================================================================

        $cliente_id = $_POST['cliente_id'];
        $funcionario_id = $_POST['funcionario_id'];
        $data_venda = $_POST['data_venda'];

        // Arrays de livros e quantidades vindos do cadastrar-venda.php
        $livros_ids = $_POST['livros'] ?? [];
        $quantidades = $_POST['quantidades'] ?? [];

        if (empty($livros_ids)) {
            die("<script>alert('Selecione pelo menos um livro'); history.back();</script>");
        }

        try {
            $conn->beginTransaction(); // Inicia Transação

            // 1. Cria a venda (Valor inicial 0, depois atualizamos)
            $sql = "INSERT INTO venda (cliente_id, funcionario_id, data_venda, valor_total, status) 
                    VALUES (?, ?, ?, 0.00, 'Pendente')";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$cliente_id, $funcionario_id, $data_venda]);
            $venda_id = $conn->lastInsertId();

            $valor_total_real = 0;

            // SQLs preparadas para o loop
            $sql_item = "INSERT INTO item_venda (venda_id, livro_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)";
            $sql_estoque = "UPDATE livro SET estoque = estoque - ? WHERE id = ? AND estoque >= ?";
            $sql_preco = "SELECT preco FROM livro WHERE id = ?";

            // 2. Processa cada item
            for ($i = 0; $i < count($livros_ids); $i++) {
                $livro_id = $livros_ids[$i];
                $qtd = $quantidades[$i];

                // Busca preço atual
                $stmt_p = $conn->prepare($sql_preco);
                $stmt_p->execute([$livro_id]);
                $livro_bd = $stmt_p->fetch(PDO::FETCH_OBJ);
                $preco = $livro_bd->preco;

                // Tenta baixar estoque
                $stmt_est = $conn->prepare($sql_estoque);
                $stmt_est->execute([$qtd, $livro_id, $qtd]);

                if ($stmt_est->rowCount() == 0) {
                    throw new Exception("Estoque insuficiente para o livro ID: $livro_id");
                }

                // Insere item
                $stmt_i = $conn->prepare($sql_item);
                $stmt_i->execute([$venda_id, $livro_id, $qtd, $preco]);

                // Soma ao total
                $valor_total_real += ($preco * $qtd);
            }

            // 3. Atualiza o valor total da venda
            $conn->prepare("UPDATE venda SET valor_total = ? WHERE id = ?")
                ->execute([$valor_total_real, $venda_id]);

            $conn->commit();

            print "<script>alert('Venda Realizada! Total: R$ " . number_format($valor_total_real, 2, ',', '.') . "');</script>";
            print "<script>location.href='index.php?page=listar-venda';</script>";
        } catch (Exception $e) {
            $conn->rollBack();
            print "<script>alert('Erro: " . $e->getMessage() . "'); history.back();</script>";
        }
        break;

    case 'editar':
        // =========================================================================
        // Ação: EDITAR (Atualiza Status, Valor e Obs - Acesso Gerente)
        // =========================================================================

        $id = $_POST['id_venda'] ?? null;
        $cliente_id = $_POST['cliente_id'] ?? null;
        $funcionario_id = $_POST['funcionario_id'] ?? null;
        $data_venda = $_POST['data_venda'] ?? date('Y-m-d');

        // Dados Financeiros e Status
        $valor_total = floatval($_POST['valor_total'] ?? 0.00);
        $status = $_POST['status'] ?? 'Pendente'; // Recebe o Status do formulário
        $observacoes = $_POST['observacoes'] ?? null;

        // Atualiza todos os campos, incluindo o STATUS
        $sql = "UPDATE venda SET 
                    cliente_id=:cliente_id, 
                    funcionario_id=:funcionario_id, 
                    data_venda=:data_venda, 
                    valor_total=:valor_total,
                    status=:status,
                    observacoes=:observacoes
                WHERE id=:id";

        try {
            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':cliente_id', $cliente_id);
            $stmt->bindParam(':funcionario_id', $funcionario_id);
            $stmt->bindParam(':data_venda', $data_venda);
            $stmt->bindParam(':valor_total', $valor_total);
            $stmt->bindParam(':status', $status); // Vincula o novo status
            $stmt->bindParam(':observacoes', $observacoes);
            $stmt->bindParam(':id', $id);

            $stmt->execute();

            print "<script>alert('Venda atualizada com sucesso!');</script>";
            // REDIRECIONA PARA A LISTA COM O STATUS JÁ ATUALIZADO
            print "<script>location.href='index.php?page=listar-venda';</script>";
        } catch (PDOException $e) {
            print "<script>alert('ERRO ao editar venda: " . $e->getMessage() . "');</script>";
            print "<script>location.href='index.php?page=listar-venda';</script>";
        }
        break;

    case 'excluir':
        // =========================================================================
        // Ação: EXCLUIR (Devolve estoque e apaga venda)
        // =========================================================================
        $id = $_REQUEST['id'];
        try {
            $conn->beginTransaction();

            // Busca itens para devolver estoque
            $itens = $conn->query("SELECT livro_id, quantidade FROM item_venda WHERE venda_id = $id")->fetchAll(PDO::FETCH_OBJ);
            foreach ($itens as $item) {
                $conn->prepare("UPDATE livro SET estoque = estoque + ? WHERE id = ?")
                    ->execute([$item->quantidade, $item->livro_id]);
            }

            // Exclui a venda (itens somem via cascade)
            $conn->prepare("DELETE FROM venda WHERE id = ?")->execute([$id]);

            $conn->commit();
            print "<script>alert('Venda excluída e estoque devolvido.'); location.href='index.php?page=listar-venda';</script>";
        } catch (Exception $e) {
            $conn->rollBack();
            print "<script>alert('Erro ao excluir'); location.href='index.php?page=listar-venda';</script>";
        }
        break;
}
