<?php

    /**
     * file di esempio per ehiwebSend()
     *
     * Chiama la funzione nei due casi in cui si ferma prima di mandare: un array di destinatari vuoto, e un
     * destinatario che non contiene cifre e che string2smsNumber() scarta. In tutti e due deve restituire false.
     *
     * Non usa la rete e non scrive niente; scrive gli avvisi nel log ehiweb.
     *
     * @file
     *
     */

    // inclusione del framework
    require '../../../../_src/_config.php';

    // output
    header( 'Content-type: text/plain' );

    // nessun destinatario
    echo 'nessun destinatario: ' . var_export( ehiwebSend( 'prova', array(), 'utente', 'segreto' ), true ) . PHP_EOL;

    // destinatario senza cifre
    echo 'senza cifre: ' . var_export( ehiwebSend( 'prova', 'nessuno', 'utente', 'segreto' ), true ) . PHP_EOL;
