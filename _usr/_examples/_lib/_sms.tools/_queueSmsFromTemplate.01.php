<?php

    /**
     * file di esempio per queueSmsFromTemplate()
     *
     * Chiama la funzione con un template di tipo non supportato, che deve restituire NULL senza accodare niente: per
     * questo come connessione si passa NULL, che queueSms() non arriva mai a usare. L'accodamento vero scrive nella
     * tabella sms_out ed è provato dall'esempio di _ehiweb.tools.
     *
     * Non usa la rete e non scrive nel database; scrive l'errore nel log sms.
     *
     * @file
     *
     */

    // inclusione del framework
    require '../../../../_src/_config.php';

    // output
    header( 'Content-type: text/plain' );

    // template di tipo non supportato
    $t = array(
        'type' => 'html',
        'it-IT' => array(
            'from' => array( 'GlisWeb' => '+393291234567' ),
            'testo' => 'ciao {{ nome }}'
        )
    );

    // accodamento
    $r = queueSmsFromTemplate( NULL, $t, array( 'nome' => 'Mario' ), time(), '+393337654321' );
    echo 'tipo non supportato: ' . ( $r === NULL ? 'NULL' : var_export( $r, true ) ) . PHP_EOL;
