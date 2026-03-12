<?php
class TypeController{

    private $model ;

    function __construct($model){
        $this->model = $model;
    }


    function listType(){
       $result =  $this->model->getAllType(); //model
       require_once './view/type/list.php'; //view
    }

   

 }

?>