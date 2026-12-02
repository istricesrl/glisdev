<?php

    /**
     * test del task tmp.clean
     *
     * scritto il 02/12/2026, quando il task è arrivato su latest da glisweb: il pulsante di _strumenti.php lo chiamava e
     * qui non c'era; il task svuota tmp/ ma salta il cestino tmp/.garbage/, che ha un termine suo e lo svuota garbage.clean
     *
     * il file di prova di tmp/ si chiama TEST-E2E-<pid>.txt; il task toglie anche il resto di tmp/, che è il suo lavoro
     *
     */

    class tmpCleanCest {

        // file di prova in tmp/ e nel cestino
        protected $temporaneo;
        protected $cestinato;

        // creazione dei file di prova
        public function _before( BackendTester $I ) {

            $this->temporaneo = DIR_TMP . 'TEST-E2E-' . getmypid() . '.txt';
            $this->cestinato = DIR_TMP_GARBAGE . date( 'Ymd' ) . '/var/uploads/TEST-E2E-' . getmypid() . '.txt';

            checkFile( $this->temporaneo );
            checkFile( $this->cestinato );

        }

        // pulizia dopo il test; la cache di stat() di PHP non sa cosa ha tolto il processo di Apache
        public function _after( BackendTester $I ) {

            clearstatcache();

            foreach( array( $this->temporaneo, $this->cestinato ) as $f ) {
                if( file_exists( $f ) ) {
                    deleteFile( $f );
                }
            }

        }

        // il file di tmp/ sparisce, quello del cestino resta
        public function tmpSvuotataCestinoTenuto( BackendTester $I ) {

            $I->amLoggedInAs( 'roots' );
            $I->amOnPage( '/task/tmp.clean' );
            $I->see( 'esito' );

            clearstatcache();
            $I->assertFileDoesNotExist( $this->temporaneo );
            $I->assertFileExists( $this->cestinato );

        }

    }
