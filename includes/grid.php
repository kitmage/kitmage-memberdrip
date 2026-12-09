<?php
defined( 'ABSPATH' ) || exit;

function kmsc_countdown( $release, $now, $prefix = 'Available in' ) {
    $seconds = (int) $release - (int) $now;
    if ( $seconds <= 0 ) {
        return __( 'Awaiting publication', 'kitmage-scheduled-children' );
    }
    if ( $seconds < HOUR_IN_SECONDS ) {
        $duration = __( 'less than an hour', 'kitmage-scheduled-children' );
    } elseif ( $seconds < DAY_IN_SECONDS ) {
        $count = (int) ceil( $seconds / HOUR_IN_SECONDS );
        $duration = sprintf( _n( '%d hour', '%d hours', $count, 'kitmage-scheduled-children' ), $count );
    } else {
        $count = (int) ceil( $seconds / DAY_IN_SECONDS );
        $duration = sprintf( _n( '%d day', '%d days', $count, 'kitmage-scheduled-children' ), $count );
    }
    return trim( $prefix . ' ' . $duration );
}

function kmsc_visible_parent( $id ) {
    $parent = get_post( $id );
    if ( ! $parent || post_password_required( $parent ) ) {
        return null;
    }
    if ( $parent->post_status === 'publish' && is_post_publicly_viewable( $parent ) ) {
        return $parent;
    }
    // Private parents are visible only to authenticated users who can read this specific post.
    if ( $parent->post_status === 'private' && is_post_type_viewable( $parent->post_type ) &&
        is_user_logged_in() && current_user_can( 'read_post', $parent->ID ) ) {
        return $parent;
    }
    return null;
}

// Prevent normal page caching for authorized private previews. The hosting/CDN
// must also bypass its full-page cache for private pages and logged-in visitors.
function kmsc_private_no_cache() {
    if ( ! defined( 'DONOTCACHEPAGE' ) ) {
        define( 'DONOTCACHEPAGE', true );
    }
    if ( ! headers_sent() ) {
        nocache_headers();
    }
}

add_action( 'template_redirect', function () {
    if ( is_singular() ) {
        $parent = kmsc_visible_parent( get_queried_object_id() );
        if ( $parent && $parent->post_status === 'private' ) {
            kmsc_private_no_cache();
        }
    }
}, 0 );

function kmsc_children( $parent, $sort = 'date' ) {
    $order = $sort === 'menu_order' ? array( 'menu_order' => 'ASC', 'date' => 'ASC', 'ID' => 'ASC' ) : array( 'date' => 'ASC', 'ID' => 'ASC' );
    $query = new WP_Query( array(
        'post_type' => $parent->post_type,
        'post_parent' => $parent->ID,
        'post_status' => array( 'publish', 'future' ),
        'posts_per_page' => -1,
        'orderby' => $order,
        'ignore_sticky_posts' => true,
        'no_found_rows' => true,
    ) );
    return $query->posts;
}

// Read-only endpoint: applies the same parent permission check as the widget.
// Never returns unpublished permalinks, titles, images or content.
add_action( 'wp_ajax_kmsc_check_release', 'kmsc_check_release' );
add_action( 'wp_ajax_nopriv_kmsc_check_release', 'kmsc_check_release' );

function kmsc_check_release() {
    nocache_headers();
    $parent_id = isset( $_POST['parent'] ) && is_scalar( $_POST['parent'] ) ? absint( $_POST['parent'] ) : 0;
    $raw = isset( $_POST['ids'] ) && is_string( $_POST['ids'] ) ? wp_unslash( $_POST['ids'] ) : '';
    if ( ! $parent_id || strlen( $raw ) > 2200 || ! preg_match( '/^\d+(,\d+)*$/D', $raw ) ) {
        wp_send_json_error( null, 400 );
    }
    $parent = kmsc_visible_parent( $parent_id );
    if ( ! $parent ) {
        wp_send_json_error( null, 404 );
    }
    $ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ) );
    if ( ! $ids || count( $ids ) > 100 ) {
        wp_send_json_error( null, 400 );
    }
    $query = new WP_Query( array(
        'post_type' => $parent->post_type,
        'post_parent' => $parent_id,
        'post_status' => 'publish',
        'post__in' => $ids,
        'posts_per_page' => count( $ids ),
        'ignore_sticky_posts' => true,
        'no_found_rows' => true,
    ) );
    $links = array();
    foreach ( $query->posts as $child ) {
        if ( $child->post_status === 'publish' && (int) $child->post_parent === $parent_id && $child->post_type === $parent->post_type && is_post_publicly_viewable( $child ) ) {
            $url = get_permalink( $child );
            if ( $url ) {
                $links[ (string) $child->ID ] = esc_url_raw( $url );
            }
        }
    }
    wp_send_json_success( (object) $links );
}
