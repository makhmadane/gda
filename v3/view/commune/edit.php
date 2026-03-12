

<form action="?page=update" method="POST">
     <input type="text" name="id" value="<?= $result[0] ?>" hidden>
    <label>Nom_commune</label>
    <input type="text" name="nom_commune" value="<?= $result[1] ?>" class="form-control">

    <label>population</label>
    <input type="number" name="population" value="<?= $result[2] ?>" class="form-control">

    <label>Geom</label>
    <input type="number" name="geom" value="<?= $result[3] ?>" class="form-control">

    <button type="submit" name = "submit" class="btn btn-primary">Modifier</button>

</form>