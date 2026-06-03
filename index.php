<?php get_header(); ?>

<main id="primary" class="site-main">
    <section class="hero-section" style="background: linear-gradient(135deg, #60a5fa, #a855f7); padding: 100px 20px; text-align: center; color: white; border-radius: 0 0 50px 50px;">
        <h1 style="font-size: 3rem; margin-bottom: 20px;">Chào Mừng Đến Với Trường Mầm Non Hạnh Phúc</h1>
        <p style="font-size: 1.2rem;">Nơi ươm mầm tương lai cho bé yêu</p>
        <div style="margin-top: 40px;">
            <a href="/tuyen-sinh" style="background: #fbbf24; color: #000; padding: 15px 30px; border-radius: 30px; text-decoration: none; font-weight: bold; margin-right: 15px;">Đăng Ký Tuyển Sinh</a>
            <a href="/tin-tuc" style="background: white; color: #3b82f6; padding: 15px 30px; border-radius: 30px; text-decoration: none; font-weight: bold;">Tin Tức & Sự Kiện</a>
        </div>
    </section>

    <div class="content-container" style="max-width: 1200px; margin: 50px auto; padding: 0 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article style="background: white; padding: 20px; border-radius: 20px; shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                    <h2><?php the_title(); ?></h2>
                    <?php the_excerpt(); ?>
                    <a href="<?php the_permalink(); ?>" style="color: #3b82f6; font-weight: bold;">Xem thêm →</a>
                </article>
            <?php endwhile; endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
