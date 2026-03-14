<?php

class TypeModel{

    function __contruct(){
        
    }

    function getAllType(){
        $sql = "SELECT * FROM type" ;
        global $connexion ;
        $result = pg_query($connexion, $sql);
        return $result;
    }

    

}

   
    




?>