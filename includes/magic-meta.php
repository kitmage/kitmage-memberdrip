<?php
defined( 'ABSPATH' ) || exit;

/**
 * Return a readable post's featured image, title, product description or scalar custom field.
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

    $link = strtolower( trim( (string) $atts['link'] ) ) === 'yes';
    $is_description = $post->post_type === 'product' && in_array( $key, array( 'description', 'short_description' ), true );

    if ( $is_description ) {
        // WooCommerce stores the long and short descriptions in these native fields.
        // Do not run the_content or shortcodes: embedded Magic Meta calls could recurse.
        $value = $key === 'description' ? $post->post_content : $post->post_excerpt;
        if ( trim( $value ) === '' ) {
            return '';
        }
        $output = wp_kses_post( wpautop( $value ) );
        if ( trim( $output ) === '' ) {
            return '';
        }
    } elseif ( $key === 'featured_image' ) {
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

    if ( $link ) {
        $url = esc_url( get_permalink( $post ) ?: '' );
        if ( $url !== '' ) {
            if ( $is_description ) {
                // Avoid nested links and interactive controls inside the outer product link.
                $allowed = wp_kses_allowed_html( 'post' );
                foreach ( array( 'a', 'button', 'input', 'select', 'textarea', 'label', 'form', 'audio', 'video', 'details', 'summary', 'iframe', 'embed', 'object' ) as $tag ) {
                    unset( $allowed[ $tag ] );
                }
                foreach ( $allowed as &$attributes ) {
                    if ( is_array( $attributes ) ) {
                        unset( $attributes['tabindex'], $attributes['usemap'], $attributes['contenteditable'] );
                    }
                }
                unset( $attributes );
                $output = wp_kses( $output, $allowed );
            }
            $output = '<a href="' . $url . '">' . $output . '</a>';
        }
    }
    return $output;
}

add_shortcode( 'magic_meta', 'kmsc_magic_meta' );
