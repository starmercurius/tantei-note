<?php
/**
 * コラムの一覧の1件（副題は ACF の入力欄。ループの中で使う）
 *
 * @package tantei-jitsuwa
 *
 * @var array $args number: 番号.
 */

$tjtw_subtitle = trim( (string) get_post_meta( get_the_ID(), 'tjtw_subtitle', true ) );
?>
<li><a href="<?php the_permalink(); ?>">
	<span class="no"><?php echo esc_html( sprintf( '%02d', $args['number'] ) ); ?></span>
	<span class="txt">
		<span class="t"><?php the_title(); ?></span>
		<?php if ( $tjtw_subtitle ) : ?>
			<span class="s"><?php echo esc_html( $tjtw_subtitle ); ?></span>
		<?php endif; ?>
	</span>
</a></li>
