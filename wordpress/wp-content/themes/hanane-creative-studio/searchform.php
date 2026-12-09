<?php
/**
 * Search form.
 *
 * @package Hanane_Creative_Studio
 */
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="site-search"><?php esc_html_e( 'جست‌وجو', 'hanane-creative' ); ?></label>
	<input type="search" id="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجو…', 'hanane-creative' ); ?>">
	<button type="submit" class="btn btn--gold btn--sm"><?php esc_html_e( 'جست‌وجو', 'hanane-creative' ); ?></button>
</form>
<?php
