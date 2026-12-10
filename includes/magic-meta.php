<?php
defined( 'ABSPATH' ) || exit;

/**
 * Return a readable post's featured image, title or scalar custom field.
 */
function kmsc_magic_meta( $atts ) {
    $atts = shortcode_atts( array(
        'id'   => '',
        'key'  => '',
        'link' => 'no',
        'size' => 'large',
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

    if ( $key === 'featured_image' ) {
        $size = trim( (string) $atts['size'] );
        if ( $size !== 'full' && ! in_array( $size, get_intermediate_image_sizes(), true ) ) {
            $size = 'large';
        }
        // Use WordPress image markup for alt text, dimensions and responsive sources.
        $output = get_the_post_thumbnail( $post, $size );
        if ( $output === '' ) {
            return '';
        }
    } else {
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
        $output = esc_html( (string) $value );
    }

    if ( $post->post_status === 'private' || ! empty( $post->post_password ) ) {
        kmsc_private_no_cache();
    }


    if ( strtolower( trim( (string) $atts['link'] ) ) === 'yes' ) {
        $url = esc_url( get_permalink( $post ) ?: '' );
        if ( $url !== '' ) {
            $output = '<a href="' . $url . '">' . $output . '</a>';
        }
    }
    return $output;
}

add_shortcode( 'magic_meta', 'kmsc_magic_meta' );
