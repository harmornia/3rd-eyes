<?php get_header(); /* header.php */?>

		<div class="section"><div class="section_inner"><div class="delay">
			<div class="content">
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				<?php endwhile; endif; ?>
			</div>
		</div></div></div>

<?php get_footer(); /* footer.php */?>
