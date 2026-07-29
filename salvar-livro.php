<?php
// ARQUIVO: salvar-livro.php

// Inclui a conexão com o banco de dados (PDO)
include('config.php');

// Verifica qual ação deve ser realizada (cadastrar, editar ou excluir)
$acao = $_REQUEST['acao'] ?? '';

switch ($acao) {
    case 'cadastrar':
        // 1. Recebe os dados
        $titulo = $_POST['titulo'] ?? '';
        $autor = $_POST['autor'] ?? '';
        $editora = $_POST['editora'] ?? '';
        $isbn = $_POST['isbn'] ?? '';

        // Converte o preço e estoque para os tipos corretos (float e int)
        $preco = floatval($_POST['preco'] ?? 0.00);
        $estoque = intval($_POST['estoque'] ?? 0);

        // 2. Monta o SQL
        $sql = "INSERT INTO livro (titulo, autor, editora, isbn, preco, estoque) 
                VALUES (:titulo, :autor, :editora, :isbn, :preco, :estoque)";

        try {
            $stmt = $conn->prepare($sql);

            // 3. Vincula e executa
            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':autor', $autor);
            $stmt->bindParam(':editora', $editora);
            $stmt->bindParam(':isbn', $isbn);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':estoque', $estoque);

            $stmt->execute();

            // Sucesso
            print "<script>alert('Livro cadastrado com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-livro';</script>";
        } catch (PDOException $e) {
            // Trata erro de ISBN duplicado (UNIQUE) ou outros erros de BD
            $msg = (strpos($e->getMessage(), 'Duplicate entry') !== false) ? 'ISBN já cadastrado no sistema.' : $e->getMessage();
            print "<script>alert('ERRO ao cadastrar livro: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=cadastrar-livro';</script>";
        }
        break;

    case 'editar':
        // 1. Recebe o ID e os demais dados
        $id = $_POST['id'] ?? null;
        $titulo = $_POST['titulo'] ?? '';
        $autor = $_POST['autor'] ?? '';
        $editora = $_POST['editora'] ?? '';
        $isbn = $_POST['isbn'] ?? '';
        $preco = floatval($_POST['preco'] ?? 0.00);
        $estoque = intval($_POST['estoque'] ?? 0);

        // 2. Query de UPDATE (PDO)
        $sql = "UPDATE livro SET 
                    titulo=:titulo, 
                    autor=:autor, 
                    editora=:editora, 
                    isbn=:isbn, 
                    preco=:preco, 
                    estoque=:estoque 
                WHERE id=:id";

        try {
            $stmt = $conn->prepare($sql);

            // 3. Vincula parâmetros e executa
            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':autor', $autor);
            $stmt->bindParam(':editora', $editora);
            $stmt->bindParam(':isbn', $isbn);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':estoque', $estoque);
            $stmt->bindParam(':id', $id);

            $stmt->execute();

            print "<script>alert('Livro atualizado com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-livro';</script>";
        } catch (PDOException $e) {
            $msg = (strpos($e->getMessage(), 'Duplicate entry') !== false) ? 'ISBN já cadastrado em outro livro.' : $e->getMessage();
            print "<script>alert('ERRO ao editar livro: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=listar-livro';</script>";
        }
        break;

    case 'excluir':
        // 1. Recebe o ID
        $id = $_REQUEST['id'] ?? null;

        // 2. Query de exclusão (PDO)
        $sql = "DELETE FROM livro WHERE id = :id";

        try {
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            print "<script>alert('Livro excluído com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-livro';</script>";
        } catch (PDOException $e) {
            // Trata erro de integridade (vendas vinculadas)
            $msg = (strpos($e->getMessage(), 'a foreign key constraint fails') !== false)
                ? 'Não é possível excluir. Este livro está vinculado a vendas registradas.'
                : $e->getMessage();

            print "<script>alert('ERRO ao excluir livro: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=listar-livro';</script>";
        }
        break;
}
