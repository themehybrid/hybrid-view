<?php

use Hybrid\Core\Application;
use Hybrid\Events\Dispatcher;
use Hybrid\Filesystem\Filesystem;
use Hybrid\View\Contracts\Factory as FactoryContract;
use Hybrid\View\Contracts\View as ViewContract;
use Hybrid\View\Factory;
use Hybrid\View\FileViewFinder;
use Hybrid\View\ViewServiceProvider;

beforeEach( function () {
    $this->dir = sys_get_temp_dir() . '/hybrid-view-' . bin2hex( random_bytes( 4 ) );
    mkdir( $this->dir . '/views', 0777, true );
    file_put_contents( $this->dir . '/views/hello.php', 'Hello <?= $name ?>' );
} );

afterEach( function () {
    unlink( $this->dir . '/views/hello.php' );
    rmdir( $this->dir . '/views' );
    rmdir( $this->dir );
} );

it( 'renders a view through the contract the provider registers', function () {
    $app = new Application( $this->dir );
    $app->instance( 'files', new Filesystem() );
    $app->instance( 'events', new Dispatcher( $app ) );
    $app->instance( 'config', [ 'view.paths' => [ $this->dir . '/views' ] ] );
    ( new ViewServiceProvider( $app ) )->register();

    $factory = $app->make( FactoryContract::class );
    $view    = $factory->make( 'hello', [ 'name' => 'Ann' ] );

    expect( $factory )->toBeInstanceOf( Factory::class )
        ->and( $view )->toBeInstanceOf( ViewContract::class )
        ->and( $view->render() )->toBe( 'Hello Ann' );
} );

it( 'resolves namespace hints and keeps a path that does not exist', function ( string $method ) {
    $finder = new FileViewFinder( new Filesystem(), [] );
    $finder->{$method}( 'shop', [ $this->dir . '/views/../views', '/no/such/folder' ] );

    expect( $finder->getHints()['shop'] )->toBe( [ realpath( $this->dir . '/views' ), '/no/such/folder' ] );
} )->with( [ 'addNamespace', 'prependNamespace', 'replaceNamespace' ] );
