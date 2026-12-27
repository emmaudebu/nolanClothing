<?php
/**
 * New-order alerts (Ifeanyi, 2026-12-27): WooCommerce's "New order" email goes to
 * Nolasharon@yahoo.com, and a WhatsApp message goes to the number in Customizer → WhatsApp
 * order alerts, sent through the free CallMeBot service. The WhatsApp alert fires on the same
 * status changes as the email (pending or failed → processing, completed or on hold), so
 * unpaid Paystack attempts don't trigger it. It is sent in the background by Action Scheduler,
 * so checkout isn't slowed, and the result is added to the order as a note.
 *
 * @package NolaSharon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Send the "New order" email to the business inbox, once on each site (e.g. the live site
 * after a deploy). Afterwards it is changed in WooCommerce → Settings → Emails → New order.
 */
function nolasharon_order_email_once() {
	if ( get_option( 'nolasharon_order_email_v1' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	update_option( 'nolasharon_order_email_v1', gmdate( 'c' ) );
	$settings              = (array) get_option( 'woocommerce_new_order_settings', array() );
	$settings['enabled']   = 'yes';
	$settings['recipient'] = 'Nolasharon@yahoo.com';
	update_option( 'woocommerce_new_order_settings', $settings );
}
add_action( 'admin_init', 'nolasharon_order_email_once' );

/* WhatsApp -------------------------------------------------------------------------- */

/**
 * Whether WhatsApp alerts are set up.
 *
 * @return bool
 */
function nolasharon_wa_alerts_on() {
	return nolasharon_setting( 'nolasharon_alert_phone' ) && nolasharon_setting( 'nolasharon_alert_key' );
}

/**
 * Send a WhatsApp message to the alert number.
 *
 * @param string $text Message.
 * @return true|string True, or what went wrong.
 */
function nolasharon_wa_send( $text ) {
	$response = wp_remote_get(
		add_query_arg(
			array(
				'phone'  => rawurlencode( '+' . preg_replace( '/\D/', '', nolasharon_setting( 'nolasharon_alert_phone' ) ) ),
				'text'   => rawurlencode( $text ),
				'apikey' => rawurlencode( nolasharon_setting( 'nolasharon_alert_key' ) ),
			),
			'https://api.callmebot.com/whatsapp.php'
		),
		array( 'timeout' => 30 )
	);
	if ( is_wp_error( $response ) ) {
		return $response->get_error_message();
	}
	$body = wp_strip_all_tags( wp_remote_retrieve_body( $response ) );
	if ( 200 === wp_remote_retrieve_response_code( $response ) && false !== stripos( $body, 'queued' ) ) {
		return true;
	}
	return mb_substr( trim( preg_replace( '/\s+/', ' ', $body ) ), 0, 200 );
}

/**
 * Plain-text money for a message.
 *
 * @param float  $amount   Amount.
 * @param string $currency Currency.
 * @return string
 */
function nolasharon_wa_money( $amount, $currency ) {
	return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'currency' => $currency ) ) ), ENT_QUOTES, 'UTF-8' );
}

/**
 * The alert text: order number, total, customer, items, delivery and a link to the order.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function nolasharon_wa_order_text( $order ) {
	$lines = array(
		/* translators: 1: order number, 2: order total. */
		sprintf( __( '🛍️ New order #%1$s: %2$s', 'nolasharon' ), $order->get_order_number(), nolasharon_wa_money( $order->get_total(), $order->get_currency() ) ),
		'',
		trim( $order->get_formatted_billing_full_name() . ' · ' . $order->get_billing_phone(), ' ·' ),
	);
	foreach ( $order->get_items() as $item ) {
		$meta = wp_strip_all_tags( wc_display_item_meta( $item, array( 'echo' => false, 'before' => '', 'after' => '', 'separator' => ', ', 'label_before' => '', 'label_after' => ': ' ) ) );
		$lines[] = '• ' . $item->get_quantity() . ' × ' . $item->get_name() . ( $meta ? ' (' . $meta . ')' : '' );
	}
	$branch = $order->get_meta( '_ns_pickup_branch_name' );
	if ( $branch ) {
		/* translators: %s: branch name. */
		$lines[] = sprintf( __( 'Pickup: %s', 'nolasharon' ), $branch );
	} elseif ( $order->get_shipping_method() ) {
		$lines[] = $order->get_shipping_method() . ( $order->get_shipping_city() || $order->get_billing_city() ? ' · ' . ( $order->get_shipping_city() ? $order->get_shipping_city() : $order->get_billing_city() ) : '' );
	}
	if ( $order->get_payment_method_title() ) {
		/* translators: 1: payment method, 2: order status. */
		$lines[] = sprintf( __( 'Paid with %1$s (%2$s)', 'nolasharon' ), $order->get_payment_method_title(), wc_get_order_status_name( $order->get_status() ) );
	}
	$lines[] = '';
	$lines[] = $order->get_edit_order_url();
	return implode( "\n", $lines );
}

