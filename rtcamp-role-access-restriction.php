<?php
/**
 * Plugin Name: rtCamp Role-Based Access Restriction
 * Plugin URI: https://github.com/rtcamp/role-access-restriction
 * Description: A professional plugin to restrict access to posts, pages, and custom post types based on WordPress user roles. Supports granular control and flexible configuration.
 * Version: 1.0.0
 * Author: rtCamp
 * Author URI: https://rtcamp.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: rtcamp-role-access
 * Domain Path: /languages
 *
 * @package rtCamp_Role_Access_Restriction
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'RTCAMP_RAR_VERSION', '1.0.0' );
define( 'RTCAMP_RAR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'RTCAMP_RAR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'RTCAMP_RAR_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class.
 */
class rtCamp_Role_Access_Restriction {

	/**
	 * Instance of this class.
	 *
	 * @var rtCamp_Role_Access_Restriction
	 */
	private static $instance = null;

	/**
	 * Option name for storing restriction settings.
	 *
	 * @var string
	 */
	private $option_name = 'rtcamp_rar_settings';

	/**
	 * Get instance of this class.
	 *
	 * @return rtCamp_Role_Access_Restriction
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
		$this->init_hooks();
	}

	/**
	 * Initialize WordPress hooks.
	 */
	private function init_hooks() {
		// Admin hooks.
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save_meta_box_data' ) );

		// Frontend hooks.
		add_action( 'template_redirect', array( $this, 'restrict_content_access' ) );
		add_filter( 'the_content', array( $this, 'filter_restricted_content' ) );

		// Enqueue scripts.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
	}

