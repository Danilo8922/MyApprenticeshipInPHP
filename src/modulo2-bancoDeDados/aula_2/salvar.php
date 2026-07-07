<?php
    require"conexao.php";
    $nome = htmlspecialchars(strtoupper($_POST["nome"]));
    $email = htmlspecialchars(strtolower($_POST["email"]));
    $idade = $_POST["idade"];

    if(empty($nome) || empty($email) || empty($idade)){
        echo "Por favor Preencha todos os campos";
        exit;
    }
    $sql = "INSERT INTO usuarios (nome, email, idade) VALUES (:nome, :email, :idade)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":nome" => $nome,
        ":email" => $email,
        ":idade" => $idade
    ]
    );

    header("Location: index.php");
    exit;
?>