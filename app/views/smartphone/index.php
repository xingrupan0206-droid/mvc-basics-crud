<?php
// Header includen (HTML <head>, navbar, Bootstrap, etc.)
require_once APPROOT . '/views/includes/header.php';
?>

<!-- 
Voor het centreren van de inhoud gebruiken we Bootstrap:
- container = vaste breedte + padding
- row + d-flex justify-content-center = horizontaal centreren
-->
<div class="container">

    <!-- Terugkoppeling naar de gebruiker -->
    <div class="row mt-3 d-<?= $data['display']; ?> justify-content-center">
        <div class="col-10 text-begin text-primary">
            <div class="alert alert-success" role="alert">
                <?= $data['message']; ?>
            </div>
        </div>
    </div>
    <!-- Knop voor het maken van een nieuw smartphone record -->
    <div class="row mt-3 d-flex justify-content-center">
        <div class="col-10 text-begin text-danger">
            <a href="<?= URLROOT; ?>/SmartphoneController/create" class="btn btn-warning" role="button">Nieuwe
                smartphone
            </a>
        </div>
    </div>

    <!-- Titel rij -->
    <div class="row mt-3 d-flex justify-content-center">
        <div class="col-10">
            <!-- Titel afkomstig uit de controller -->
            <h3><?php echo $data['title']; ?></h3>
        </div>
    </div>

    <!-- Tabel rij -->
    <div class="row mt-3 d-flex justify-content-center">
        <div class="col-10">

            <!-- Bootstrap tabel met strepen -->
            <table class="table table-striped">

                <!-- Tabelkop -->
                <thead>
                    <tr>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Prijs</th>
                        <th>Geheugen</th>
                        <th>Besturingssysteem</th>
                        <th>Schermgrootte</th>
                        <th>Releasedatum</th>
                        <th>MegaPixels</th>
                        <th>Verwijder</th>
                    </tr>
                </thead>

                <!-- Tabelinhoud -->
                <tbody>
                    <?php
                    // Loop door alle smartphones die vanuit de controller zijn meegegeven
                    foreach ($data['result'] as $smartphone):
                        ?>
                        <tr>
                            <td><?= $smartphone->Merk; ?></td>
                            <td><?= $smartphone->Model; ?></td>
                            <td><?= $smartphone->Prijs; ?></td>
                            <td><?= $smartphone->Geheugen; ?></td>
                            <td><?= $smartphone->Besturingssysteem; ?></td>
                            <td><?= $smartphone->Schermgrootte; ?></td>
                            <td><?= $smartphone->Releasedatum; ?></td>
                            <td><?= $smartphone->MegaPixels; ?></td>
                            <td class="text-center">
                                <a href="<?= URLROOT; ?>/SmartphoneController/delete/<?= $smartphone->Id; ?>"
                                    onclick="return confirm('Weet je zeker dat je het wilt verwijderen?');">
                                    <i class="bi bi-trash3-fill text-danger"></i>
                                </a>

                            </td>
                        </tr>
                        <?php
                        // Einde foreach-loop
                    endforeach;
                    ?>
                </tbody>

            </table>

            <!-- Terug-link naar homepage -->
            <a href="<?= URLROOT; ?>/homepages/index">
                <i class="bi bi-arrow-left"></i>
            </a>

        </div>
    </div>
</div>

<?php
// Footer includen (sluit body en html af)
require APPROOT . '/views/includes/footer.php';
?>