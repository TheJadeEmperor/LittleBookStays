<?php
include('header.php');

// Search results: lists matching blog posts, styled like the blog page.
$lbs_query = get_search_query();
$lbs_shown_ids = array(); // results on this page, so the random posts don't repeat them
?>

<!-- Banner -->
<section id="banner" class="major">
    <div class="inner">
        <span>Search results</span>
        <h1><?php echo $lbs_query !== '' ? '&ldquo;' . esc_html($lbs_query) . '&rdquo;' : 'Search the blog'; ?></h1>
    </div>
</section>

<section id="blog">
    <div class="inner">

    <form class="lbs-search-page" role="search" action="/" method="get" style="margin-bottom: 2em;">
        <input type="search" name="s" value="<?php echo esc_attr($lbs_query); ?>" placeholder="Search the blog..." aria-label="Search the blog">
        <input type="hidden" name="post_type" value="post">
    </form>

    <?php if (have_posts()) : ?>
        <div class="recent-posts-container">
        <?php while (have_posts()) : the_post(); $lbs_shown_ids[] = get_the_ID(); ?>
            <div class="recent-post-item">
                <h2 class="recent-post-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <span><?php echo get_the_date(); ?> by <?php the_author(); ?></span>

                <div class="recent-post-excerpt">
                    <?php the_excerpt(); ?>
                </div>
            </div>
        <?php endwhile; ?>
        </div>

        <div class="pagination" style="text-align: center; margin-top: 2em;">
            <?php
            echo paginate_links(array(
                'mid_size'  => 1,
                'prev_text' => __('« Previous'),
                'next_text' => __('Next »'),
            ));
            ?>
        </div>
    <?php else : ?>
        <p>No posts matched your search. Try a different word, or browse all posts below.</p>
    <?php endif; ?>

        <?php lbs_random_posts($lbs_shown_ids); ?>

        <div class="all-posts-link" style="text-align: center; margin-top: 20px;">
            <a href="/blog" class="button">Back to All Posts</a>
        </div>

    </div>
</section>

<?php
include('footer.php');
?>
