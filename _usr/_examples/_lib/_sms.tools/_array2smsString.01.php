<?php

    /**
     * file di esempio per array2smsString() e smsString2array()
     *
     * Converte un elenco di destinatari dalla forma array, come lo salva la coda sms_out, alla forma stringa che si
     * mostra nelle schede del modulo SM000.sms, e torna indietro. Prova le chiavi numeriche, vuote e uguali al numero,
     * un valore che non è un array, e una stringa con separatori misti, voci vuote e una voce senza numero.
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

    // da array a stringa
    echo 'stringa: ' . array2smsString( array( 'Mario Rossi' => '+393291234567', '+393337654321', '+390511234' => '+390511234', '' => '+393400000000' ) ) . PHP_EOL;
    echo 'non array: ' . array2smsString( '+393291234567' ) . PHP_EOL;

    // da stringa ad array
    $a = smsString2array( 'Mario Rossi <+393291234567>; +393337654321,, <+390511234>, Nessuno <>' );
    foreach( $a as $k => $v ) {
        echo 'voce: ' . $k . ' = ' . $v . PHP_EOL;
    }
    echo 'voci: ' . count( $a ) . PHP_EOL;

    // andata e ritorno
    $o = array( 'Mario Rossi' => '+393291234567', '+393337654321' => '+393337654321' );
    echo 'andata e ritorno: ' . ( smsString2array( array2smsString( $o ) ) === $o ? 'si' : 'no' ) . PHP_EOL;
