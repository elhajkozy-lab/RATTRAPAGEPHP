<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Colis</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<?php   
$tabcolis = [];
 
if (file_exists("colis.json")) {
    $jsonFileContent = file_get_contents("colis.json");
    $tabcolis = json_decode($jsonFileContent, true);
    if (!$tabcolis) {
        $tabcolis = [];
    }
}
$statusCount = [
    "En cours de livraison" => 0,
    "Livré" => 0,
    "En attente" => 0
];
if (isset($_POST['btnAjout'])) {
    $NumColis = $_POST['NumColis'];
    $Destinataire = $_POST['Destinataire'];
    $Adresse = $_POST['Adresse'];
    $Status = $_POST['Status'];

    $colis = [
        "NumColis" => $NumColis,
        "Destinataire" => $Destinataire,
        "Adresse" => $Adresse,
        "Status" => $Status
    ];

    $tabcolis[] = $colis;

    file_put_contents("colis.json", json_encode($tabcolis, JSON_PRETTY_PRINT));
    header("location: colis.php");
}
foreach ($tabcolis as $colis) {
    $statut = $colis['statut'];
    if ($statut == "En attente") {
        $statutsCount["En attente"]++;
    } else if ($statut == "En cours") {
        $statutsCount["En cours"]++;
    } else if ($statut == "Livre") {
        $statutsCount["Livre"]++;
    }
}
?>

<body>
   <h1 class="text-center">Suivi des Colis</h1> 
   <div class="container">
    <div class="row">
        <div class="col-md-6">
            <h2>Ajouter un Colis</h2>
            <form method="POST" action="">
                <div class="card-header bg-primary text-white">Ajouter un Colis</div>
                <div class="card-body">

        <label>Numéro de suivi:</label>
        <input type="text" name="NumColis" class="form-control" required>

        <label classe="mt-2">Client:</label>
        <input type="text" name="client" class="form-control" required

        <label classe="mt-2">Telephone:</label>
        <input type="text" name="telephone" class="form-control" required>

        <label classe="mt-2">Description:</label>
        <input type="text" name="description" class="form-control" required>

        <label classe="mt-2">Status:</label>
        <select name="Status" class="form-control" required>
            <option value="" disabled selected>-- Choisir un statut --</option>
            <option value="En cours de livraison">En cours de livraison</option>
            <option value="Livré">Livré</option>
            <option value="En attente">En attente</option>
        </select>
        <button type="submit" name="btnAjout" class="btn btn-primary mt-3">Ajouter</button>
                </div>
            </form>
        </div>
        </div>
        <div class="col-md-8">
<div class="card">
<div class="card-header bg-primary text-white">Liste des colis</div>
<div class="card-body">
<table class="table table-bordered">
    <<tr>
    <th>#</th>
    <th>Numero de suivi</th>
    <th>Client</th>
    <th>Telephone</th>
    <th>Description</th>
    <th>Statut</th>
</tr>
        <?php foreach ($tabcolis as $colis) { ?>
            <tr>
                <td><?= $colis['NumColis'] ?></td>
                <td><?= $colis['client'] ?></td>
                <td><?= $colis['telephone'] ?></td>
                <td><?= $colis['description'] ?></td>
                <td><?= $colis['Status'] ?></td>
            </tr>
        <?php } ?>
    </tbody>
</body>
</html>