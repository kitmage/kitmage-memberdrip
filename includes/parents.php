<?php
defined( 'ABSPATH' ) || exit;

// Ordinary posts have a native post_parent column, but no native editor selector.
add_action( 'add_meta_boxes_post', function () {
    add_meta_box( 'kmsc-parent', __( 'Scheduled Children: Parent Post', 'kitmage-scheduled-children' ), 'kmsc_parent_box', 'post', 'side' );
} );

function kmsc_parent_box( $post ) {
    wp_nonce_field( 'kmsc_set_parent_' . $post->ID, 'kmsc_parent_nonce' );
    $parents = get_posts( array(
        'post_type' => 'post',
        'post_status' => array( 'publish', 'private' ),
        'posts_per_page' => -1,
        'orderby' => array( 'title' => 'ASC', 'ID' => 'ASC' ),
        'post__not_in' => array( $post->ID ),
        'ignore_sticky_posts' => true,
    ) );
    $current = (int) $post->post_parent;
    if ( $current && ! in_array( $current, array_map( 'intval', wp_list_pluck( $parents, 'ID' ) ), true ) ) {
        $existing = get_post( $current );
        if ( $existing && $existing->post_type === 'post' ) {
            $parents[] = $existing;
        }
    }
    echo '<p><label for="kmsc-parent-id">' . esc_html__( 'Choose the published or accessible private post that will contain this child.', 'kitmage-scheduled-children' ) . '</label></p>';
    echo '<select id="kmsc-parent-id" name="kmsc_parent_id" style="width:100%"><option value="0">' . esc_html__( 'No parent', 'kitmage-scheduled-children' ) . '</option>';
    foreach ( $parents as $parent ) {
        if ( (int) $parent->ID === (int) $post->ID || in_array( (int) $post->ID, array_map( 'intval', get_post_ancestors( $parent ) ), true ) ) {
            continue;
        }
        if ( ! current_user_can( 'read_post', $parent->ID ) ) {
            if ( (int) $parent->ID === $current ) {
                printf( '<option value="%d" selected>%s</option>', $current, esc_html__( 'Current parent (not accessible)', 'kitmage-scheduled-children' ) );
            }
            continue;
        }
        printf( '<option value="%d"%s>%s</option>', (int) $parent->ID, selected( $current, $parent->ID, false ), esc_html( sprintf( '%s (#%d)', $parent->post_title ?: __( '(no title)', 'kitmage-scheduled-children' ), $parent->ID ) ) );
    }
    echo '</select><p>' . esc_html__( 'Save, update or schedule this post to apply the relationship.', 'kitmage-scheduled-children' ) . '</p>';
}

// Set the native parent before WordPress runs its own hierarchy-loop check.
add_filter( 'wp_insert_post_parent', function ( $parent, $post_id, $data ) {
    if ( ( $data['post_type'] ?? '' ) !== 'post' || ! $post_id ||
        ! isset( $_POST['kmsc_parent_nonce'], $_POST['kmsc_parent_id'] ) ||
        ! is_string( $_POST['kmsc_parent_nonce'] ) || ! is_string( $_POST['kmsc_parent_id'] ) ||
        ! current_user_can( 'edit_post', $post_id ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kmsc_parent_nonce'] ) ), 'kmsc_set_parent_' . $post_id ) ||
        ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
        return $parent;
    }
    $raw = wp_unslash( $_POST['kmsc_parent_id'] );
    if ( ! ctype_digit( $raw ) ) {
        return $parent;
    }
    $candidate = (int) $raw;
    if ( $candidate === 0 ) {
        return 0;
    }
    $target = get_post( $candidate );
    if ( ! $target || $target->post_type !== 'post' || ! in_array( $target->post_status, array( 'publish', 'private' ), true ) ||
        ! current_user_can( 'read_post', $candidate ) || $candidate === (int) $post_id ||
        in_array( (int) $post_id, array_map( 'intval', get_post_ancestors( $target ) ), true ) ) {
        return $parent;
    }
    return $candidate;
}, 5, 3 );
