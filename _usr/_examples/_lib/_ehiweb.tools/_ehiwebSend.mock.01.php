<?php

    /**
     * file di esempio per ehiwebSend() col finto REST dei test
     *
     * Manda un SMS a https://esempio.test/http/send_sms, che durante i test _src/_config/_595.rest.php fa deviare verso
     * il finto REST ( _usr/_test/_rest.mock.php ), e stampa l'esito. Lo usa _usr/_test/_tests/unit/ehiwebToolsCest.php,
     * che prima prepara una risposta di rifiuto e dopo controlla la richiesta registrata. Fuori dai test l'host
     * esempio.test non esiste e la funzione restituisce false.
     *
     * @file
     *
     */

    // inclusione del framework
    require '../../../../_src/_config.php';

    // output
    header( 'Content-type: text/plain' );

    // invio
    $r = ehiwebSend( 'prova dal test', '329 123 4567', 'utente', 'segreto', 'GlisWeb', NULL, 'https://esempio.test/http/send_sms' );
    echo 'esito: ' . var_export( $r, true ) . PHP_EOL;
