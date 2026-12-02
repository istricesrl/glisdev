<?php

class smsToolsCest
{

    // string2smsNumber() -> più, doppio zero, 39 senza prefisso, numero italiano, fisso, valore senza cifre
    public function string2smsNumber(UnitTester $I)
    {
        $I->amOnPage('/_usr/_examples/_lib/_sms.tools/_string2smsNumber.01.php');
        $I->see('piu: +393291234567');
        $I->see('doppio zero: +442012345678');
        $I->see('con il 39: +393291234567');
        $I->see('italiano: +393291234567');
        $I->see('fisso: +39051123456');
        $I->see('senza cifre: false');
    }

    // array2smsString() e smsString2array() -> conversione nei due versi, voci vuote saltate, andata e ritorno
    public function array2smsString(UnitTester $I)
    {
        $I->amOnPage('/_usr/_examples/_lib/_sms.tools/_array2smsString.01.php');
        // le parentesi angolari nel testo non arrivano a see(), che legge la pagina come HTML
        $I->seeInSource('stringa: Mario Rossi <+393291234567>, +393337654321, +390511234, +393400000000');
        $I->see('non array: +393291234567');
        $I->see('voce: Mario Rossi = +393291234567');
        $I->see('voce: +393337654321 = +393337654321');
        $I->see('voce: +390511234 = +390511234');
        $I->see('voci: 3');
        $I->see('andata e ritorno: si');
    }

    // queueSmsFromTemplate() -> un template di tipo non supportato non accoda niente e restituisce NULL
    public function queueSmsFromTemplate(UnitTester $I)
    {
        $I->amOnPage('/_usr/_examples/_lib/_sms.tools/_queueSmsFromTemplate.01.php');
        $I->see('tipo non supportato: NULL');
    }

}
