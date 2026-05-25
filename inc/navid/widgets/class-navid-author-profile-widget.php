<?php
/**
 * Navid: Author Profile Widget
 *
 * A sidebar widget that displays an author/editor bio card
 * with avatar, name, role, short bio, and a social link.
 *
 * @package Matcha_Extra
 * @since   1.1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Navid_Author_Profile_Widget extends WP_Widget {

    /**
     * Constructor.
     */
    public function __construct() {
        parent::__construct(
            'navid_author_profile',
            esc_html__( 'Navid: Author Profile', 'matcha-extra' ),
            array(
                'description' => esc_html__( 'Display an author bio card in the sidebar.', 'matcha-extra' ),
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

        $title    = ! empty( $instance['title'] ) ? $instance['title'] : '';
        $name     = ! empty( $instance['author_name'] ) ? $instance['author_name'] : '';
        $avatar   = ! empty( $instance['avatar_url'] ) ? $instance['avatar_url'] : '';
        $role     = ! empty( $instance['role'] ) ? $instance['role'] : '';
        $bio      = ! empty( $instance['bio'] ) ? $instance['bio'] : '';
        $link_url = ! empty( $instance['social_url'] ) ? $instance['social_url'] : '';
        $link_lbl = ! empty( $instance['social_label'] ) ? $instance['social_label'] : '';
        ?>
        <div class="navid-author-profile-widget">
            <?php if ( $title ) : ?>
                <?php echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php endif; ?>

            <div class="navid-author-card">
                <?php if ( $avatar ) : ?>
                    <div class="navid-author-avatar">
                        <img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" />
                    </div>
                <?php endif; ?>

                <div class="navid-author-info">
                    <?php if ( $name ) : ?>
                        <h4 class="navid-author-name"><?php echo esc_html( $name ); ?></h4>
                    <?php endif; ?>

                    <?php if ( $role ) : ?>
                        <span class="navid-author-role"><?php echo esc_html( $role ); ?></span>
                    <?php endif; ?>
                </div>

                <?php if ( $bio ) : ?>
                    <p class="navid-author-bio"><?php echo wp_kses_post( $bio ); ?></p>
                <?php endif; ?>

                <?php if ( $link_url ) : ?>
                    <a href="<?php echo esc_url( $link_url ); ?>" class="navid-author-link" target="_blank" rel="noopener noreferrer">
                        <?php echo esc_html( $link_lbl ? $link_lbl : $link_url ); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                <?php endif; ?>
            </div>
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
        $title     = ! empty( $instance['title'] ) ? $instance['title'] : '';
        $name      = ! empty( $instance['author_name'] ) ? $instance['author_name'] : '';
        $avatar    = ! empty( $instance['avatar_url'] ) ? $instance['avatar_url'] : '';
        $role      = ! empty( $instance['role'] ) ? $instance['role'] : '';
        $bio       = ! empty( $instance['bio'] ) ? $instance['bio'] : '';
        $link_url  = ! empty( $instance['social_url'] ) ? $instance['social_url'] : '';
        $link_lbl  = ! empty( $instance['social_label'] ) ? $instance['social_label'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Widget Title:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'author_name' ) ); ?>"><?php esc_html_e( 'Author Name:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'author_name' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'author_name' ) ); ?>" type="text" value="<?php echo esc_attr( $name ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'avatar_url' ) ); ?>"><?php esc_html_e( 'Avatar Image URL:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'avatar_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'avatar_url' ) ); ?>" type="url" value="<?php echo esc_attr( $avatar ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'role' ) ); ?>"><?php esc_html_e( 'Role / Position:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'role' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'role' ) ); ?>" type="text" value="<?php echo esc_attr( $role ); ?>" placeholder="<?php esc_attr_e( 'e.g. Editor-in-Chief', 'matcha-extra' ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'bio' ) ); ?>"><?php esc_html_e( 'Short Bio:', 'matcha-extra' ); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'bio' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'bio' ) ); ?>" rows="4"><?php echo esc_textarea( $bio ); ?></textarea>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'social_url' ) ); ?>"><?php esc_html_e( 'Social / Website URL:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'social_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'social_url' ) ); ?>" type="url" value="<?php echo esc_attr( $link_url ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'social_label' ) ); ?>"><?php esc_html_e( 'Link Label:', 'matcha-extra' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'social_label' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'social_label' ) ); ?>" type="text" value="<?php echo esc_attr( $link_lbl ); ?>" placeholder="<?php esc_attr_e( 'e.g. Follow on Instagram', 'matcha-extra' ); ?>">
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
        $instance                 = array();
        $instance['title']        = ! empty( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['author_name']  = ! empty( $new_instance['author_name'] ) ? sanitize_text_field( $new_instance['author_name'] ) : '';
        $instance['avatar_url']   = ! empty( $new_instance['avatar_url'] ) ? esc_url_raw( $new_instance['avatar_url'] ) : '';
        $instance['role']         = ! empty( $new_instance['role'] ) ? sanitize_text_field( $new_instance['role'] ) : '';
        $instance['bio']          = ! empty( $new_instance['bio'] ) ? wp_kses_post( $new_instance['bio'] ) : '';
        $instance['social_url']   = ! empty( $new_instance['social_url'] ) ? esc_url_raw( $new_instance['social_url'] ) : '';
        $instance['social_label'] = ! empty( $new_instance['social_label'] ) ? sanitize_text_field( $new_instance['social_label'] ) : '';
        return $instance;
    }
}
