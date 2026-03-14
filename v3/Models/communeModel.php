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

    function addCommune($nom_commune,$population,$geom,$type_id){
        global $connexion;
        $sql = "INSERT INTO commune(nom_commune,population,geom,id_type)
         values('$nom_commune',$population,$geom, $type_id)" ;
        pg_query($connexion, $sql);
    }

    function deleteCommune($id){
        $sql = "DELETE FROM commune WHERE id = $id" ;
        global $connexion ;
        $result = pg_query($connexion, $sql);
    }

    function getAllCommune(){
        $sql = "SELECT commune.id, commune.nom_commune,commune.population, commune.geom,
         type.libelle  FROM commune  INNER JOIN  type  ON commune.id_type = type.id " ;
        global $connexion ;
        $result = pg_query($connexion, $sql);
        return $result;
    }

}

   
    




?>