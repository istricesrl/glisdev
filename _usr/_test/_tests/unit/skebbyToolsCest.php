<?php

class skebbyToolsCest
{

    // settaggi pre test
    public function _before(UnitTester $I)
    {
        \Helper\RestMock::pulisci();
    }

    // skebbySend() -> login, poi una POST con destinatari normalizzati e mittente preso dall'array; senza cifre non manda
    public function skebbySend(UnitTester $I)
    {
        $I->assertTrue( \Helper\RestMock::attivo(), 'il finto REST lo avvia _src/_sh/_codeception.run.sh' );
        \Helper\RestMock::risposta( 'GET', '#^/API/v1\.0/REST/login$#', 'chiave;sessione', 200, 'esempio.test' );
        \Helper\RestMock::risposta( 'POST', '#^/API/v1\.0/REST/sms$#', array( 'result' => 'OK' ), 200, 'esempio.test' );
        $I->amOnPage('/_usr/_examples/_lib/_skebby.tools/_skebbySend.mock.01.php');
        $I->see('esito: true');
        $I->see('senza cifre: false');
        $I->assertCount( 2, \Helper\RestMock::richieste( 'GET', '#^/API/v1\.0/REST/login$#', 'esempio.test' ) );
        $richieste = \Helper\RestMock::richieste( 'POST', '#^/API/v1\.0/REST/sms$#', 'esempio.test' );
        $I->assertCount( 1, $richieste );
        $I->assertEquals( array( '+393291234567' ), $richieste[0]['corpo']['recipient'] );
        $I->assertEquals( 'prova dal test', $richieste[0]['corpo']['message'] );
        $I->assertEquals( 'GlisWeb', $richieste[0]['corpo']['sender'] );
    }

    // skebbySend() con il login rifiutato -> non manda niente e restituisce false
    public function skebbySendLoginRifiutato(UnitTester $I)
    {
        \Helper\RestMock::risposta( 'GET', '#^/API/v1\.0/REST/login$#', 'credenziali non valide', 401, 'esempio.test' );
        $I->amOnPage('/_usr/_examples/_lib/_skebby.tools/_skebbySend.mock.01.php');
        $I->see('esito: false');
        $I->see('senza cifre: false');
        $I->assertCount( 0, \Helper\RestMock::richieste( 'POST', '#^/API/v1\.0/REST/sms$#', 'esempio.test' ) );
    }

    // settaggi post test
    public function _after(UnitTester $I)
    {
        \Helper\RestMock::pulisci();
    }

}
