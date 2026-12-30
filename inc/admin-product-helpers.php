<?php
/**
 * Admin workflow helpers for The Heritage Bling product editor and bulk CSV import.
 *
 * - Pre-attaches Material, Finish, Style / Design, and Stone / Embellishment
 *   attribute panels on "Add New Product" so admins don't have to add them manually.
 * - Provides a one-click CSV import template link in Products -> All Products.
 *
 * @package The_Heritage_Bling
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pre-populates the 4 global attribute panels when creating a new product in WP Admin.
 *
 * Empty attributes are ignored by WooCommerce on save if left unselected.
 *
 * @param array<string, WC_Product_Attribute> $attributes Product attributes.
 * @param WC_Product                          $product    Product object.
 * @return array<string, WC_Product_Attribute>
 */
function the_heritage_bling_prefill_new_product_attributes( $attributes, $product ) {
	global $pagenow;

	if ( ! is_admin() || 'post-new.php' !== $pagenow || ! empty( $attributes ) ) {
		return $attributes;
	}

	if ( ! $product instanceof WC_Product || 'auto-draft' !== $product->get_status() ) {
		return $attributes;
	}

	$slugs    = array( 'material', 'finish', 'style', 'stone' );
	$position = 0;

	foreach ( $slugs as $slug ) {
		$attr_id  = function_exists( 'wc_attribute_taxonomy_id_by_name' ) ? wc_attribute_taxonomy_id_by_name( $slug ) : 0;
		$taxonomy = function_exists( 'wc_attribute_taxonomy_name' ) ? wc_attribute_taxonomy_name( $slug ) : 'pa_' . $slug;

		if ( ! $attr_id || ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}

		$attr = new WC_Product_Attribute();
		$attr->set_id( $attr_id );
		$attr->set_name( $taxonomy );
		$attr->set_options( array() );
		$attr->set_position( $position );
		$attr->set_visible( true );
		$attr->set_variation( false );

		$attributes[ $taxonomy ] = $attr;
		++$position;
	}

	return $attributes;
}
add_filter( 'woocommerce_product_get_attributes', 'the_heritage_bling_prefill_new_product_attributes', 10, 2 );

/**
 * Shows a subtle helper banner with a CSV bulk-import template download on the Products list screen.
 *
 * @return void
 */
function the_heritage_bling_products_admin_csv_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-product' !== $screen->id ) {
		return;
	}

	$csv_path = get_stylesheet_directory() . '/assets/samples/heritage-bling-product-import-template.csv';
	if ( ! file_exists( $csv_path ) || 0 === filesize( $csv_path ) ) {
		return;
	}

	$csv_url    = get_stylesheet_directory_uri() . '/assets/samples/heritage-bling-product-import-template.csv';
	$import_url = admin_url( 'edit.php?post_type=product&page=product_importer' );
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong>The Heritage Bling Catalogue:</strong>
			All 4 global attributes (<em>Material, Finish, Style / Design, Stone / Embellishment</em>) are pre-attached on <strong>Add New</strong>.
			Bulk-importing? <a href="<?php echo esc_url( $csv_url ); ?>" download>Download the pre-mapped CSV template</a> and upload via <a href="<?php echo esc_url( $import_url ); ?>">Products &rarr; Import</a>.
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'the_heritage_bling_products_admin_csv_notice' );
