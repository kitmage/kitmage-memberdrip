<?php
defined( 'ABSPATH' ) || exit;

class KMSC_Widget extends \Elementor\Widget_Base {
    public function get_name(): string { return 'kmsc_scheduled_children'; }
    public function get_title(): string { return __( 'Scheduled Child Posts', 'kitmage-scheduled-children' ); }
    public function get_icon(): string { return 'eicon-posts-grid'; }
    public function get_categories(): array { return array( 'general' ); }
    public function get_keywords(): array { return array( 'children', 'posts', 'schedule', 'countdown', 'drip' ); }
    public function get_style_depends(): array { return array( 'kmsc-grid' ); }
    public function get_script_depends(): array { return array( 'kmsc-grid' ); }
    protected function is_dynamic_content(): bool { return true; }

    protected function register_controls(): void {
        $this->start_controls_section( 'content', array( 'label' => __( 'Child posts', 'kitmage-scheduled-children' ) ) );
        $this->add_control( 'parent_id', array(
            'label' => __( 'Parent post ID (optional)', 'kitmage-scheduled-children' ),
            'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 0, 'step' => 1, 'default' => 0,
            'description' => __( 'Leave at 0 to use the current post. Enter an ID to show another published parent, or a private parent you have permission to read.', 'kitmage-scheduled-children' ),
        ) );
        $this->add_control( 'sort', array(
            'label' => __( 'Order', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'date', 'options' => array( 'date' => __( 'Publication date (oldest first)', 'kitmage-scheduled-children' ), 'menu_order' => __( 'Manual order, then date', 'kitmage-scheduled-children' ) ),
        ) );
        $sizes = array( 'thumbnail' => 'Thumbnail', 'medium' => 'Medium', 'medium_large' => 'Medium large', 'large' => 'Large', 'full' => 'Full' );
        $this->add_control( 'image_size', array(
            'label' => __( 'Image resolution', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'large', 'options' => $sizes,
        ) );
        $this->add_control( 'title_tag', array(
            'label' => __( 'Title HTML tag', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'h3', 'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ),
        ) );
        $this->add_control( 'prefix', array(
            'label' => __( 'Countdown prefix', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Available in', 'kitmage-scheduled-children' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'layout', array( 'label' => __( 'Layout', 'kitmage-scheduled-children' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'columns', array(
            'label' => __( 'Columns', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ),
            'default' => '3', 'tablet_default' => '2', 'mobile_default' => '1',
            'selectors' => array( '{{WRAPPER}} .kmsc-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ),
        ) );
        $this->add_responsive_control( 'gap', array(
            'label' => __( 'Grid gap', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'rem' ), 'default' => array( 'size' => 24, 'unit' => 'px' ),
            'selectors' => array( '{{WRAPPER}} .kmsc-grid' => 'gap: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'alignment', array(
            'label' => __( 'Text alignment', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => array(
                'left' => array( 'title' => 'Left', 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => 'Center', 'icon' => 'eicon-text-align-center' ),
                'right' => array( 'title' => 'Right', 'icon' => 'eicon-text-align-right' ),
            ),
            'selectors' => array( '{{WRAPPER}} .kmsc-card' => 'text-align: {{VALUE}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'image_style', array( 'label' => __( 'Featured image', 'kitmage-scheduled-children' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'ratio', array(
            'label' => __( 'Aspect ratio', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '4 / 3', 'options' => array( 'auto' => 'Original', '1 / 1' => '1:1', '4 / 3' => '4:3', '3 / 2' => '3:2', '16 / 9' => '16:9', '3 / 4' => '3:4' ),
            'selectors' => array( '{{WRAPPER}} .kmsc-image img' => 'aspect-ratio: {{VALUE}};' ),
        ) );
        $this->add_control( 'radius', array(
            'label' => __( 'Border radius', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', '%' ), 'selectors' => array( '{{WRAPPER}} .kmsc-image img' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'title_style', array( 'label' => __( 'Title', 'kitmage-scheduled-children' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array( 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .kmsc-title .kmsc-title-link' ) );
        foreach ( array( 'title_color' => array( 'Color', '.kmsc-title' ), 'hover_color' => array( 'Link hover color', '.kmsc-title a:hover' ), 'scheduled_title_color' => array( 'Scheduled title color', '.kmsc-title .kmsc-title-link.scheduled-child' ) ) as $key => $control ) {
            $this->add_control( $key, array( 'label' => $control[0], 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} ' . $control[1] => 'color: {{VALUE}};' ) ) );
        }
        $this->end_controls_section();

        $this->start_controls_section( 'schedule_style', array( 'label' => __( 'Scheduled appearance', 'kitmage-scheduled-children' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        foreach ( array( 'opacity' => array( 'Image opacity', 'opacity', 55 ), 'grayscale' => array( 'Image grayscale', 'grayscale', 100 ) ) as $key => $control ) {
            $this->add_control( 'scheduled_' . $key, array(
                'label' => $control[0], 'type' => \Elementor\Controls_Manager::SLIDER, 'size_units' => array( '%' ),
                'range' => array( '%' => array( 'min' => 0, 'max' => 100 ) ), 'default' => array( 'size' => $control[2], 'unit' => '%' ),
                'selectors' => array( '{{WRAPPER}} .kmsc-grid' => '--kmsc-' . $control[1] . ': {{SIZE}}%;' ),
            ) );
        }
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array( 'name' => 'countdown_typography', 'selector' => '{{WRAPPER}} .kmsc-countdown' ) );
        $this->add_control( 'countdown_color', array(
            'label' => __( 'Countdown color', 'kitmage-scheduled-children' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .kmsc-countdown' => 'color: {{VALUE}};' ),
        ) );
        $this->end_controls_section();
    }

    protected function render(): void {
        $settings = $this->get_settings_for_display();
        $parent_id = absint( $settings['parent_id'] ?? 0 );
        if ( ! $parent_id && is_singular() ) {
            $parent_id = get_queried_object_id();
        }
        $parent = $parent_id ? kmsc_visible_parent( $parent_id ) : null;
        if ( $parent && $parent->post_status === 'private' ) {
            kmsc_private_no_cache();
        }
        $children = $parent ? kmsc_children( $parent, $settings['sort'] ?? 'date' ) : array();
        if ( ! $children ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<p class="kmsc-empty">' . esc_html__( 'No published or scheduled children found. Use a published or accessible private parent, assign its children, or enter a parent post ID.', 'kitmage-scheduled-children' ) . '</p>';
            }
            return;
        }
        $prefix = sanitize_text_field( $settings['prefix'] ?? __( 'Available in', 'kitmage-scheduled-children' ) );
        $size = $settings['image_size'] ?? 'large';
        $size = in_array( $size, array( 'thumbnail', 'medium', 'medium_large', 'large', 'full' ), true ) ? $size : 'large';
        $tag = $settings['title_tag'] ?? 'h3';
        $tag = in_array( $tag, array( 'h2', 'h3', 'h4', 'div' ), true ) ? $tag : 'h3';
        printf( '<div class="kmsc-grid" data-parent="%d" data-endpoint="%s" data-prefix="%s">', $parent->ID, esc_url( admin_url( 'admin-ajax.php' ) ), esc_attr( $prefix ) );
        foreach ( $children as $child ) {
            // Recheck relationship and status in case a query filter supplied other posts.
            if ( (int) $child->post_parent !== (int) $parent->ID || $child->post_type !== $parent->post_type || ! in_array( $child->post_status, array( 'publish', 'future' ), true ) ) {
                continue;
            }
            $scheduled = $child->post_status === 'future';
            $class = $scheduled ? ' scheduled-child' : '';
            $url = $scheduled ? '' : get_permalink( $child );
            $title = get_the_title( $child ) ?: __( '(no title)', 'kitmage-scheduled-children' );
            $release = $scheduled ? (int) get_post_timestamp( $child ) : 0;
            printf( '<article class="kmsc-card%s" data-child="%d"%s>', esc_attr( $class ), $child->ID, $scheduled ? ' data-release="' . esc_attr( $release ) . '"' : '' );
            $image = get_the_post_thumbnail( $child, $size, array( 'class' => 'kmsc-thumbnail' . $class, 'alt' => '' ) );
            if ( $image ) {
                if ( $url ) {
                    printf( '<a class="kmsc-image" href="%s" aria-label="%s">%s</a>', esc_url( $url ), esc_attr( wp_strip_all_tags( $title ) ), $image );
                } else {
                    printf( '<span class="kmsc-image%s">%s</span>', esc_attr( $class ), $image );
                }
            }
            printf( '<%s class="kmsc-title%s">', $tag, esc_attr( $class ) );
            if ( $url ) {
                printf( '<a class="kmsc-title-link" href="%s">%s</a>', esc_url( $url ), esc_html( $title ) );
            } else {
                printf( '<span class="kmsc-title-link%s">%s</span>', esc_attr( $class ), esc_html( $title ) );
            }
            printf( '</%s>', $tag );
            if ( $scheduled ) {
                printf( '<p class="kmsc-countdown">%s</p>', esc_html( kmsc_countdown( $release, time(), $prefix ) ) );
            }
            echo '</article>';
        }
        echo '</div>';
    }
}
