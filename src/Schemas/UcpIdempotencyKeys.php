<?php
/**
 * GENERATED FILE - do not edit by hand.
 *
 * Introspected from the live WooCommerce table `wp_wc_ucp_idempotency_keys` (structure only).
 * Regenerate with `bin/generate-schemas.php`.
 *
 * @package WcCoreTables\Schemas
 */

declare( strict_types = 1 );

namespace WcCoreTables\Schemas;

use BerlinDB\Database\Kern\Schema;

defined( 'ABSPATH' ) || exit;

/**
 * @since 0.1.0
 */
class UcpIdempotencyKeys extends Schema {

	/** @var array<int, array<string, mixed>> */
	public $columns = array(
			array( 'name' => 'idempotency_key_id', 'type' => 'bigint', 'unsigned' => true, 'extra' => 'auto_increment', 'primary' => true ),
			array( 'name' => 'idempotency_key', 'type' => 'varchar', 'length' => '191', 'default' => false ),
			array( 'name' => 'request_fingerprint', 'type' => 'char', 'length' => '64', 'default' => false ),
			array( 'name' => 'state', 'type' => 'varchar', 'length' => '16', 'default' => 'in_progress' ),
			array( 'name' => 'response_status', 'type' => 'smallint', 'unsigned' => true, 'allow_null' => true, 'default' => null ),
			array( 'name' => 'response_body', 'type' => 'longtext', 'allow_null' => true, 'default' => null ),
			array( 'name' => 'created_at', 'type' => 'datetime', 'default' => false ),
			array( 'name' => 'completed_at', 'type' => 'datetime', 'allow_null' => true, 'default' => null ),
	);

	/** @var array<int, array<string, mixed>> */
	public $indexes = array(
			array( 'type' => 'key', 'name' => 'created_at', 'columns' => array( 'created_at' ) ),
			array( 'type' => 'unique', 'name' => 'idempotency_key', 'columns' => array( 'idempotency_key' ) ),
			array( 'type' => 'primary', 'columns' => array( 'idempotency_key_id' ) ),
	);
}
