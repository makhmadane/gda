<?php
    require_once "./Models/Connect_base_donne.php";
    require_once "./models/communeModel.php";
    require_once "./controller/communeController.php";


    if (isset($_GET['page'])) { 

    if($_GET['page'] == 'add') {
        formulaireCommune(); //controller
    }
    if($_GET['page'] == 'save') {
        saveCommune(); //controller
    }
     if($_GET['page'] == 'delete') {  
       removeCommune(); //controller
    }


    }else {
        listCommune(); //controller
    }
    
    



?>
        


    