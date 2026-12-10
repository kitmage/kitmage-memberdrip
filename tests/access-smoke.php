<?php
// Standalone smoke tests for countdowns and parent access, no WordPress installation required.
define( 'ABSPATH', __DIR__ );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );
function add_action( ...$args ) {}
function __( $value, $domain = '' ) { return $value; }
function _n( $one, $many, $number, $domain = '' ) { return $number === 1 ? $one : $many; }
$mock_posts = array();
$mock_logged_in = false;
$mock_read = array();
function get_post( $id ) { return $GLOBALS['mock_posts'][$id] ?? null; }
function post_password_required( $post ) { return ! empty( $post->password_required ); }
function is_post_type_viewable( $type ) { return in_array( $type, array( 'seasonal_experience', 'product' ), true ); }
function is_post_publicly_viewable( $post ) { return $post->post_status === 'publish' && is_post_type_viewable( $post->post_type ); }
function is_user_logged_in() { return $GLOBALS['mock_logged_in']; }
function current_user_can( $capability, $id ) { return $capability === 'read_post' && in_array( $id, $GLOBALS['mock_read'], true ); }
function nocache_headers() {}
function absint( $value ) { return abs( (int) $value ); }
function wp_unslash( $value ) { return $value; }
function wp_send_json_error( $data, $status ) { throw new RuntimeException( 'HTTP ' . $status ); }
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

foreach ( array( 1 => 'publish', 2 => 'private', 3 => 'draft', 4 => 'future', 5 => 'private', 6 => 'publish', 7 => 'private' ) as $id => $status ) {
    $mock_posts[$id] = (object) array(
        'ID' => $id,
        'post_status' => $status,
        'post_type' => $id === 5 ? 'internal_type' : 'seasonal_experience',
        'password_required' => in_array( $id, array( 6, 7 ), true ),
    );
}
function expect_parent( $id, $allowed ) {
    if ( (bool) kmsc_visible_parent( $id ) !== $allowed ) {
        fwrite( STDERR, "Unexpected access for parent $id\n" );
        exit( 1 );
    }
}
expect_parent( 1, true );
expect_parent( 2, false );
$mock_read = array( 2, 3, 4, 5, 6, 7 );
expect_parent( 2, false ); // Authentication is required even if a capability filter grants read.
$mock_logged_in = true;
expect_parent( 2, true );
foreach ( array( 3, 4, 5, 6, 7, 999 ) as $id ) {
    expect_parent( $id, false );
}
$mock_read = array();
expect_parent( 2, false );
$_POST = array( 'parent' => '2', 'ids' => '10' );
foreach ( array( false, true ) as $logged_in ) {
    $mock_logged_in = $logged_in;
    try {
        kmsc_check_release();
        fwrite( STDERR, "Unauthorized release request was not denied\n" );
        exit( 1 );
    } catch ( RuntimeException $error ) {
        if ( $error->getMessage() !== 'HTTP 404' ) {
            throw $error;
        }
    }
}
echo "Parent access smoke tests passed.\n";

 
// Metadata shortcode smoke tests.
function add_shortcode( $tag, $callback ) { $GLOBALS['mock_shortcodes'][$tag] = $callback; }
function shortcode_atts( $defaults, $atts, $tag = '' ) { return array_merge( $defaults, array_intersect_key( $atts, $defaults ) ); }
function get_the_title( $post ) { return 'Week <One>'; }
function is_protected_meta( $key, $type ) { return $key === 'protected'; }
function get_post_meta( $id, $key, $single ) {
    $values = array( 'subtitle' => 'Rest & wonder', 'description' => 'Custom description', 'short_description' => 'Custom short description', 'zero' => '0', 'array' => array( 'a' ), '_secret' => 'hidden', 'protected' => 'hidden' );
    return $values[$key] ?? '';
}
function esc_html( $value ) { return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $value ) { return $value; }
function get_permalink( $post ) { return 'https://example.test/?p=' . $post->ID; }
require __DIR__ . '/../includes/magic-meta.php';
function expect_meta( $atts, $expected ) {
    $actual = kmsc_magic_meta( $atts );
    if ( $actual !== $expected ) {
        fwrite( STDERR, 'Unexpected shortcode result: ' . var_export( $actual, true ) . "\n" );
        exit( 1 );
    }
}
if ( ( $mock_shortcodes['magic_meta'] ?? '' ) !== 'kmsc_magic_meta' ) {
    exit( 1 );
}
expect_meta( array( 'id' => '1', 'key' => 'title' ), 'Week &lt;One&gt;' );
expect_meta( array( 'id' => '1', 'key' => 'post_title', 'link' => 'yes' ), '<a href="https://example.test/?p=1">Week &lt;One&gt;</a>' );
expect_meta( array( 'id' => '1', 'key' => 'subtitle' ), 'Rest &amp; wonder' );
expect_meta( array( 'id' => '1', 'key' => 'zero' ), '0' );
foreach ( array( 'missing', 'array', '_secret', 'protected', '' ) as $key ) {
    expect_meta( array( 'id' => '1', 'key' => $key ), '' );
}
foreach ( array( '', '0', '-1', '1x', '999', '2', '3', '4', '5', '6', '7' ) as $id ) {
    expect_meta( array( 'id' => $id, 'key' => 'title', 'link' => 'yes' ), '' );
}
$mock_logged_in = true;
$mock_read = array( 2 );
expect_meta( array( 'id' => '2', 'key' => 'subtitle' ), 'Rest &amp; wonder' );
if ( ! defined( 'DONOTCACHEPAGE' ) || ! DONOTCACHEPAGE ) {
    exit( 1 );
}
echo "Metadata shortcode smoke tests passed.\n";

 
// Featured image shortcode smoke tests.
function get_intermediate_image_sizes() { return array( 'thumbnail', 'medium', 'medium_large', 'large', 'custom-card' ); }
function get_the_post_thumbnail( $post, $size ) {
    $GLOBALS['mock_thumbnail_calls'][] = array( $post->ID, $size );
    if ( ! in_array( $post->ID, array( 1, 2, 8 ), true ) ) {
        return '';
    }
    return '<img src="https://example.test/' . $size . '.jpg" alt="Example" srcset="https://example.test/image.jpg 640w" />';
}
function mock_image( $size ) {
    return '<img src="https://example.test/' . $size . '.jpg" alt="Example" srcset="https://example.test/image.jpg 640w" />';
}
$mock_posts[8] = (object) array( 'ID' => 8, 'post_status' => 'publish', 'post_type' => 'seasonal_experience', 'post_password' => 'password' );
$mock_posts[9] = (object) array( 'ID' => 9, 'post_status' => 'publish', 'post_type' => 'seasonal_experience' );
$mock_thumbnail_calls = array();
expect_meta( array( 'id' => '1', 'key' => 'featured_image' ), mock_image( 'large' ) );
foreach ( array( 'thumbnail', 'medium', 'medium_large', 'large', 'full', 'custom-card' ) as $size ) {
    expect_meta( array( 'id' => '1', 'key' => 'featured_image', 'size' => $size ), mock_image( $size ) );
}
expect_meta( array( 'id' => '1', 'key' => 'featured_image', 'size' => 'invalid' ), mock_image( 'large' ) );
expect_meta( array( 'id' => '1', 'key' => 'featured_image', 'size' => 'medium', 'link' => 'yes' ), '<a href="https://example.test/?p=1">' . mock_image( 'medium' ) . '</a>' );
expect_meta( array( 'id' => '1', 'key' => 'title', 'size' => 'medium' ), 'Week &lt;One&gt;' );
expect_meta( array( 'id' => '9', 'key' => 'featured_image', 'link' => 'yes' ), '' );
expect_meta( array( 'id' => '2', 'key' => 'featured_image' ), mock_image( 'large' ) );
expect_meta( array( 'id' => '8', 'key' => 'featured_image' ), mock_image( 'large' ) );
$mock_logged_in = false;
$calls_before = count( $mock_thumbnail_calls );
foreach ( array( 2, 3, 4, 5, 6, 7, 999 ) as $id ) {
    expect_meta( array( 'id' => (string) $id, 'key' => 'featured_image', 'link' => 'yes' ), '' );
}
if ( count( $mock_thumbnail_calls ) !== $calls_before ) {
    exit( 1 );
}
expect_meta( array( 'id' => '1', 'key' => '_thumbnail_id' ), '' );
echo "Featured image shortcode smoke tests passed.\n";


