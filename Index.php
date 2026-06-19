<?php
    include'connect.php';
?> 
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css">
    <title>Dodos</title>
</head>
<body>
    <div class="alert alert-info">
        <h1>Modification</h1>
        <hr>
        <p>
            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sapiente fugit delectus odit,
             laudantium eaque dolorum sequi rerum culpa praesentium quos rem obcaecati error vitae perferendis. 
            Laudantium temporibus quaerat ipsa. Asperiores!
        </p>
    </div>
    <section class="container" >
        <div class="row">
        <table class="col-md-4" border=2 >
            <tr style="background-color:blue; color:black;">
                <td>NOM</td>
                <td>PRENOM</td>
            </tr>
        <?php
             $Req=" SELECT * FROM `enseignants` ORDER BY `enseignants`.`Nom` ASC";
             $Res=$Donnee->query($Req);
             foreach($Res as $Datas)
             {
                $i=0;
              if ($i%2==0){
                echo'<tr style="background-color:pink; color:black;">';
                echo'<td> <a href="?num='.$Datas[0].'">'.$Datas[1].'</a> </td>';
                echo'<td>'.$Datas[2].'</td>';

               echo'</tr>';
              }
              else{
                echo'<tr style="background-color:yellow; color:black;">';
                echo'<td>'.$Datas[1].'</td>';
                echo'<td>'.$Datas[2].'</td>';

               echo'</tr>';
              }
              $i++;
             }
        ?>
        </table>
        </div>
    </section>
    <?php
    $Nom=""; 
    $Prenom="";
    $Sexe="";
    $DateNaiss="";
    $LieuNaiss="";
    $Nationalite="";

    if(isset($_GET["num"])){
        $Ds=$Donnee->query("SELECT *FROM enseignants WHERE num='".$_GET["num"]."'");
        foreach($Ds as $Item){
            $Nom= $Item[1];
            $Prenom= $Item[2];
            $Sexe= $Item[3];
            $DateNaiss= $Item[4];
            $LieuNaiss= $Item[5];
            $Nationalite= $Item[6];
        }
    }
    ?>
    <form action="" method="post">
    <?php
      
      if(isset($_POST["modification"])){
        $Res=$Donnee->exec("UPDATE `enseignants` SET `Nom` = '".$_POST["Nom"]."', `Prenom` = '".$_POST["Prenom"]."', `Sexe` = '".$_POST["Sexe"]."', `DateNais` = '".$_POST["DateNaiss"]."', `LieuNais` = '".$_POST["LieuNaiss"]."', `Nationalite` = '".$_POST["Nationalite"]."' WHERE `enseignants`.`Num` = ".$_GET['num'].";");
        if($Res==0){
            echo ' <div class="alert alert-info"> <center><h4>Modification effectuée</h4></center></div>';
        }
    
    }
    ?>
     <?php
      
      if(isset($_POST["suppression"])){
        $Req=$Donnee->exec(" DELETE FROM enseignants WHERE `enseignants`.`Num` = ".$_GET["num"]."");
        if($Req==0){
            echo ' <div class="alert alert-info"> <center><h4>suppression effectuée</h4></center></div>';
        }
    
    }
    ?>
    <div class="col-md-8">
        <label for="">Nom</label>
        <input type="text" name="Nom" value="<?php echo $Nom?>" placeholder="Nom" class="form-control">
        <label for="">Prénom</label>
        <input type="text" name="Prenom" value="<?php echo $Prenom?>" placeholder="Prénom" class="form-control">
        <label for="">Sexe</label>
        <input type="text" name="Sexe" value="<?php echo $Sexe?>" placeholder="Sexe" class="form-control">
        <label for="">Date de Naissance</label>
        <input type="Date" name="DateNaiss" value="<?php echo $DateNaiss?>" placeholder="Date de Naissance" class="form-control">
        <label for="">Lieu de Naissance</label>
        <input type="text" name="LieuNaiss" value="<?php echo $LieuNaiss?>" placeholder="Lieu de Naissance" class="form-control">
        <label for="">Nationalité</label>
        <input type="text" name="Nationalite" value="<?php echo $Nationalite?>" placeholder="Nationalité" class="form-control">
        <br>
        <input type="submit" value="Modifier" name="modification" class="btn btn-warning">
        <input type="submit" value="Supprimer" name="suppression" class="btn btn-danger">
    </div>
    </form>
</body>
</html>