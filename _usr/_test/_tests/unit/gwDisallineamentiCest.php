<?php

/**
 * test di _src/_sh/_gw.disallineamenti.sh
 *
 * scritto il 02/12/2026, quando lo script è arrivato su latest da glisweb: lo citavano il capitolo 020, la skill e
 * _docs.check.sh, e lo lancia il controllo dei deploy; qui si provano i tre rami su un deploy temporaneo con lo script e
 * le sue funzioni, senza toccare il deploy vero
 *
 * - su un repository del framework non raccoglie niente;
 * - senza manifest si ferma con exit 1, invece di ripiegare sul confronto per data;
 * - col manifest copia in disallineamenti/<data>/ il file modificato e quello aggiunto, e non quello rimasto uguale
 *
 */

class gwDisallineamentiCest
{

    // radice del deploy temporaneo e sua document root
    private $base;
    private $dev;

    // settaggi pre test
    public function _before(UnitTester $I)
    {
        $this->base = sys_get_temp_dir() . '/glisweb-test-disallineamenti-' . getmypid();
        $this->dev = $this->base . '/dev';
        exec( 'rm -rf ' . escapeshellarg( $this->base ) );
        $radice = realpath( __DIR__ . '/../../../..' );
        foreach( array( '_src/_sh/_lib', '_src/_lib', 'var' ) as $dir ) {
            mkdir( $this->dev . '/' . $dir, 0777, true );
        }
        foreach( array( '_src/_sh/_gw.disallineamenti.sh', '_src/_sh/_lib/_functions.sh' ) as $file ) {
            copy( $radice . '/' . $file, $this->dev . '/' . $file );
        }
        chmod( $this->dev . '/_src/_sh/_gw.disallineamenti.sh', 0755 );
        file_put_contents( $this->dev . '/_src/_lib/_uguale.php', "uguale\n" );
        file_put_contents( $this->dev . '/_src/_lib/_modificato.php', "originale\n" );
    }

    // pulizia post test
    public function _after(UnitTester $I)
    {
        exec( 'rm -rf ' . escapeshellarg( $this->base ) );
    }

    // lancia un comando nella document root temporanea, restituendo exit code e output
    private function lancia( $comando )
    {
        exec( 'cd ' . escapeshellarg( $this->dev ) . ' && TERM=dumb ' . $comando . ' 2>&1', $out, $rc );
        return array( $rc, implode( "\n", $out ) );
    }

    // i file raccolti sotto disallineamenti/, per nome
    private function raccolti()
    {
        $nomi = array();
        if( is_dir( $this->base . '/disallineamenti' ) ) {
            $it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $this->base . '/disallineamenti', FilesystemIterator::SKIP_DOTS ) );
            foreach( $it as $f ) {
                $nomi[] = $f->getFilename();
            }
        }
        sort( $nomi );
        return $nomi;
    }

    // su un repository del framework lo script non raccoglie niente
    public function frameworkNonRaccoglie(UnitTester $I)
    {
        file_put_contents( $this->dev . '/_src/_config.php', "<?php\n" );
        $this->lancia( 'git init -q && git add _src/_config.php && git -c user.email=t@example.invalid -c user.name=t commit -q --no-verify -m base' );
        list( $rc, $out ) = $this->lancia( 'bash _src/_sh/_gw.disallineamenti.sh' );
        $I->assertEquals( 0, $rc );
        $I->assertStringContainsString( 'stai lavorando sul framework', $out );
        $I->assertDirectoryDoesNotExist( $this->base . '/disallineamenti' );
    }

    // senza manifest si ferma, invece di ripiegare sul confronto per data
    public function senzaManifestSiFerma(UnitTester $I)
    {
        list( $rc, $out ) = $this->lancia( 'bash _src/_sh/_gw.disallineamenti.sh' );
        $I->assertEquals( 1, $rc );
        $I->assertStringContainsString( "non c'è", $out );
        $I->assertEquals( array(), $this->raccolti() );
    }

    // col manifest raccoglie il modificato e l'aggiunto, non quello rimasto uguale
    public function manifestRaccoglieDivergenti(UnitTester $I)
    {
        list( $rc, $out ) = $this->lancia( "bash -c '. _src/_sh/_lib/_functions.sh && disallineamenti-manifest'" );
        $I->assertEquals( 0, $rc, $out );
        file_put_contents( $this->dev . '/_src/_lib/_modificato.php', "modificato\n" );
        file_put_contents( $this->dev . '/_src/_lib/_aggiunto.php', "aggiunto\n" );
        list( $rc, $out ) = $this->lancia( 'bash _src/_sh/_gw.disallineamenti.sh' );
        $I->assertEquals( array( '_aggiunto.php', '_modificato.php' ), $this->raccolti(), $out );
    }

}
