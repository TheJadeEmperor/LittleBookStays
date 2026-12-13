<?php
include('header.php');

// Category archive: lists every post in the category, styled like the blog page.
$current_cat = get_queried_object();
?>

<!-- Banner -->
<section id="banner" class="major">
    <div class="inner">
        <span>Category</span>
        <h1><?php echo esc_html(single_cat_title('', false)); ?></h1>
        <?php if (!empty($current_cat->description)) : ?>
            <h2><?php echo esc_html($current_cat->description); ?></h2>
        <?php endif; ?>
    </div>
</section>

<section id="blog">
    <div class="inner">

    <?php if (have_posts()) : ?>
        <div class="recent-posts-container">
        <?php while (have_posts()) : the_post(); ?>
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
        <p>No posts in this category yet.</p>
    <?php endif; ?>

        <div class="all-posts-link" style="text-align: center; margin-top: 20px;">
            <a href="/blog" class="button">Back to All Posts</a>
        </div>

    </div>
</section>

<?php
include('footer.php');
?>
