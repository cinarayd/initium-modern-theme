<?php get_header(); ?>

<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">Geleceği Kodluyoruz.</h1>
        <p class="hero-subtitle">Initium Software olarak, modern yazılım çözümleriyle işinizi bir sonraki seviyeye taşıyoruz.</p>
        
        <a href="#" class="btn">Projelerimizi İncele</a>
    </div>
</section>

<section class="container" style="padding: 50px 20px;">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            // Normalde burada the_content() olurdu ama modern bir giriş sayfası için içeriği gizliyoruz.
            // Blog yazıları eklersen burada görünecek.
        endwhile;
    endif;
    ?>
</section>

<?php get_footer(); ?>