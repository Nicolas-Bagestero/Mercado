<link rel="stylesheet" href="css/styleDataBase2.css">
<?php include("conexao.php"); ?>

<?php  

    $stmt = $pdo->prepare("select * from tbfabricante");		
    $stmt ->execute();

?>

    <header>
        <?php include("header.php"); ?>
    </header>

<section class="ContainerData">


<div class="Container-">

    <div class="Container1">   

    <h2> tbFabricante </h2>

        <div class="container1-">

            <?php while($row = $stmt ->fetch(PDO::FETCH_BOTH)){ ?>  

            <ul class="list-group">
                <li class="list-group-item active list-group-item-dark" aria-current="true">  <h3> Nome  </h3> <?php echo $row[1] ?> </li>
                <li class="list-group-item id"> <h3>ID  </h3><?php echo $row[0] ?> </li>   
                <li class="list-group-item terceiro"><h3> Email  </h3><?php echo $row[2] ?> </li>    
                <li class="list-group-item quarto"> <h3>Telefone  </h3><?php echo $row[3] ?> </li>     
                <li class="list-group-item"> <h3>Endereço  </h3><?php echo $row[4] ?> </li>  
            </ul>    

            <?php } ?>

        </div> 

    </div>  
              
</div>

   


</section>
        
 <footer>
        <?php include("footer.php"); ?>
    </footer>