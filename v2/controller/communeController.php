<?php

  

    function listCommune(){
       $result =   getAllCommune(); //model
       require_once './view/list.php'; //view
    }

    function formulaireCommune(){
        require_once './view/add.php'; //view
    }

    function saveCommune(){

        $nom_commune = $_POST['nom_commune'];
        $population = $_POST['population'];
        $geom = $_POST['geom'];
        addCommune($nom_commune,$population,$geom); //model
        header('location:index.php');//view
    
    }

    function removeCommune(){
         $id = $_GET['id'];
         deleteCommune($id); //model
         header('location:index.php'); //view
    }

?>