<?php
/**
 * Related Post Widget
 *
 * @package RelatedPost
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Related Post Widget Class
 */
class Related_Post_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			'related_post_widget',
			__( 'Related Posts Display', 'related-post-display' ),
			array(
				'description' => __( 'Display recent posts with customizable options.', 'related-post-display' ),
			)
		);
	}

	/**
	 * Outputs the content of the widget.
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Saved values from database.
	 */
	public function widget( $args, $instance ) {
		$title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Recent Posts', 'related-post-display' );
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		$number     = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$category   = ! empty( $instance['category'] ) ? absint( $instance['category'] ) : '';
		$show_date  = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : true;
		$show_thumb = isset( $instance['show_thumb'] ) ? (bool) $instance['show_thumb'] : true;
		$orderby    = ! empty( $instance['orderby'] ) ? sanitize_text_field( $instance['orderby'] ) : 'date';
		$order      = ! empty( $instance['order'] ) ? sanitize_text_field( $instance['order'] ) : 'DESC';

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		$plugin_instance = Related_Post::get_instance();
		// Values are already sanitized above and are passed as parameters, not direct output.
		// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
		$render_args = array(
			'number'     => $number,     // Already sanitized with absint().
			'category'   => $category,   // Already sanitized with absint().
			'show_date'  => $show_date,  // Already cast to bool.
			'show_thumb' => $show_thumb, // Already cast to bool.
			'orderby'    => $orderby,    // Already sanitized with sanitize_text_field().
			'order'      => $order,      // Already sanitized with sanitize_text_field().
		);
		// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $plugin_instance->render_posts( $render_args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Outputs the options form on admin.
	 *
	 * @param array $instance Previously saved values from database.
	 */
	public function form( $instance ) {
		$title      = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Recent Posts', 'related-post-display' );
		$number     = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$category   = ! empty( $instance['category'] ) ? absint( $instance['category'] ) : '';
		$show_date  = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : true;
		$show_thumb = isset( $instance['show_thumb'] ) ? (bool) $instance['show_thumb'] : true;
		$orderby    = ! empty( $instance['orderby'] ) ? sanitize_text_field( $instance['orderby'] ) : 'date';
		$order      = ! empty( $instance['order'] ) ? sanitize_text_field( $instance['order'] ) : 'DESC';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php esc_html_e( 'Title:', 'related-post-display' ); ?>
			</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" 
				name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" 
				type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>">
				<?php esc_html_e( 'Number of posts to show:', 'related-post-display' ); ?>
			</label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" 
				name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" 
				type="number" step="1" min="1" value="<?php echo esc_attr( $number ); ?>" size="3">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'category' ) ); ?>">
				<?php esc_html_e( 'Category (optional):', 'related-post-display' ); ?>
			</label>
			<?php
			wp_dropdown_categories(
				array(
					'name'              => $this->get_field_name( 'category' ),
					'id'                => $this->get_field_id( 'category' ),
					'selected'          => $category,
					'show_option_none'  => __( 'All Categories', 'related-post-display' ),
					'option_none_value' => '',
				)
			);
			?>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>">
				<?php esc_html_e( 'Order by:', 'related-post-display' ); ?>
			</label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ); ?>" 
				name="<?php echo esc_attr( $this->get_field_name( 'orderby' ) ); ?>">
				<option value="date" <?php selected( $orderby, 'date' ); ?>><?php esc_html_e( 'Date', 'related-post-display' ); ?></option>
				<option value="title" <?php selected( $orderby, 'title' ); ?>><?php esc_html_e( 'Title', 'related-post-display' ); ?></option>
				<option value="rand" <?php selected( $orderby, 'rand' ); ?>><?php esc_html_e( 'Random', 'related-post-display' ); ?></option>
				<option value="comment_count" <?php selected( $orderby, 'comment_count' ); ?>><?php esc_html_e( 'Comments', 'related-post-display' ); ?></option>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>">
				<?php esc_html_e( 'Order:', 'related-post-display' ); ?>
			</label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>" 
				name="<?php echo esc_attr( $this->get_field_name( 'order' ) ); ?>">
				<option value="DESC" <?php selected( $order, 'DESC' ); ?>><?php esc_html_e( 'Descending', 'related-post-display' ); ?></option>
				<option value="ASC" <?php selected( $order, 'ASC' ); ?>><?php esc_html_e( 'Ascending', 'related-post-display' ); ?></option>
			</select>
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $show_thumb ); ?> 
				id="<?php echo esc_attr( $this->get_field_id( 'show_thumb' ) ); ?>" 
				name="<?php echo esc_attr( $this->get_field_name( 'show_thumb' ) ); ?>">
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_thumb' ) ); ?>">
				<?php esc_html_e( 'Display post thumbnail?', 'related-post-display' ); ?>
			</label>
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $show_date ); ?> 
				id="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>" 
				name="<?php echo esc_attr( $this->get_field_name( 'show_date' ) ); ?>">
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>">
				<?php esc_html_e( 'Display post date?', 'related-post-display' ); ?>
			</label>
		</p>
		<?php
	}

	/**
	 * Processing widget options on save.
	 *
	 * @param array $new_instance Values just sent to be saved.
	 * @param array $old_instance Previously saved values from database.
	 *
	 * @return array Updated safe values to be saved.
	 */
	public function update( $new_instance, $old_instance ) {
		$instance              = array();
		$instance['title']      = ! empty( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['number']     = ! empty( $new_instance['number'] ) ? absint( $new_instance['number'] ) : 5;
		$instance['category']   = ! empty( $new_instance['category'] ) ? absint( $new_instance['category'] ) : '';
		$instance['show_date']  = ! empty( $new_instance['show_date'] ) ? 1 : 0;
		$instance['show_thumb'] = ! empty( $new_instance['show_thumb'] ) ? 1 : 0;
		$instance['orderby']    = ! empty( $new_instance['orderby'] ) ? sanitize_text_field( $new_instance['orderby'] ) : 'date';
		$instance['order']      = ! empty( $new_instance['order'] ) ? sanitize_text_field( $new_instance['order'] ) : 'DESC';

		return $instance;
	}
}

