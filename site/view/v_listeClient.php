<?php include 'view/header.php'; ?>

<h1 class="mb-4">Liste des clients</h1>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Adresse</th>
            <th>CP</th>
            <th>Ville</th>
            <th>Email</th>
            <th>Date de naissance</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($clients as $c): ?>
        <tr>
            <td><?= $c->getId() ?></td>
            <td><?= $c->getNomCli() ?></td>
            <td><?= $c->getPrenomCli() ?></td>
            <td><?= $c->getAdrCli() ?></td>
            <td><?= $c->getCpCli() ?></td>
            <td><?= $c->getVilleCli() ?></td>
            <td><?= $c->getMelCli() ?></td>
            <td><?= $c->getDateNaisCli() ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include 'view/footer.php'; ?>
