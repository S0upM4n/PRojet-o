<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php if (isset($error)): ?>
    <div style="color: red; margin-bottom: 20px;">
        <strong>Erro:</strong> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form action="/ProjetãoAlfa/turma25MVC/public/index.php/usuario" method="post">

    <label>Nome: <input type="text" name="nome" value="<?php echo htmlspecialchars($nome ?? ''); ?>"></label>
    <label>Email: <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>"></label>
    <label>Senha: <input type="password" name="senha"></label>
    <label>Título: <input type="text" name="titulo" value="<?php echo htmlspecialchars($titulo ?? ''); ?>"></label>
    <input type="submit" value="Cadastrar">

</form>
    
</body>
</html>