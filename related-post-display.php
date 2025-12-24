<?php
/**
 * Plugin Name: Related Posts Display
 * Plugin URI: https://wordpress.org/plugins/related-posts-display/
 * Description: Display recent posts with customizable options. Works as a widget and shortcode.
 * Version: 1.0.0
 * Author: Fahim Ahmmed Sohan
 * Author URI: https://fahimahmmed.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: related-post-display
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.9
 * Requires PHP: 7.2
 *
 * @package RelatedPost
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'RELATED_POST_VERSION', '1.0.0' );
define( 'RELATED_POST_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'RELATED_POST_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main plugin class.
 */
class Related_Post {
	/**
	 * Instance of this class.
	 *
	 * @var Related_Post
	 */
	private static $instance = null;

	/**
	 * Get instance of this class.
	 *
	 * @return Related_Post
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->init();
	}

	/**
	 * Initialize plugin.
	 */
	private function init() {
		// Register widget.
		add_action( 'widgets_init', array( $this, 'register_widget' ) );

		// Register shortcode.
		add_shortcode( 'related_post', array( $this, 'shortcode_handler' ) );

		// Enqueue scripts and styles.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

	}

	/**
	 * Register widget.
	 */
	public function register_widget() {
		require_once RELATED_POST_PLUGIN_DIR . 'includes/class-related-post-widget.php';
		register_widget( 'Related_Post_Widget' );
	}

	/**
	 * Shortcode handler.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function shortcode_handler( $atts ) {
		$atts = shortcode_atts(
			array(
				'number'     => 5,
				'category'   => '',
				'show_date'  => 'true',
				'show_thumb' => 'true',
				'orderby'    => 'date',
				'order'      => 'DESC',
			),
			$atts,
			'related_post'
		);

		return $this->render_posts( $atts );
	}

	/**
	 * Render posts.
	 *
	 * @param array $args Arguments for query.
	 * @return string
	 */
	public function render_posts( $args ) {
		$defaults = array(
			'number'     => 5,
			'category'   => '',
			'show_date'  => true,
			'show_thumb' => true,
			'orderby'    => 'date',
			'order'      => 'DESC',
		);

		$args = wp_parse_args( $args, $defaults );

		// Convert string booleans to actual booleans.
		if ( is_string( $args['show_date'] ) ) {
			$args['show_date'] = 'true' === strtolower( $args['show_date'] );
		}
		if ( is_string( $args['show_thumb'] ) ) {
			$args['show_thumb'] = 'true' === strtolower( $args['show_thumb'] );
		}

		$query_args = array(
			'post_type'      => 'post',
			'posts_per_page' => absint( $args['number'] ),
			'orderby'        => sanitize_text_field( $args['orderby'] ),
			'order'          => sanitize_text_field( $args['order'] ),
			'post_status'    => 'publish',
		);

		// Add category filter if specified.
		if ( ! empty( $args['category'] ) ) {
			$query_args['cat'] = absint( $args['category'] );
		}

		$query = new WP_Query( $query_args );

		if ( ! $query->have_posts() ) {
			return '<p>' . esc_html__( 'No posts found.', 'related-post-display' ) . '</p>';
		}

		ob_start();
		?>
		<div class="related-post-container">
			<ul class="related-post-list">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					?>
					<li class="related-post-item">
						<?php if ( $args['show_thumb'] && has_post_thumbnail() ) : ?>
							<div class="related-post-thumbnail">
								<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
									<?php the_post_thumbnail( 'thumbnail' ); ?>
								</a>
							</div>
						<?php endif; ?>
						<div class="related-post-content">
							<h4 class="related-post-title">
								<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
									<?php the_title(); ?>
								</a>
							</h4>
							<?php if ( $args['show_date'] ) : ?>
								<span class="related-post-date">
									<?php echo esc_html( get_the_date() ); ?>
								</span>
							<?php endif; ?>
						</div>
					</li>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</ul>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Enqueue scripts and styles.
	 */
	public function enqueue_scripts() {
		wp_enqueue_style(
			'related-post-style',
			RELATED_POST_PLUGIN_URL . 'assets/css/style.css',
			array(),
			RELATED_POST_VERSION
		);
	}
}

/**
 * Initialize plugin.
 */
function related_post_init() {
	return Related_Post::get_instance();
}

// Start the plugin.
related_post_init();

