<?php

class CommunneModel{

    function __contruct(){
        
    }

    function updateCommune($nom_commune,$population,$geom,$id){
        global $connexion ;
        $sql = "UPDATE commune SET nom_commune = '$nom_commune', population = $population,
        geom = $geom where id = $id";
        pg_query($connexion, $sql);
    }

    function getById($id){
        global $connexion ;
        $sql = "SELECT * FROM commune  where id = $id" ;
        $result = pg_query($connexion, $sql);
        return  pg_fetch_row($result);
    }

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

}

   
    




?>