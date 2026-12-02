<?php

class ehiwebToolsCest
{

    // settaggi pre test
    public function _before(UnitTester $I)
    {
        \Helper\RestMock::pulisci();
    }

    // ehiwebSend() -> senza destinatari, o con un destinatario senza cifre, non manda niente e restituisce false
    public function ehiwebSend(UnitTester $I)
    {
        $I->amOnPage('/_usr/_examples/_lib/_ehiweb.tools/_ehiwebSend.01.php');
        $I->see('nessun destinatario: false');
        $I->see('senza cifre: false');
    }

    // ehiwebSend() con un rifiuto del provider -> una sola POST all'URL dato, e restituisce false
    public function ehiwebSendRifiutato(UnitTester $I)
    {
        $I->assertTrue( \Helper\RestMock::attivo(), 'il finto REST lo avvia _src/_sh/_codeception.run.sh' );
        \Helper\RestMock::risposta( 'POST', '#^/http/send_sms$#', '-ERR credenziali non valide', 401, 'esempio.test' );
        $I->amOnPage('/_usr/_examples/_lib/_ehiweb.tools/_ehiwebSend.mock.01.php');
        $I->see('esito: false');
        $richieste = \Helper\RestMock::richieste( 'POST', '#^/http/send_sms$#', 'esempio.test' );
        $I->assertCount( 1, $richieste );
    }

    // settaggi post test
    public function _after(UnitTester $I)
    {
        \Helper\RestMock::pulisci();
    }

}
