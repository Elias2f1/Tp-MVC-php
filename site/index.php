<?php
//require_once 'controller/ClientController.class.php';
require_once 'controller/especeController.class.php';

$action = $_GET['action'] ?? 'especes';

switch ($action) {
    case 'clients':
        $controller = new ClientController();
        $controller->afficherListe();
        break;

    case 'especes':
        $controller = new EspeceController();
        $controller->afficherListe();
        break;

    default:
        echo "Action non reconnue.";
}