/**
 * Queue the alert when an order becomes a real order (same status changes as the email).
 *
 * @param int $order_id Order ID.
 */
function nolasharon_wa_queue_alert( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! nolasharon_wa_alerts_on() || $order->get_meta( '_ns_wa_alert' ) ) {
		return;
	}
	$order->update_meta_data( '_ns_wa_alert', 'queued' );
	$order->save();
	if ( function_exists( 'as_enqueue_async_action' ) ) {
		as_enqueue_async_action( 'nolasharon_wa_order_alert', array( (int) $order_id ), 'nolasharon' );
	} else {
		nolasharon_wa_order_alert( $order_id );
	}
}
foreach ( array( 'pending_to_processing', 'pending_to_completed', 'pending_to_on-hold', 'failed_to_processing', 'failed_to_completed', 'failed_to_on-hold', 'cancelled_to_processing', 'cancelled_to_completed', 'cancelled_to_on-hold' ) as $nolasharon_transition ) {
	add_action( 'woocommerce_order_status_' . $nolasharon_transition, 'nolasharon_wa_queue_alert' );
}

/**
 * Send the alert and note the result on the order.
 *
 * @param int $order_id Order ID.
 */
function nolasharon_wa_order_alert( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || 'sent' === $order->get_meta( '_ns_wa_alert' ) ) {
		return;
	}
	$result = nolasharon_wa_send( nolasharon_wa_order_text( $order ) );
	if ( true === $result ) {
		$order->update_meta_data( '_ns_wa_alert', 'sent' );
		$order->add_order_note( __( 'WhatsApp order alert sent.', 'nolasharon' ) );
	} else {
		/* translators: %s: error from CallMeBot. */
		$order->add_order_note( sprintf( __( 'WhatsApp order alert failed: %s', 'nolasharon' ), $result ) );
	}
	$order->save();
}
add_action( 'nolasharon_wa_order_alert', 'nolasharon_wa_order_alert' );

/**
 * Send a test message when the alert number or key is saved in the Customizer.
 *
 * @param WP_Customize_Manager $manager Customizer.
 */
function nolasharon_wa_test_on_save( $manager ) {
	$changed = array_intersect( array_keys( $manager->unsanitized_post_values() ), array( 'nolasharon_alert_phone', 'nolasharon_alert_key' ) );
	if ( ! $changed || ! nolasharon_wa_alerts_on() ) {
		return;
	}
	$result = nolasharon_wa_send( __( '✅ WhatsApp order alerts are on for NolaSharon Clothing. You will get a message here for every new order.', 'nolasharon' ) );
	set_transient( 'nolasharon_wa_test', true === $result ? 'ok' : $result, HOUR_IN_SECONDS );
}
add_action( 'customize_save_after', 'nolasharon_wa_test_on_save' );

/**
 * Report the test result in wp-admin.
 */
function nolasharon_wa_test_notice() {
	$result = get_transient( 'nolasharon_wa_test' );
	if ( ! $result || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	delete_transient( 'nolasharon_wa_test' );
	if ( 'ok' === $result ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'WhatsApp order alerts: test message sent. Check your WhatsApp.', 'nolasharon' ) . '</p></div>';
	} else {
		/* translators: %s: error from CallMeBot. */
		echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( sprintf( __( 'WhatsApp order alerts: the test message failed (%s). Check the number and API key in Customize → NolaSharon Settings → WhatsApp order alerts.', 'nolasharon' ), $result ) ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'nolasharon_wa_test_notice' );
