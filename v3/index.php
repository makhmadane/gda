<?php
    require_once "./Models/Connect_base_donne.php";
    require_once "./models/typeModel.php";
    require_once "./models/communeModel.php";
    require_once "./controller/communeController.php";
    require_once "./controller/TypeController.php";
    require_once "./view/header.php";

    $model = new CommunneModel();
    $modelType = new TypeModel();
    $controller = new CommuneController($model, $modelType);
    $controllerType = new TypeController($modelType);

   if (isset($_GET['page'])) { 

      //routes pour commune
      if($_GET['page'] == 'add') {
         $controller->formulaireCommune(); //controller
      }
      if($_GET['page'] == 'save') {
         $controller->saveCommune(); //controller
      }
      if($_GET['page'] == 'delete') {  
         $controller->removeCommune(); //controller
      }
      if($_GET['page'] == 'edit') {  
         $controller->editCommune();
      }
      if($_GET['page'] == 'update') {  
         $controller->updateCommune();
      }
      if($_GET['page'] == 'listCommune'){
         $controller->listCommune();
      }

      //routes pour type
      if($_GET['page'] == 'listType'){
         $controllerType->listType();
      }
      


   }else {
       $controller->listCommune(); //controller
   }
    
    
   require_once "./view/footer.php" 


?>
        


    