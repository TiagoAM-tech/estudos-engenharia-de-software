<?php
// ARQUIVO: salvar-funcionario.php

// Inclui a conexão com o banco de dados (PDO)
include('config.php');

// Verifica qual ação deve ser realizada (cadastrar, editar ou excluir)
$acao = $_REQUEST['acao'] ?? '';

switch ($acao) {
    case 'cadastrar':
        // 1. Recebe os dados, incluindo o CPF
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefone = $_POST['telefone'] ?? '';
        $cpf = $_POST['cpf'] ?? ''; // 🚨 NOVO CAMPO
        $cargo = $_POST['cargo'] ?? 'Vendedor';
        $senha_clara = $_POST['senha'] ?? '';

        // 2. CRIPTOGRAFA A SENHA
        $senha_hash = password_hash($senha_clara, PASSWORD_BCRYPT);

        // 3. Monta o SQL (INCLUI o 'cpf')
        $sql = "INSERT INTO funcionario (nome, email, telefone, cpf, cargo, senha) 
                VALUES (:nome, :email, :telefone, :cpf, :cargo, :senha)";

        try {
            $stmt = $conn->prepare($sql);

            // 4. Vincula e executa
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':cpf', $cpf); // 🚨 VINCULA O CPF
            $stmt->bindParam(':cargo', $cargo);
            $stmt->bindParam(':senha', $senha_hash);

            $stmt->execute();

            // Sucesso
            print "<script>alert('Funcionário cadastrado com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-funcionario';</script>";
        } catch (PDOException $e) {
            // Trata erro de e-mail/CPF duplicado
            $msg = (strpos($e->getMessage(), 'Duplicate entry') !== false) ? 'E-mail ou CPF já cadastrado.' : $e->getMessage();
            print "<script>alert('ERRO ao cadastrar funcionário: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=cadastrar-funcionario';</script>";
        }
        break;

    case 'editar':
        // 1. Recebe o ID e os demais dados, incluindo o CPF
        $id = $_POST['id'] ?? null;
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefone = $_POST['telefone'] ?? '';
        $cpf = $_POST['cpf'] ?? ''; // 🚨 RECEBE O CPF
        $cargo = $_POST['cargo'] ?? 'Vendedor';
        $senha_clara = $_POST['senha'] ?? '';

        // 2. Inicializa o SQL e os parâmetros (INCLUI o 'cpf')
        $sql = "UPDATE funcionario SET nome=:nome, email=:email, telefone=:telefone, cpf=:cpf, cargo=:cargo";
        $params = [
            ':nome' => $nome,
            ':email' => $email,
            ':telefone' => $telefone,
            ':cpf' => $cpf, // 🚨 ADICIONA O CPF AOS PARÂMETROS
            ':cargo' => $cargo,
            ':id' => $id
        ];

        // 3. Verifica se uma NOVA senha foi fornecida
        if (!empty($senha_clara)) {
            $senha_hash = password_hash($senha_clara, PASSWORD_BCRYPT);
            $sql .= ", senha=:senha"; // Adiciona a atualização da senha ao SQL
            $params[':senha'] = $senha_hash; // Adiciona a senha hash aos parâmetros
        }

        $sql .= " WHERE id=:id"; // Finaliza o SQL com a condição WHERE

        try {
            $stmt = $conn->prepare($sql);

            // 4. Vincula os parâmetros e executa
            $stmt->execute($params);

            print "<script>alert('Funcionário atualizado com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-funcionario';</script>";
        } catch (PDOException $e) {
            $msg = (strpos($e->getMessage(), 'Duplicate entry') !== false) ? 'E-mail ou CPF já cadastrado.' : $e->getMessage();
            print "<script>alert('ERRO ao editar funcionário: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=listar-funcionario';</script>";
        }
        break;

    case 'excluir':
        // Lógica de exclusão permanece a mesma
        $id = $_REQUEST['id'] ?? null;
        $sql = "DELETE FROM funcionario WHERE id = :id";

        try {
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            print "<script>alert('Funcionário excluído com sucesso!');</script>";
            print "<script>location.href='index.php?page=listar-funcionario';</script>";
        } catch (PDOException $e) {
            $msg = (strpos($e->getMessage(), 'a foreign key constraint fails') !== false)
                ? 'Não é possível excluir. Este funcionário possui vendas registradas.'
                : $e->getMessage();

            print "<script>alert('ERRO ao excluir funcionário: " . $msg . "');</script>";
            print "<script>location.href='index.php?page=listar-funcionario';</script>";
        }
        break;
}
