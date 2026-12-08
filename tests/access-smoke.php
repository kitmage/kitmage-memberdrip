<?php
// Standalone smoke test for the countdown helper, no WordPress installation required.
define( 'ABSPATH', __DIR__ );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );
function add_action( ...$args ) {}
function __( $value, $domain = '' ) { return $value; }
function _n( $one, $many, $number, $domain = '' ) { return $number === 1 ? $one : $many; }
require __DIR__ . '/../includes/grid.php';

$now = 1700000000;
$cases = array(
    -1 => 'Awaiting publication',
    0 => 'Awaiting publication',
    1 => 'Available in less than an hour',
    3599 => 'Available in less than an hour',
    3600 => 'Available in 1 hour',
    3601 => 'Available in 2 hours',
    86399 => 'Available in 24 hours',
    86400 => 'Available in 1 day',
    86401 => 'Available in 2 days',
    604800 => 'Available in 7 days',
);
foreach ( $cases as $seconds => $expected ) {
    $actual = kmsc_countdown( $now + $seconds, $now );
    if ( $actual !== $expected ) {
        fwrite( STDERR, "$seconds: expected $expected; got $actual\n" );
        exit( 1 );
    }
}
if ( kmsc_countdown( $now + 3600, $now, 'Opens in' ) !== 'Opens in 1 hour' ) {
    exit( 1 );
}
echo "Countdown smoke tests passed.\n";
