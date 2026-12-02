<?php

    /**
     * file di esempio per skebbySend() col finto REST dei test
     *
     * Manda due SMS all'API di https://esempio.test/API/v1.0/REST/, che durante i test _src/_config/_595.rest.php fa
     * deviare verso il finto REST ( _usr/_test/_rest.mock.php ), e stampa gli esiti: il primo a un destinatario valido,
     * il secondo a un destinatario senza cifre, che dopo il login non deve mandare niente. Lo usa
     * _usr/_test/_tests/unit/skebbyToolsCest.php, che prima prepara le risposte del login e dell'invio e dopo controlla
     * le richieste registrate. Fuori dai test l'host esempio.test non esiste e la funzione restituisce false.
     *
     * @file
     *
     */

    // inclusione del framework
    require '../../../../_src/_config.php';

    // output
    header( 'Content-type: text/plain' );

    // invio a un destinatario valido
    $r = skebbySend( 'prova dal test', '329 123 4567', 'utente', 'segreto', array( 'GlisWeb' => '' ), 'TI', 'https://esempio.test/API/v1.0/REST/' );
    echo 'esito: ' . var_export( $r, true ) . PHP_EOL;

    // invio a un destinatario senza cifre
    $r = skebbySend( 'prova dal test', 'nessuno', 'utente', 'segreto', 'GlisWeb', 'TI', 'https://esempio.test/API/v1.0/REST/' );
    echo 'senza cifre: ' . var_export( $r, true ) . PHP_EOL;
