<?php
class CommuneController{

    private $model ;

    function __construct($model){
        $this->model = $model;
    }


    function listCommune(){
       $result =  $this->model->getAllCommune(); //model
       require_once './view/commune/list.php'; //view
    }

    function formulaireCommune(){
        require_once './view/commune/add.php'; //view
    }

    function saveCommune(){

        $nom_commune = $_POST['nom_commune'];
        $population = $_POST['population'];
        $geom = $_POST['geom'];
         $this->model->addCommune($nom_commune,$population,$geom); //model
        header('location:index.php');//view
    
    }

    function removeCommune(){
         $id = $_GET['id'];
          $this->model->deleteCommune($id); //model
         header('location:index.php'); //view
    }

    function editCommune(){
        $id = $_GET['id'];
        $result = $this->model->getById($id); //MODEL
        require_once './view/commune/edit.php';
    }

    function updateCommune(){
      
        $nom_commune = $_POST['nom_commune'];
        $population = $_POST['population'];
        $geom = $_POST['geom'];
        $id = $_POST['id'];
        $this->model->updateCommune($nom_commune,$population,$geom,$id); //model
        header('location:index.php'); //view

    } 

 }

?>