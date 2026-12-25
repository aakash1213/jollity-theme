<?php
/**
 * Enquiry form: markup, AJAX/no-JS handler and an "Enquiries" inbox in wp-admin.
 *
 * @package Jollity
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'jec_register_inquiry_type' );
/**
 * Private post type that stores enquiries.
 */
function jec_register_inquiry_type() {
	register_post_type(
		'jec_inquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'jollity' ),
				'singular_name' => __( 'Enquiry', 'jollity' ),
				'edit_item'     => __( 'Enquiry', 'jollity' ),
				'not_found'     => __( 'No enquiries yet.', 'jollity' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 24,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}

/**
 * Form markup.
 *
 * @param array $a Block attributes.
 */
function jec_inquiry_form( $a = array() ) {
	$courses = get_posts(
		array(
			'post_type'      => 'jec_course',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
	$selected = is_singular( 'jec_course' ) ? get_the_ID() : 0;
	$uid      = wp_unique_id( 'enq-' );
	$status   = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	ob_start();
	?>
	<form class="enquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-enquiry novalidate>
		<?php if ( ! empty( $a['form_title'] ) ) : ?>
			<h3 class="enquiry-form__title"><?php echo esc_html( jec_tokens( $a['form_title'] ) ); ?></h3>
		<?php endif; ?>
		<input type="hidden" name="action" value="jec_inquiry">
		<input type="hidden" name="source" value="<?php echo esc_url( home_url( add_query_arg( array() ) ) ); ?>">
		<input type="hidden" name="success" value="<?php echo esc_attr( jec_tokens( $a['success'] ?? '' ) ); ?>">
		<?php wp_nonce_field( 'jec_inquiry', 'jec_nonce' ); ?>
		<div class="hp-field" aria-hidden="true"><label for="<?php echo esc_attr( $uid ); ?>-web">Website</label><input id="<?php echo esc_attr( $uid ); ?>-web" type="text" name="website" tabindex="-1" autocomplete="off"></div>
		<div class="form-grid">
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Full name', 'jollity' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $uid ); ?>-name" type="text" name="name" required autocomplete="name" maxlength="80">
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Mobile number', 'jollity' ); ?> <span aria-hidden="true">*</span></label>
				<input id="<?php echo esc_attr( $uid ); ?>-phone" type="tel" name="phone" required autocomplete="tel" inputmode="tel" pattern="[0-9+\s\-]{10,15}" maxlength="15">
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email (optional)', 'jollity' ); ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-email" type="email" name="email" autocomplete="email" maxlength="120">
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-course"><?php esc_html_e( 'Interested course', 'jollity' ); ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-course" name="course">
					<option value=""><?php esc_html_e( 'Not sure yet — please guide me', 'jollity' ); ?></option>
					<?php foreach ( $courses as $cid ) : ?>
						<option value="<?php echo esc_attr( $cid ); ?>" <?php selected( $selected, $cid ); ?>><?php echo esc_html( get_the_title( $cid ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="form-field form-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-msg"><?php esc_html_e( 'Message', 'jollity' ); ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-msg" name="message" rows="3" maxlength="1000"></textarea>
			</p>
		</div>
		<button type="submit" class="btn btn--warm btn--block"><span><?php echo esc_html( ! empty( $a['button_label'] ) ? jec_tokens( $a['button_label'] ) : __( 'Send enquiry', 'jollity' ) ); ?></span><?php echo jec_icon( 'arrow-right', array( 'size' => 18 ) ); // phpcs:ignore ?></button>
		<?php if ( ! empty( $a['consent'] ) ) : ?>
			<p class="enquiry-form__note"><?php echo jec_inline( $a['consent'] ); // phpcs:ignore ?></p>
		<?php endif; ?>
		<div class="enquiry-form__status" role="status" aria-live="polite">
			<?php
			if ( 'sent' === $status ) {
				echo '<p class="is-success">' . esc_html( jec_tokens( $a['success'] ?? __( 'Thank you! We will call you shortly.', 'jollity' ) ) ) . '</p>';
			} elseif ( 'error' === $status ) {
				echo '<p class="is-error">' . esc_html__( 'Please enter your name and a valid mobile number.', 'jollity' ) . '</p>';
			}
			?>
		</div>
	</form>
	<?php
	return ob_get_clean();
}

add_action( 'wp_ajax_jec_inquiry', 'jec_handle_inquiry' );
add_action( 'wp_ajax_nopriv_jec_inquiry', 'jec_handle_inquiry' );
add_action( 'admin_post_jec_inquiry', 'jec_handle_inquiry' );
add_action( 'admin_post_nopriv_jec_inquiry', 'jec_handle_inquiry' );

/**
 * Handle a submission (AJAX returns JSON, plain POST redirects back).
 */
function jec_handle_inquiry() {
	$ajax   = wp_doing_ajax();
	$source = isset( $_POST['source'] ) ? esc_url_raw( wp_unslash( $_POST['source'] ) ) : home_url( '/' );
	$source = wp_validate_redirect( $source, home_url( '/' ) );

	$fail = function ( $msg, $code = 'error' ) use ( $ajax, $source ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => $msg ), 400 );
		}
		wp_safe_redirect( add_query_arg( 'enquiry', $code, $source ) . '#enquiry' );
		exit;
	};

	if ( ! isset( $_POST['jec_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['jec_nonce'] ) ), 'jec_inquiry' ) ) {
		$fail( __( 'Your session expired. Please refresh the page and try again.', 'jollity' ) );
	}
	// Honeypot: silently accept bots.
	if ( ! empty( $_POST['website'] ) ) {
		$ajax ? wp_send_json_success( array( 'message' => '' ) ) : wp_safe_redirect( $source );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$phone   = preg_replace( '/[^0-9+]/', '', sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$course  = absint( $_POST['course'] ?? 0 );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$success = sanitize_text_field( wp_unslash( $_POST['success'] ?? '' ) );

	$digits = preg_replace( '/[^0-9]/', '', $phone );
	if ( '' === $name || strlen( $digits ) < 10 || strlen( $digits ) > 13 ) {
		$fail( __( 'Please enter your name and a valid mobile number.', 'jollity' ) );
	}

	// Simple rate limit per IP.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'jec_enq_' . md5( $ip );
	if ( get_transient( $key ) ) {
		$fail( __( 'You just sent an enquiry. Please wait a minute before sending another.', 'jollity' ) );
	}
	set_transient( $key, 1, MINUTE_IN_SECONDS );

	$course_title = $course && 'jec_course' === get_post_type( $course ) ? jec_plain_title( $course ) : '';
	$body         = implode(
		"\n",
		array_filter(
			array(
				__( 'Name', 'jollity' ) . ': ' . $name,
				__( 'Mobile', 'jollity' ) . ': ' . $phone,
				$email ? __( 'Email', 'jollity' ) . ': ' . $email : '',
				$course_title ? __( 'Course', 'jollity' ) . ': ' . $course_title : '',
				$message ? __( 'Message', 'jollity' ) . ': ' . $message : '',
				__( 'Page', 'jollity' ) . ': ' . $source,
			)
		)
	);

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'jec_inquiry',
			'post_status'  => 'private',
			/* translators: 1 name 2 course */
			'post_title'   => $course_title ? sprintf( __( '%1$s — %2$s', 'jollity' ), $name, $course_title ) : $name,
			'post_content' => $body,
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_jec_phone', $phone );
		update_post_meta( $post_id, '_jec_email', $email );
		update_post_meta( $post_id, '_jec_course', $course_title );
	}

	$to = jec_mod( 'email', get_option( 'admin_email' ) );
	/* translators: %s name */
	$subject = sprintf( __( 'New course enquiry from %s', 'jollity' ), $name );
	$headers = $email ? array( 'Reply-To: ' . $name . ' <' . $email . '>' ) : array();
	wp_mail( $to, $subject, $body, $headers );

	$msg = $success ? $success : __( 'Thank you! We will call you shortly.', 'jollity' );
	if ( $ajax ) {
		wp_send_json_success( array( 'message' => $msg ) );
	}
	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $source ) . '#enquiry' );
	exit;
}

add_filter( 'manage_jec_inquiry_posts_columns', 'jec_inquiry_columns' );
/**
 * Admin columns for enquiries.
 *
 * @param array $cols Columns.
 */
function jec_inquiry_columns( $cols ) {
	return array(
		'cb'         => $cols['cb'],
		'title'      => __( 'Name', 'jollity' ),
		'jec_phone'  => __( 'Mobile', 'jollity' ),
		'jec_course' => __( 'Course', 'jollity' ),
		'date'       => __( 'Received', 'jollity' ),
	);
}

add_action( 'manage_jec_inquiry_posts_custom_column', 'jec_inquiry_column_content', 10, 2 );
/**
 * Column content.
 *
 * @param string $col Column.
 * @param int    $id  Post ID.
 */
function jec_inquiry_column_content( $col, $id ) {
	if ( 'jec_phone' === $col ) {
		$p = get_post_meta( $id, '_jec_phone', true );
		printf( '<a href="%s">%s</a>', esc_url( jec_tel( $p ) ), esc_html( $p ) );
	} elseif ( 'jec_course' === $col ) {
		echo esc_html( get_post_meta( $id, '_jec_course', true ) );
	}
}
