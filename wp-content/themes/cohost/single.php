<?php
include('header.php');

function get_previous_post_date($format = 'm/d/Y') {
    $previous_post = get_previous_post();
    
    if ($previous_post) {
        // Get the previous post's date
        $previous_post_date = get_the_date($format, $previous_post->ID);
        return $previous_post_date;
    }

    // Return empty string if there is no previous post
    return '';
}

function get_next_post_date($format = 'm/d/Y') {
    $next_post = get_next_post();
    
    if ($next_post) {
        // Get the previous post's date
        $next_post_date = get_the_date($format, $next_post->ID);
        return $next_post_date;
    }

    // Return empty string if there is no previous post
    return '';
}

?>

<?php
// --- Hero banner: the post's featured image, or the site's default banner if none is set ---
$hero_post_id = get_queried_object_id();
$hero_image   = has_post_thumbnail($hero_post_id) ? get_the_post_thumbnail_url($hero_post_id, 'full') : '';
?>
<section id="banner" class="post-hero"<?php if ($hero_image) : ?> style="background-image: url('<?php echo esc_url($hero_image); ?>');"<?php endif; ?>>
    <div class="inner">
        <header class="major">
            <h1><?php echo esc_html(get_the_title($hero_post_id)); ?></h1>
        </header>
        <div class="content">
            <?php $hero_cats = get_the_category($hero_post_id); if ($hero_cats) : ?><p><a href="<?php echo esc_url(get_category_link($hero_cats[0]->term_id)); ?>"><?php echo esc_html($hero_cats[0]->name); ?></a></p><?php endif; ?>
        </div>
    </div>
</section>

<div id="main" class="alt">
<section id="one">
<div class="inner">
    
    <?php
    // Check if there are posts
    if ( have_posts() ) :
        // Loop through the posts
        while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <!-- Post Tags -->
                <div class="post-tags" style="margin-bottom: 0.5em;">
                    <?php
                    // Plain-text tag names (no links — the theme has no tag archive page)
                    $post_tags = get_the_tags();
                    if ($post_tags) {
                        echo '<span>Tags: </span>' . esc_html(implode(', ', wp_list_pluck($post_tags, 'name')));
                    }
                    ?>
                </div>

                <!-- Post Meta Information (e.g., Date, Author) -->
                <div class="post-meta" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5em 1.5em;">
                    <div>
                        <span>Posted on: <?php echo get_the_date(); ?></span>
                        <span> by <a href="#upsell"><?php the_author(); ?></a></span>
                    </div>

                    <!-- Previous / Next post (top) -->
                    <nav class="post-navigation-top" style="white-space: nowrap;">
                        <?php
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                        if ($prev_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" title="<?php echo esc_attr(get_the_title($prev_post)); ?>">&laquo; Previous Post</a>
                        <?php endif;
                        if ($prev_post && $next_post) : ?>
                            <span style="margin: 0 0.5em;">|</span>
                        <?php endif;
                        if ($next_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($next_post)); ?>" title="<?php echo esc_attr(get_the_title($next_post)); ?>">Next Post &raquo;</a>
                        <?php endif; ?>
                    </nav>
                </div>

                <br /><br />

                <!-- Post Content -->
                <div class="post-content">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; // End of the loop.
        endif;
        ?>

        <p>&nbsp;</p>
 
    <footer class="entry-footer">
        <nav class="post-navigation" style="display: flex; justify-content: space-between; padding: 1em 0; border-top: 1px solid #ddd;">
            <div class="prev-post" style="flex: 1; text-align: left;">
                <?php 
                previous_post_link('%link', '« Previous Post: %title'); 
                ?>
            </div>
            <div class="next-post" style="flex: 1; text-align: right;">
                <?php 
                next_post_link('%link', 'Next Post: %title »'); 
                ?>
            </div>
        </nav>


        <?php lbs_random_posts(array(get_queried_object_id())); ?>

        <div class="all-posts-link" style="text-align: center; margin-top: 20px;">
            <a href="/blog" class="button">Back to All Posts</a>
 
            </a>
        </div>
    </footer>

        </div>
    </section>
</div>



<?php
include('footer.php');
?>