<?php
    session_start();

  include("protect.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>painel</title>
</head>
<body>
    <?php if (isset($_SESSION['nome'])): ?>
    Bem-vindo ao painel, <?php echo $_SESSION['nome']; ?>
<?php else: ?>
    Você não está logado.
<?php endif; ?>

<p>
    <a href="logout.php">Sair</a>
</p>

</body>
</html>