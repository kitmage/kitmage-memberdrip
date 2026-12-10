<?php
defined( 'ABSPATH' ) || exit;

/**
 * Return a readable post's title or a scalar custom field as escaped text.
 */
function kmsc_magic_meta( $atts ) {
    $atts = shortcode_atts( array(
        'id'   => '',
        'key'  => '',
        'link' => 'no',
    ), $atts, 'magic_meta' );

    $id = trim( (string) $atts['id'] );
    $key = trim( (string) $atts['key'] );
    if ( ! preg_match( '/^[0-9]+$/D', $id ) || ! absint( $id ) || $key === '' ) {
        return '';
    }

    $post = kmsc_visible_parent( absint( $id ) );
    if ( ! $post ) {
        return '';
    }

    if ( $key === 'title' || $key === 'post_title' ) {
        $value = get_the_title( $post );
    } else {
        // Do not expose internal/protected WordPress or plugin metadata.
        if ( $key[0] === '_' || is_protected_meta( $key, 'post' ) ) {
            return '';
        }
        $value = get_post_meta( $post->ID, $key, true );
    }

    if ( ! is_scalar( $value ) || (string) $value === '' ) {
        return '';
    }

    if ( $post->post_status === 'private' || ! empty( $post->post_password ) ) {
        kmsc_private_no_cache();
    }

    $output = esc_html( (string) $value );
    if ( strtolower( trim( (string) $atts['link'] ) ) === 'yes' ) {
        $url = esc_url( get_permalink( $post ) ?: '' );
        if ( $url !== '' ) {
            $output = '<a href="' . $url . '">' . $output . '</a>';
        }
    }
    return $output;
}

add_shortcode( 'magic_meta', 'kmsc_magic_meta' );
