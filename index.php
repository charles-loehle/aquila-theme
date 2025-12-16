<?php

/**
 * Main template file
 * 
 * @package Aquila
 */

get_header();
?>


<div class="content" id="primary">
	<main id="main" class="site-main mt-5">
		<?php
		if (have_posts()) :
		?>
			<div class="container">
				<?php
				// if is blog homepage and not main homepage
				if (is_home() && !is_front_page()) {
				?>
					<header class="mb-5">
						<h1 class="page-title">
							<?php single_post_title(); ?>
						</h1>
					</header>
				<?php
				}
				?>


				<div class="row">
					<?php
					// generates a 3 column layout
					$index = 0;
					$no_of_columns = 3;

					// case: index = 0
					// start the loop 
					while (have_posts()) {
						the_post();

						if (($index % $no_of_columns) === 0) {
					?>
							<div class="col-lg-4 col-md-6 col-sm-12">
							<?php
						}
						get_template_part('template-parts/content');
						$index++;

						// if index is greater than 0 and a multiple of 3, end the div 
						if ($index !== 0 && $index % $no_of_columns === 0) {
							?>
							</div>
					<?php
						}
					}
					?>
				</div>
			</div>
		<?php
		else :
			get_template_part('template-parts/content-none');
		endif;
		?>
	</main>
</div>

<?php get_footer();
