<?php
// ARQUIVO: salvar-cliente.php (FINAL - Com todos os campos e redirecionamento correto)
include('config.php');

$acao = $_REQUEST['acao'] ?? '';

// Recebe todos os dados do formulário
$nome = $_POST['nome'] ?? null;
$cpf = $_POST['cpf'] ?? null;
$endereco = $_POST['endereco'] ?? null;
$cidade = $_POST['cidade'] ?? null;
$estado = $_POST['estado'] ?? null;
$telefone = $_POST['telefone'] ?? null;
$email = $_POST['email'] ?? null;


switch ($acao) {
    case 'cadastrar':
        // =========================================================================
        // Ação: CADASTRAR NOVO CLIENTE
        // =========================================================================

        // A SQL inclui nome, cpf, endereco, cidade, estado, telefone, email
        $sql = "INSERT INTO cliente (nome, cpf, endereco, cidade, estado, telefone, email) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        try {
            $stmt = $conn->prepare($sql);

            // Executa com todos os valores
            $stmt->execute([$nome, $cpf, $endereco, $cidade, $estado, $telefone, $email]);

            print "<script>alert('Cliente cadastrado com sucesso!');</script>";

            // LINHA DE REDIRECIONAMENTO CORRETA:
            print "<script>location.href='index.php?page=listar-cliente';</script>";
        } catch (PDOException $e) {
            $msg = (strpos($e->getMessage(), 'Duplicate entry') !== false)
                ? 'ERRO: O CPF ou E-mail informado já está cadastrado.'
                : $e->getMessage();

            print "<script>alert('ERRO ao cadastrar cliente: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=cadastrar-cliente';</script>";
        }
        break;

    case 'editar':
        // =========================================================================
        // Ação: EDITAR CLIENTE EXISTENTE
        // =========================================================================

        $id = $_POST['id'] ?? null;

        $sql = "UPDATE cliente SET 
                    nome=?, 
                    cpf=?, 
                    endereco=?, 
                    cidade=?, 
                    estado=?,
                    telefone=?, 
                    email=? 
                WHERE id=?";

        try {
            $stmt = $conn->prepare($sql);

            $stmt->execute([$nome, $cpf, $endereco, $cidade, $estado, $telefone, $email, $id]);

            print "<script>alert('Cliente atualizado com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-cliente';</script>";
        } catch (PDOException $e) {
            $msg = (strpos($e->getMessage(), 'Duplicate entry') !== false)
                ? 'ERRO: O CPF ou E-mail informado já está sendo usado por outro cliente.'
                : $e->getMessage();

            print "<script>alert('ERRO ao editar cliente: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=listar-cliente';</script>";
        }
        break;

    case 'excluir':
        // =========================================================================
        // Ação: EXCLUIR CLIENTE
        // =========================================================================

        $id = $_REQUEST['id'] ?? null;
        $sql = "DELETE FROM cliente WHERE id = ?";
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);

            print "<script>alert('Cliente excluído com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-cliente';</script>";
        } catch (PDOException $e) {
            $msg = (strpos($e->getMessage(), 'a foreign key constraint fails') !== false)
                ? 'ERRO: Não é possível excluir o cliente, pois existem VENDAS vinculadas a ele.'
                : $e->getMessage();

            print "<script>alert('" . $msg . "');</script>";
            print "<script>location.href='index.php?page=listar-cliente';</script>";
        }
        break;
}
