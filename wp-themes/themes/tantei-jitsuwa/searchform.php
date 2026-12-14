<?php
/**
 * 検索欄
 *
 * @package tantei-jitsuwa
 */

?>
<form class="search-box" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="キーワードで事例を検索" aria-label="サイト内検索">
	<button type="submit" aria-label="検索"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
</form>
