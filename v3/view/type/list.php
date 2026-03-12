

<a class="btn btn-primary" >Ajouter</a> 

<table class="table table-dark table-striped-columns mt-5" >
    <tr>
        <td>id</td>
        <td>Libelle</td>
         <td>Action(s)</td>
    </tr>


         <?php
          foreach (pg_fetch_all($result,PGSQL_ASSOC) as $row) { ?>
              <tr>
        <td> <?=  $row['id'] ?> </td>
        <td> <?=  $row['libelle'] ?> </td>
        
        <td>
            <a class="btn btn-success" href="?page=edit&id=<?=  $row['id'] ?>">Modifier</a>

            <a  class="btn btn-danger" href= "?page=delete&id=<?=  $row['id'] ?>" >Supprimer </a>
        </td>

              </tr>


          <?php } 
          
          ?>


</table>

