<?php
/**
 * よく読まれている事例の1件（ループの中で使う）
 *
 * @package tantei-jitsuwa
 *
 * @var array $args number: 順位.
 */

?>
<li><a href="<?php the_permalink(); ?>">
	<span class="thumb">
		<span class="no"><?php echo esc_html( $args['number'] ); ?></span>
		<span class="img">
		<?php
		the_post_thumbnail(
			'medium',
			array(
				'alt'   => '',
				'sizes' => '96px',
			)
		);
		?>
		</span>
	</span>
	<span class="t"><?php the_title(); ?></span>
</a></li>
