<?php

namespace KlicBook;

use KlicBook\Product\Taxonomies;
use KlicBook\Product\Metadata;
use KlicBook\Product\Templates;
use KlicBook\Product\Archives;
use KlicBook\Product\Fields;
use KlicBook\Product\Assets;

class Plugin {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->init();
    }

    private function init(): void {

        add_action( 'plugins_loaded', function () {
            new Taxonomies();
            new Metadata();
            new Templates();
            new Archives();
            new Fields();
            new Assets();
        } );
    }
}