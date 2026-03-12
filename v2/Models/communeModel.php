<?php


    function addCommune($nom_commune,$population,$geom){
        global $connexion;
        $sql = "INSERT INTO commune(nom_commune,population,geom) values('$nom_commune',$population,$geom)" ;
        pg_query($connexion, $sql);
    }

    function deleteCommune($id){
        $sql = "DELETE FROM commune WHERE id = $id" ;
        global $connexion ;
        $result = pg_query($connexion, $sql);
    }

    function getAllCommune(){
        $sql = "SELECT * FROM commune " ;
        global $connexion ;
        $result = pg_query($connexion, $sql);
        return $result;
    }
   
    




?>