	/**
	 * Add admin menu.
	 */
	public function add_admin_menu() {
		add_options_page(
			__( 'Role Access Restriction', 'rtcamp-role-access' ),
			__( 'Role Access', 'rtcamp-role-access' ),
			'manage_options',
			'rtcamp-role-access',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register plugin settings.
	 */
	public function register_settings() {
		register_setting(
			'rtcamp_rar_settings_group',
			$this->option_name,
			array( $this, 'sanitize_settings' )
		);

		add_settings_section(
			'rtcamp_rar_general_section',
			__( 'General Settings', 'rtcamp-role-access' ),
			array( $this, 'render_general_section' ),
			'rtcamp-role-access'
		);

		add_settings_field(
			'default_redirect_url',
			__( 'Default Redirect URL', 'rtcamp-role-access' ),
			array( $this, 'render_redirect_url_field' ),
			'rtcamp-role-access',
			'rtcamp_rar_general_section'
		);

		add_settings_field(
			'restriction_message',
			__( 'Restriction Message', 'rtcamp-role-access' ),
			array( $this, 'render_restriction_message_field' ),
			'rtcamp-role-access',
			'rtcamp_rar_general_section'
		);

		add_settings_field(
			'enabled_post_types',
			__( 'Enabled Post Types', 'rtcamp-role-access' ),
			array( $this, 'render_post_types_field' ),
			'rtcamp-role-access',
			'rtcamp_rar_general_section'
		);
	}

	/**
	 * Sanitize settings input.
	 *
	 * @param array $input Raw input data.
	 * @return array Sanitized data.
	 */
	public function sanitize_settings( $input ) {
		$sanitized = array();

		if ( isset( $input['default_redirect_url'] ) ) {
			$sanitized['default_redirect_url'] = esc_url_raw( $input['default_redirect_url'] );
		}

		if ( isset( $input['restriction_message'] ) ) {
			$sanitized['restriction_message'] = wp_kses_post( $input['restriction_message'] );
		}

		if ( isset( $input['enabled_post_types'] ) && is_array( $input['enabled_post_types'] ) ) {
			$sanitized['enabled_post_types'] = array_map( 'sanitize_text_field', $input['enabled_post_types'] );
		}

		return $sanitized;
	}

	/**
	 * Render general settings section.
	 */
	public function render_general_section() {
		echo '<p>' . esc_html__( 'Configure global settings for role-based access restrictions.', 'rtcamp-role-access' ) . '</p>';
	}

	/**
	 * Render redirect URL field.
	 */
	public function render_redirect_url_field() {
		$settings = get_option( $this->option_name, array() );
		$value    = isset( $settings['default_redirect_url'] ) ? $settings['default_redirect_url'] : home_url();
		?>
		<input type="url" name="<?php echo esc_attr( $this->option_name ); ?>[default_redirect_url]" 
			   value="<?php echo esc_attr( $value ); ?>" class="regular-text" />
		<p class="description">
			<?php esc_html_e( 'URL to redirect users when they access restricted content. Defaults to homepage.', 'rtcamp-role-access' ); ?>
		</p>
		<?php
	}

	/**
	 * Render restriction message field.
	 */
	public function render_restriction_message_field() {
		$settings = get_option( $this->option_name, array() );
		$value    = isset( $settings['restriction_message'] ) ? $settings['restriction_message'] : __( 'You do not have permission to access this content.', 'rtcamp-role-access' );
		?>
		<textarea name="<?php echo esc_attr( $this->option_name ); ?>[restriction_message]" 
				  rows="3" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
		<p class="description">
			<?php esc_html_e( 'Message displayed to users who lack access (when redirect is disabled).', 'rtcamp-role-access' ); ?>
		</p>
		<?php
	}

	/**
	 * Render post types field.
	 */
	public function render_post_types_field() {
		$settings       = get_option( $this->option_name, array() );
		$enabled_types  = isset( $settings['enabled_post_types'] ) ? $settings['enabled_post_types'] : array( 'post', 'page' );
		$post_types     = get_post_types( array( 'public' => true ), 'objects' );

		foreach ( $post_types as $post_type ) {
			$checked = in_array( $post_type->name, $enabled_types, true ) ? 'checked' : '';
			?>
			<label style="display: block; margin-bottom: 5px;">
				<input type="checkbox" name="<?php echo esc_attr( $this->option_name ); ?>[enabled_post_types][]" 
					   value="<?php echo esc_attr( $post_type->name ); ?>" <?php echo $checked; ?> />
				<?php echo esc_html( $post_type->label ); ?>
			</label>
			<?php
		}
		?>
		<p class="description">
			<?php esc_html_e( 'Select post types where role-based restrictions can be applied.', 'rtcamp-role-access' ); ?>
		</p>
		<?php
	}

	/**
	 * Render settings page.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'rtcamp_rar_settings_group' );
				do_settings_sections( 'rtcamp-role-access' );
				submit_button();
				?>
			</form>

			<hr>
			<h2><?php esc_html_e( 'Available Roles', 'rtcamp-role-access' ); ?></h2>
			<p><?php esc_html_e( 'These roles can be used in the meta box when editing posts:', 'rtcamp-role-access' ); ?></p>
			<ul style="list-style: disc; margin-left: 20px;">
				<?php
				global $wp_roles;
				foreach ( $wp_roles->roles as $role_key => $role_info ) {
					echo '<li><strong>' . esc_html( $role_info['name'] ) . '</strong> (' . esc_html( $role_key ) . ')</li>';
				}
				?>
			</ul>
		</div>
		<?php
	}

	/**
	 * Add meta box to enabled post types.
	 */
	public function add_meta_box() {
		$settings      = get_option( $this->option_name, array() );
		$enabled_types = isset( $settings['enabled_post_types'] ) ? $settings['enabled_post_types'] : array( 'post', 'page' );

		foreach ( $enabled_types as $post_type ) {
			add_meta_box(
				'rtcamp_rar_meta_box',
				__( 'Access Restriction', 'rtcamp-role-access' ),
				array( $this, 'render_meta_box' ),
				$post_type,
				'side',
				'high'
			);
		}
	}

	/**
	 * Render meta box content.
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( 'rtcamp_rar_save_meta', 'rtcamp_rar_nonce' );

		$restricted_roles = get_post_meta( $post->ID, '_rtcamp_rar_allowed_roles', true );
		$restricted_roles = $restricted_roles ? $restricted_roles : array();
		$enable_redirect  = get_post_meta( $post->ID, '_rtcamp_rar_enable_redirect', true );
		$custom_redirect  = get_post_meta( $post->ID, '_rtcamp_rar_custom_redirect', true );

		global $wp_roles;
		?>
		<p><strong><?php esc_html_e( 'Restrict to these roles:', 'rtcamp-role-access' ); ?></strong></p>
		<p class="description" style="margin-top: -10px; margin-bottom: 10px;">
			<?php esc_html_e( 'Leave all unchecked to allow everyone.', 'rtcamp-role-access' ); ?>
		</p>
		<?php
		foreach ( $wp_roles->roles as $role_key => $role_info ) {
			$checked = in_array( $role_key, $restricted_roles, true ) ? 'checked' : '';
			?>
			<label style="display: block; margin-bottom: 5px;">
				<input type="checkbox" name="rtcamp_rar_allowed_roles[]" 
					   value="<?php echo esc_attr( $role_key ); ?>" <?php echo $checked; ?> />
				<?php echo esc_html( $role_info['name'] ); ?>
			</label>
			<?php
		}
		?>
		<hr>
		<p><strong><?php esc_html_e( 'Redirect Options:', 'rtcamp-role-access' ); ?></strong></p>
		<label style="display: block; margin-bottom: 10px;">
			<input type="checkbox" name="rtcamp_rar_enable_redirect" value="1" 
				   <?php checked( $enable_redirect, '1' ); ?> />
			<?php esc_html_e( 'Enable redirect', 'rtcamp-role-access' ); ?>
		</label>
		<label style="display: block;">
			<?php esc_html_e( 'Custom redirect URL:', 'rtcamp-role-access' ); ?>
			<input type="url" name="rtcamp_rar_custom_redirect" 
				   value="<?php echo esc_attr( $custom_redirect ); ?>" 
				   class="widefat" style="margin-top: 5px;" />
		</label>
		<p class="description">
			<?php esc_html_e( 'Leave blank to use default redirect URL from settings.', 'rtcamp-role-access' ); ?>
		</p>
		<?php
	}

	/**
	 * Save meta box data.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_meta_box_data( $post_id ) {
		// Verify nonce.
		if ( ! isset( $_POST['rtcamp_rar_nonce'] ) || ! wp_verify_nonce( $_POST['rtcamp_rar_nonce'], 'rtcamp_rar_save_meta' ) ) {
			return;
		}

		// Check autosave.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check permissions.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Save allowed roles.
		if ( isset( $_POST['rtcamp_rar_allowed_roles'] ) && is_array( $_POST['rtcamp_rar_allowed_roles'] ) ) {
			$allowed_roles = array_map( 'sanitize_text_field', $_POST['rtcamp_rar_allowed_roles'] );
			update_post_meta( $post_id, '_rtcamp_rar_allowed_roles', $allowed_roles );
		} else {
			delete_post_meta( $post_id, '_rtcamp_rar_allowed_roles' );
		}

		// Save redirect option.
		$enable_redirect = isset( $_POST['rtcamp_rar_enable_redirect'] ) ? '1' : '0';
		update_post_meta( $post_id, '_rtcamp_rar_enable_redirect', $enable_redirect );

		// Save custom redirect URL.
		if ( isset( $_POST['rtcamp_rar_custom_redirect'] ) ) {
			$custom_redirect = esc_url_raw( $_POST['rtcamp_rar_custom_redirect'] );
			update_post_meta( $post_id, '_rtcamp_rar_custom_redirect', $custom_redirect );
		}
	}

	/**
	 * Restrict content access on template redirect.
	 */
	public function restrict_content_access() {
		if ( ! is_singular() ) {
			return;
		}

		global $post;
		if ( ! $post ) {
			return;
		}

		// Check if restriction is enabled for this post.
		$allowed_roles = get_post_meta( $post->ID, '_rtcamp_rar_allowed_roles', true );
		if ( empty( $allowed_roles ) ) {
			return; // No restriction set.
		}

		// Check if user has access.
		if ( $this->user_has_access( $allowed_roles ) ) {
			return; // User has access.
		}

		// User doesn't have access - handle redirect.
		$enable_redirect = get_post_meta( $post->ID, '_rtcamp_rar_enable_redirect', true );
		if ( '1' === $enable_redirect ) {
			$redirect_url = $this->get_redirect_url( $post->ID );
			wp_safe_redirect( $redirect_url );
			exit;
		}
	}

	/**
	 * Filter restricted content.
	 *
	 * @param string $content Post content.
	 * @return string Filtered content.
	 */
	public function filter_restricted_content( $content ) {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		global $post;
		$allowed_roles = get_post_meta( $post->ID, '_rtcamp_rar_allowed_roles', true );

		// No restriction or user has access.
		if ( empty( $allowed_roles ) || $this->user_has_access( $allowed_roles ) ) {
			return $content;
		}

		// Show restriction message (only if redirect is disabled).
		$enable_redirect = get_post_meta( $post->ID, '_rtcamp_rar_enable_redirect', true );
		if ( '1' !== $enable_redirect ) {
			$settings = get_option( $this->option_name, array() );
			$message  = isset( $settings['restriction_message'] ) ? $settings['restriction_message'] : __( 'You do not have permission to access this content.', 'rtcamp-role-access' );
			
			return '<div class="rtcamp-rar-notice">' . wp_kses_post( $message ) . '</div>';
		}

		return $content;
	}

	/**
	 * Check if current user has access based on allowed roles.
	 *
	 * @param array $allowed_roles Allowed role slugs.
	 * @return bool True if user has access, false otherwise.
	 */
	private function user_has_access( $allowed_roles ) {
		// Allow access for administrators by default.
		if ( current_user_can( 'manage_options' ) ) {
			return true;
		}

		// Check if user is logged in.
		if ( ! is_user_logged_in() ) {
			return false;
		}

		// Get current user.
		$user = wp_get_current_user();

		// Check if user has any of the allowed roles.
		foreach ( $allowed_roles as $role ) {
			if ( in_array( $role, (array) $user->roles, true ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Get redirect URL for restricted content.
	 *
	 * @param int $post_id Post ID.
	 * @return string Redirect URL.
	 */
	private function get_redirect_url( $post_id ) {
		$custom_redirect = get_post_meta( $post_id, '_rtcamp_rar_custom_redirect', true );
		
		if ( ! empty( $custom_redirect ) ) {
			return $custom_redirect;
		}

		$settings = get_option( $this->option_name, array() );
		return isset( $settings['default_redirect_url'] ) ? $settings['default_redirect_url'] : home_url();
	}

	/**
	 * Enqueue admin scripts.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_admin_scripts( $hook ) {
		if ( 'post.php' === $hook || 'post-new.php' === $hook ) {
			wp_add_inline_style( 'wp-admin', '
				.rtcamp-rar-notice {
					padding: 15px;
					background: #fff3cd;
					border-left: 4px solid #ffc107;
					margin: 20px 0;
				}
			' );
		}
	}
}

/**
 * Initialize the plugin.
 */
function rtcamp_rar_init() {
	return rtCamp_Role_Access_Restriction::get_instance();
}

add_action( 'plugins_loaded', 'rtcamp_rar_init' );

/**
 * Activation hook.
 */
function rtcamp_rar_activate() {
	// Set default options on activation.
	$default_options = array(
		'default_redirect_url' => home_url(),
		'restriction_message'  => __( 'You do not have permission to access this content.', 'rtcamp-role-access' ),
		'enabled_post_types'   => array( 'post', 'page' ),
	);

	add_option( 'rtcamp_rar_settings', $default_options );
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'rtcamp_rar_activate' );

/**
 * Deactivation hook.
 */
function rtcamp_rar_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'rtcamp_rar_deactivate' );
