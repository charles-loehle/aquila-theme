<?php

/**
 * The template for displaying a message that posts cannot be found
 * 
 * @package aquila
 */
?>
<section class="no-result not-found">
	<header class="page-header">
		<h1 class="page-title">
			<?php esc_html_e('Nothing found', 'aquila'); ?>
		</h1>
	</header>

	<div class="page-content">
		<?php
		if (is_home() && current_user_can('publish_posts')) { ?>
			<p>
				<?php
				printf(
					wp_kses(
						__('Ready to publish your first post? <a href="%s">Get started</a>', 'aquila'),
						[
							['a' => ['href' => []]]
						]
					)
				);
				?>
			</p>
		<?php
		} elseif (is_search()) {
		?>
			<p>
				<?php esc_html_e('Nothing matched your search', 'aquila'); ?>
			</p>
		<?php
			get_search_form();
		} else {
		?>
			<?php esc_html_e('Not found', 'aquila'); ?>
		<?php
			get_search_form();
		}
		?>
	</div>
</section>