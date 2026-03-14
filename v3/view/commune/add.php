

<form action="?page=save" method="POST">
    <label>Nom_commune</label>
    <input type="text" name="nom_commune" class="form-control">

    <label>population</label>
    <input type="number" name="population" class="form-control">

    <label>Geom</label>
    <input type="number" name="geom" class="form-control">

    <label for="">Type</label>
    <select name="type_id"  class="form-control">
        <?php  foreach (pg_fetch_all($types,PGSQL_ASSOC) as $t) {  ?>
            <option value="<?= $t['id'] ?>"><?= $t['libelle'] ?></option>
        <?php } ?>
    </select>

    <button type="submit" name = "submit" class="btn btn-success">Ajouter</button>

</form>
