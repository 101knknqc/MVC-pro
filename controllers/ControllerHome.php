<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Catalogue.php';

class ControllerHome extends Controller
{
    public function __construct(array $url)
    {
        $items = [];
        $databaseAvailable = false;
        try {
            $items = (new Catalogue())->latest(12);
            $databaseAvailable = true;
        } catch (Throwable $e) {
            // L'accueil reste consultable avant l'import du schéma SQL.
        }

        $view = new View('Home');
        $view->generate([
            'items' => $items,
            'databaseAvailable' => $databaseAvailable
        ], true, 'Accueil');
    }
}
