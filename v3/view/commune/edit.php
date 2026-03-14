

<form action="?page=update" method="POST">
     <input type="text" name="id" value="<?= $result[0] ?>" hidden>
    <label>Nom_commune</label>
    <input type="text" name="nom_commune" value="<?= $result[1] ?>" class="form-control">

    <label>population</label>
    <input type="number" name="population" value="<?= $result[2] ?>" class="form-control">

    <label>Geom</label>
    <input type="number" name="geom" value="<?= $result[3] ?>" class="form-control">

    <label for="">Type</label>
    <select name="type_id"  class="form-control">
        <?php  foreach (pg_fetch_all($types,PGSQL_ASSOC) as $t) {  ?>
            <option <?php echo ($t['id'] == $result[4]) ? 'selected': '' ?> value="<?= $t['id'] ?>"><?= $t['libelle'] ?></option>
        <?php } ?>
    </select>

    <button type="submit" name = "submit" class="btn btn-primary">Modifier</button>

</form>