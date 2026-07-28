<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="">
        <label for="">Preço</label>
        <input type="number" name="preco">
        <label for="">Quantidade</label>
        <input type="number" name="quantidade">
        <input type="submit">
    </form>

    <?php 
        $preco = $_GET['preco'];
        $quantidade = $_GET['quantidade'];
        $total = $preco * $quantidade;

        echo "Total: $total";
    ?>

    
</body>
</html>