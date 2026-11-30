<?php

use 
    Psr\Container\ContainerInterface,

    Slim\App,

    App\Provider\View\View_Provider,
    App\Provider\DB\DB_Provider;

return function (App $aApp) {

    $cContainer = $aApp -> getContainer();

    $cContainer -> set('view', function(App $aApp, ContainerInterface $ciContainer) {

        $vView = new View_Provider($ciContainer);

        return $vView -> setView();

    });

    $cContainer -> set('db', function(App $aApp, ContainerInterface $ciContainer) {

        $dpDB = new DB_Provider($ciContainer);

        return $dpDB -> setDB();

    });

};
