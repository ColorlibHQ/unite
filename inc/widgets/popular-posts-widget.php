<?php
/**
 * Plugin Name: Popular Posts
 */

class unite_popular_posts_widget extends WP_Widget {

	/**
	 * Widget setup.
	 */
	function __construct() {
		/* Widget settings. */
		$widget_ops = array( 'classname' => 'unite_tabbed_widget', 'description' => __('Displays tabbed list of popular posts, recent posts & comments', 'unite') );

		/* Widget control settings. */
		$control_ops = array( 'width' => 250, 'height' => 350, 'id_base' => 'unite_tabbed_widget' );

		/* Create the widget. */
		parent::__construct( 'unite_tabbed_widget', __('Unite: Popular Posts Widget', 'unite'), $widget_ops, $control_ops );
	}

	/**
	 * How to display the widget on the screen.
	 */
	function widget( $args, $instance ) {
		/* Our variables from the widget settings. */
		$number      = isset( $instance['number'] ) ? max( 1, absint( $instance['number'] ) ) : 3;
		$date_format = get_option( 'date_format' );
		$post_args   = array(
			'posts_per_page'      => $number,
			'ignore_sticky_posts' => true,
			'post_status'         => 'publish',
			'no_found_rows'       => true,
		);
		?>


        <div class="widget tabbed">
            <div class="tabs-wrapper">
                <ul class="nav nav-tabs">
                      <li class="active"><a href="#popular-posts" data-toggle="tab"><?php _e('Popular', 'unite') ?></a></li>
                      <li><a href="#recent" data-toggle="tab"><?php _e('Recent', 'unite') ?></a></li>
                      <li><a href="#messages" data-toggle="tab"><i class="fa fa-comments tab-comment"></i></a></li>
                </ul>

            <div class="tab-content">
                <ul id="popular-posts" class="tab-pane active">
                    <?php
						$recent_posts = new WP_Query(
							array_merge(
								$post_args,
								array(
									'meta_key' => 'post_views_count',
									'orderby'  => 'meta_value_num',
									'order'    => 'DESC',
								)
							)
						);
						update_post_thumbnail_cache( $recent_posts );
                    ?>

                    <?php while($recent_posts->have_posts()): $recent_posts->the_post(); ?>
                        <li>
                            <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php echo esc_url(get_permalink()); ?>" class="tab-thumb thumbnail" rel="bookmark" title="<?php the_title_attribute(); ?>">
                                <?php the_post_thumbnail( 'unite-tab-small' ); ?>
                            </a>
                            <?php endif; ?>
                            <div class="content">
                                <a class="tab-entry" href="<?php echo esc_url(get_permalink()); ?>" rel="bookmark" title="<?php the_title_attribute(); ?>"><?php the_title(); ?></a>
                                <i>
                                    <?php the_time($date_format) ?>
                                </i>
                            </div>
                        </li>
                    <?php endwhile; ?>

                </ul>
                <?php wp_reset_postdata(); ?>

                <ul id="recent" class="tab-pane">

                    <?php
					$recent_posts = new WP_Query( $post_args );
					update_post_thumbnail_cache( $recent_posts );
                    ?>

                    <?php while($recent_posts->have_posts()): $recent_posts->the_post(); ?>
                        <li>
                            <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php echo esc_url(get_permalink()); ?>" class="tab-thumb thumbnail" rel="bookmark" title="<?php the_title_attribute(); ?>">
                                <?php the_post_thumbnail( 'unite-tab-small' ); ?>
                            </a>
                            <?php endif; ?>
                            <div class="content">
                                <a class="tab-entry" href="<?php echo esc_url(get_permalink()); ?>" rel="bookmark" title="<?php the_title_attribute(); ?>"><?php the_title(); ?></a>
                                <i>
                                    <?php the_time($date_format) ?>
                                </i>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
                <?php wp_reset_postdata(); ?>

                <ul id="messages" class="tab-pane">

                <?php
				$recent_comments = get_comments(
					array(
						'number'      => $number,
						'status'      => 'approve',
						'post_status' => 'publish',
					)
				);
				foreach ( $recent_comments as $comment ) :
					$comment_post = get_post( $comment->comment_post_ID );
					if ( ! $comment_post || post_password_required( $comment_post ) ) {
						continue;
					}
					?>
					<li>
						<div class="content">
							<?php echo $comment->comment_author ? esc_html( $comment->comment_author ) : esc_html__( 'Anonymous', 'unite' ); ?>
							<?php esc_html_e( 'on', 'unite' ); ?>
							<a href="<?php echo esc_url( get_permalink( $comment_post ) ); ?>" rel="bookmark" title="<?php echo esc_attr( get_the_title( $comment_post ) ); ?>">
								<?php echo esc_html( get_the_title( $comment_post ) ); ?>
							</a>
							<p><?php echo esc_html( wp_html_excerpt( $comment->comment_content, 60, '(...)' ) ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
                </ul>
                </div>
            </div>
        </div>

		<?php

	}

	/**
	 * Update the widget settings.
	 */
	function update( $new_instance, $old_instance ) {
		$instance = $old_instance;

		/* The number of posts is an integer; guard the key and coerce it. */
		$instance['number'] = isset( $new_instance['number'] ) ? absint( $new_instance['number'] ) : 3;

		return $instance;
	}


	function form( $instance ) {

		/* Set up some default widget settings. */
		$defaults = array('number' => 3);
		$instance = wp_parse_args( (array) $instance, $defaults ); ?>

		<!-- Number of posts -->
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php _e('Number of posts to show','unite') ?>:</label>
			<input id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" value="<?php echo esc_attr($instance['number']); ?>" size="3" />
		</p>


	<?php
	}
}

?>