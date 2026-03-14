<?php
class CommuneController{

    private $model ;
    private $modelType;

    function __construct($model, $modelType){
        $this->model = $model;
        $this->modelType = $modelType;
    }


    function listCommune(){
       $result =  $this->model->getAllCommune(); //model
       require_once './view/commune/list.php'; //view
    }

    function formulaireCommune(){
        $types = $this->modelType->getAllType();
        require_once './view/commune/add.php'; //view
    }

    function saveCommune(){

        $nom_commune = $_POST['nom_commune'];
        $population = $_POST['population'];
        $geom = $_POST['geom'];
        $type_id = $_POST['type_id'];
        $this->model->addCommune($nom_commune,$population,$geom,$type_id); //model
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
        $types = $this->modelType->getAllType();
        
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