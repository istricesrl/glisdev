<?php

    /**
     * file di esempio per string2smsNumber()
     *
     * Normalizza alcuni numeri scritti nei modi in cui arrivano dai form: con il più davanti, con il doppio zero, con
     * il 39 senza prefisso, senza prefisso, con spazi e punteggiatura, e un valore senza cifre che deve dare false.
     *
     * Non usa la rete e non scrive niente.
     *
     * @file
     *
     */

    // inclusione del framework
    require '../../../../_src/_config.php';

    // output
    header( 'Content-type: text/plain' );

    // numeri di prova
    $numeri = array(
        'piu' => '+39 329 123 4567',
        'doppio zero' => '0044 20 1234 5678',
        'con il 39' => '393291234567',
        'italiano' => '(329) 123.45.67',
        'fisso' => '051 123456',
        'senza cifre' => 'nessuno'
    );

    // normalizzazione
    foreach( $numeri as $caso => $numero ) {
        $r = string2smsNumber( $numero );
        echo $caso . ': ' . ( $r === false ? 'false' : $r ) . PHP_EOL;
    }
