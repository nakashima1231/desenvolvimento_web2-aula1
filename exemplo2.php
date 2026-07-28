<?php 
        $preco = $_GET['preco'];
        $quantidade = $_GET['quantidade'];
        $total = $preco * $quantidade;


        echo "Preço: R$ $preco <br>";
        echo "Quantidade: R$ $quantidade <br>";
        echo "Total: $total";
    ?>