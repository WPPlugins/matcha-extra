<?php
/**
 * Navid: Trending Now Widget
 *
 * A sidebar widget that displays a numbered list of
 * the most commented (trending) posts.
 *
 * @package Matcha_Extra
 * @since   1.1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Navid_Trending_Now_Widget extends WP_Widget {

    /**
     * Constructor.
     */
    public function __construct() {
        parent::__construct(
            'navid_trending_now',
            esc_html__( 'Navid: Trending Now', 'matcha-extra' ),
            array(
                'description' => esc_html__( 'Displays a numbered list of most commented posts.', 'matcha-extra' ),
            )
        );
    }

    /**
     * Front-end output.
     *
     * @param array $args     Widget arguments.
     * @param array $instance Widget settings.
     */
    public function widget( $args, $instance ) {
        echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Trending Now', 'matcha-extra' );
        $count = ! empty( $instance['count'] ) ? absint( $instance['count'] ) : 4;

        $trending = get_posts( array(
            'posts_per_page' => $count,
            'orderby'        => 'comment_count',
            'order'          => 'DESC',
            'post_status'    => 'publish',
        ) );
        ?>
        <div class="widget-trending scale-in d5">
            <?php if ( $title ) : ?>
                <?php echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php endif; ?>

            <?php
            $tnum = 0;
            foreach ( $trending as $tpost ) :
                $tnum++;
            ?>
            <div class="trending-item">
                <span class="trending-num"><?php echo esc_html( str_pad( $tnum, 2, '0', STR_PAD_LEFT ) ); ?></span>
                <div class="trending-info">
                    <h5><a href="<?php echo esc_url( get_permalink( $tpost ) ); ?>"><?php echo esc_html( get_the_title( $tpost ) ); ?></a></h5>
                    <span><?php echo esc_html( get_the_date( 'M j', $tpost ) ); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <?php

        echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    /**
     * Admin form.
     *
     * @param array $instance Widget settings.
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Trending Now', 'matcha-extra' );
        $count = ! empty( $instance['count'] ) ? absint( $instance['count'] ) : 4;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Widget Title:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>"><?php esc_html_e( 'Number of Posts:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>" type="number" min="1" max="10" value="<?php echo esc_attr( $count ); ?>">
        </p>
        <?php
    }

    /**
     * Sanitize and save.
     *
     * @param array $new_instance New settings.
     * @param array $old_instance Old settings.
     * @return array Sanitized settings.
     */
    public function update( $new_instance, $old_instance ) {
        $instance          = array();
        $instance['title'] = ! empty( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['count'] = ! empty( $new_instance['count'] ) ? absint( $new_instance['count'] ) : 4;
        return $instance;
    }
}
