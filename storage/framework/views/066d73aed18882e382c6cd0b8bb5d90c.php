<?php $__env->startSection('title', 'Biography | '.$siteSettings->site_name); ?>
<?php $__env->startSection('meta_description', strip_tags($page->get('hero')?->description ?: $siteSettings->seo_description)); ?>
<?php $__env->startSection('page_css', 'biography'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $hero = $page->get('hero');
    $gallerySection = $page->get('gallery');
?>
<main id="top">
    <section class="bio-page-hero">
        <div class="container bio-hero-grid">
            <div class="bio-hero-text">
                <div class="bio-kicker"><?php echo e($hero?->eyebrow ?: 'Biography'); ?></div>
                <h1><?php echo e($hero?->title ?: $siteSettings->site_name); ?></h1>
                <div class="bio-designation"><?php echo e($siteSettings->tagline); ?></div>
                <div class="rich-content"><?php echo $hero?->description; ?></div>
            </div>
            <div class="bio-hero-image">
                <img src="<?php echo e($hero?->image_url ?: asset('assets/images/template/embedded-92827328aada.png')); ?>" alt="<?php echo e(\App\Support\MediaLibrary::altTextForPath($hero?->image_path, $siteSettings->site_name.' biography portrait')); ?>" data-fallback-text="<?php echo e(\App\Support\MediaLibrary::fallbackTextForPath($hero?->image_path, $siteSettings->image_fallback_text)); ?>">
            </div>
        </div>
    </section>

    <section class="bio-content-wrap">
        <div class="container bio-layout">
            <aside class="bio-side" aria-label="Biography page navigation">
                <strong>On this page</strong>
                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="#<?php echo e($section->slug); ?>"><?php echo e($section->title); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <a href="#photo-video-gallery">Photos & Videos</a>
            </aside>

            <article class="bio-article">
                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <section class="bio-block" id="<?php echo e($section->slug); ?>">
                        <?php if($section->year_label): ?><div class="bio-section-year"><?php echo e($section->year_label); ?></div><?php endif; ?>
                        <h2><?php echo e($section->title); ?></h2>
                        <div class="rich-content"><?php echo $section->content; ?></div>
                        <?php if($section->image_url): ?>
                            <figure class="bio-inline-image"><img src="<?php echo e($section->image_url); ?>" alt="<?php echo e(\App\Support\MediaLibrary::altTextForPath($section->image_path, $section->title)); ?>" data-fallback-text="<?php echo e(\App\Support\MediaLibrary::fallbackTextForPath($section->image_path, $siteSettings->image_fallback_text)); ?>"></figure>
                        <?php endif; ?>
                    </section>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </article>
        </div>
    </section>

    <?php if($gallerySection && ($images->isNotEmpty() || $videos->isNotEmpty())): ?>
        <section class="media-section" id="photo-video-gallery">
            <div class="container">
                <div class="section-head">
                    <div class="section-label"><?php echo e($gallerySection->eyebrow); ?></div>
                    <h2><?php echo e($gallerySection->title); ?></h2>
                    <div class="lead rich-content"><?php echo $gallerySection->description; ?></div>
                </div>

                <div class="media-tabs">
                    <?php if($images->isNotEmpty()): ?><button class="media-tab active" data-tab="images" type="button">Images</button><?php endif; ?>
                    <?php if($videos->isNotEmpty()): ?><button class="media-tab <?php echo e($images->isEmpty() ? 'active' : ''); ?>" data-tab="videos" type="button">Videos</button><?php endif; ?>
                </div>

                <?php if($images->isNotEmpty()): ?>
                    <div class="media-panel active" id="images">
                        <div class="gallery-preview">
                            <?php $__currentLoopData = $images->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a class="media-card <?php echo e($loop->first ? 'large' : ''); ?>" href="<?php echo e(route('gallery.index')); ?>" aria-label="View <?php echo e($image->title); ?> in gallery">
                                    <img src="<?php echo e($image->image_url); ?>" alt="<?php echo e($image->alt_text ?: $image->title); ?>" data-fallback-text="<?php echo e($image->fallback_text ?: $siteSettings->image_fallback_text); ?>">
                                    <span class="media-caption"><?php echo e($image->category ?: $image->title); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <p style="margin-top:28px"><a class="btn dark" href="<?php echo e(route('gallery.index')); ?>">View Full Gallery</a></p>
                    </div>
                <?php endif; ?>

                <?php if($videos->isNotEmpty()): ?>
                    <div class="media-panel <?php echo e($images->isEmpty() ? 'active' : ''); ?>" id="videos">
                        <div class="video-preview">
                            <?php $__currentLoopData = $videos->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $watchUrl = $video->youtube_watch_url;
                                    $relatedUrl = $video->link_url;
                                    $showRelatedLink = filled($relatedUrl) && $relatedUrl !== $watchUrl;
                                ?>
                                <article class="bio-video-card">
                                    <div class="bio-video-thumb embedded-video-wrap">
                                        <iframe src="<?php echo e($video->embed_url); ?>" title="<?php echo e($video->title); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                    </div>
                                    <div class="bio-video-content">
                                        <h3><a href="<?php echo e($video->youtube_watch_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo e($video->title); ?></a></h3>
                                        <p><?php echo e(\Illuminate\Support\Str::limit(strip_tags($video->description), 125)); ?></p>
                                        <?php if($watchUrl): ?><a class="video-youtube-link" href="<?php echo e($watchUrl); ?>" target="_blank" rel="noopener noreferrer">Watch on YouTube →</a><?php endif; ?>
                                        <?php if($showRelatedLink): ?><a class="video-youtube-link" href="<?php echo e($relatedUrl); ?>" target="_blank" rel="noopener noreferrer"><?php echo e($video->link_name ?: 'Open related link'); ?> →</a><?php endif; ?>
                                    </div>
                                </article>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <p style="margin-top:28px"><a class="btn dark" href="<?php echo e(route('videos.index')); ?>">View All Videos</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/laravel/shamima-nazneen/resources/views/frontend/biography.blade.php ENDPATH**/ ?>