// Product description shortcode smoke tests (WordPress formatting functions are mocked).
function wpautop( $value ) {
    return '<p>' . $value . '</p>';
}
function wp_kses_allowed_html( $context ) {
    return array( 'p' => array(), 'strong' => array(), 'a' => array( 'href' => true ) );
}
function wp_kses( $value, $allowed ) {
    return strip_tags( $value, array_keys( $allowed ) );
}
function wp_kses_post( $value ) {
    return wp_kses( $value, wp_kses_allowed_html( 'post' ) );
}
$mock_posts[10] = (object) array(
    'ID' => 10, 'post_status' => 'publish', 'post_type' => 'product',
    'post_content' => 'Full <strong>description</strong> <a href="https://example.test/more">more</a>',
    'post_excerpt' => 'Short <strong>description</strong>',
);
$mock_posts[11] = (object) array( 'ID' => 11, 'post_status' => 'publish', 'post_type' => 'product', 'post_content' => '', 'post_excerpt' => '   ' );
foreach ( array( 12 => 'private', 13 => 'future', 14 => 'draft', 15 => 'publish' ) as $id => $status ) {
    $mock_posts[$id] = (object) array( 'ID' => $id, 'post_status' => $status, 'post_type' => 'product', 'post_content' => 'Hidden', 'post_excerpt' => 'Hidden', 'password_required' => $id === 15 );
}
expect_meta( array( 'id' => '10', 'key' => 'description' ), '<p>Full <strong>description</strong> <a href="https://example.test/more">more</a></p>' );
expect_meta( array( 'id' => '10', 'key' => 'short_description' ), '<p>Short <strong>description</strong></p>' );
expect_meta( array( 'id' => '10', 'key' => 'description', 'link' => 'yes' ), '<a href="https://example.test/?p=10"><p>Full <strong>description</strong> more</p></a>' );
expect_meta( array( 'id' => '10', 'key' => 'short_description', 'link' => 'yes' ), '<a href="https://example.test/?p=10"><p>Short <strong>description</strong></p></a>' );
foreach ( array( 'description', 'short_description' ) as $key ) {
    foreach ( array( 11, 12, 13, 14, 15 ) as $id ) {
        expect_meta( array( 'id' => (string) $id, 'key' => $key, 'link' => 'yes' ), '' );
    }
}
expect_meta( array( 'id' => '1', 'key' => 'description' ), 'Custom description' );
expect_meta( array( 'id' => '1', 'key' => 'short_description' ), 'Custom short description' );
$mock_logged_in = true;
$mock_read = array( 12 );
expect_meta( array( 'id' => '12', 'key' => 'description' ), '<p>Hidden</p>' );
echo "Product description shortcode smoke tests passed.\n";
