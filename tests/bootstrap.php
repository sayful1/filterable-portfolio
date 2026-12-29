<?php

$tests_dir = getenv( 'WP_TESTS_DIR' );
if ( ! $tests_dir ) {
	$tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( $tests_dir . '/includes/functions.php' ) ) {
	throw new RuntimeException( 'WordPress tests library not found. Set WP_TESTS_DIR to a WordPress test suite directory.' );
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
require_once $tests_dir . '/includes/functions.php';

$config_file = getenv( 'WP_TESTS_CONFIG_FILE_PATH' );
if ( $config_file && ! defined( 'WP_TESTS_CONFIG_FILE_PATH' ) ) {
	define( 'WP_TESTS_CONFIG_FILE_PATH', $config_file );
}

tests_add_filter( 'muplugins_loaded', function () {
	require_once dirname( __DIR__ ) . '/filterable-portfolio.php';
} );

require $tests_dir . '/includes/bootstrap.php';