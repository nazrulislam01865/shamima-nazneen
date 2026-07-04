<?php $__env->startSection('title', 'Works | '.$siteSettings->site_name); ?>
<?php $__env->startSection('meta_description', strip_tags($page->get('hero')?->description ?: $siteSettings->seo_description)); ?>
<?php $__env->startSection('page_css', 'works'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $hero = $page->get('hero');
    $contact = $page->get('contact');
    $featuredWorks = $works->where('is_featured', true);
?>
<main id="top" data-initial-category="<?php echo e($activeCategory); ?>">
    <section class="works-page-hero">
        <div class="container">
            <div class="works-title-wrap">
                <div class="section-label"><?php echo e($hero?->eyebrow ?: 'Works'); ?></div>
                <h1><?php echo e($hero?->title ?: 'Works'); ?></h1>
                <div class="subhead">Filmography, television work, theatre, and digital appearances.</div>
                <div class="rich-content"><?php echo $hero?->description; ?></div>
            </div>
        </div>
    </section>

    <section class="works-main">
        <div class="container">
            <div class="works-control-panel">
                <div class="control-field">
                    <label for="workSearch">Search</label>
                    <input id="workSearch" type="search">
                </div>
                <div class="control-field">
                    <label for="yearFilter">Filter by Year</label>
                    <select id="yearFilter">
                        <option value="All Years">All Years</option>
                        <?php $__currentLoopData = $decades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($decade); ?>"><?php echo e($decade); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="control-field">
                    <label for="sortBy">Sort By</label>
                    <select id="sortBy">
                        <option value="latest">Latest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="az">A–Z</option>
                        <option value="category">Category</option>
                    </select>
                </div>
            </div>

            <div class="type-filters" aria-label="Filter by type">
                <button class="type-filter <?php echo e($activeCategory ? '' : 'active'); ?>" data-type="All" data-slug="" type="button">All</button>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="type-filter <?php echo e($activeCategory === $category->slug ? 'active' : ''); ?>" data-type="<?php echo e($category->name); ?>" data-slug="<?php echo e($category->slug); ?>" type="button"><?php echo e($category->name); ?></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if($featuredWorks->isNotEmpty()): ?>
                <section class="featured-strip">
                    <div class="works-section-title">
                        <h2>Featured Works</h2>
                        <div class="works-count">A selected view of notable works from her screen journey.</div>
                    </div>
                    <div class="featured-grid">
                        <?php $__currentLoopData = $featuredWorks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $decade = $work->year ? ((int) floor($work->year / 10) * 10).'s' : '';
                            ?>
                            <article class="featured-work"
                                     data-type="<?php echo e($work->category->name); ?>"
                                     data-category-slug="<?php echo e($work->category->slug); ?>"
                                     data-decade="<?php echo e($decade); ?>"
                                     data-year="<?php echo e($work->year); ?>"
                                     data-title="<?php echo e(mb_strtolower($work->title)); ?>"
                                     data-credit="<?php echo e(mb_strtolower($work->credit ?? '')); ?>"
                                     data-platform="<?php echo e(mb_strtolower($work->platform ?? '')); ?>">
                                <div class="featured-poster">
                                    <?php if($work->image_url): ?>
                                        <img src="<?php echo e($work->image_url); ?>" alt="<?php echo e(\App\Support\MediaLibrary::altTextForPath($work->image_path, $work->title)); ?>" data-fallback-text="<?php echo e(\App\Support\MediaLibrary::fallbackTextForPath($work->image_path, $siteSettings->image_fallback_text)); ?>">
                                    <?php else: ?>
                                        <span class="media-fallback film-background-fallback is-visible"><?php echo e(\App\Support\MediaLibrary::fallbackTextForPath($work->image_path, $siteSettings->image_fallback_text)); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="featured-body">
                                    <div class="work-meta"><span class="badge dark"><?php echo e($work->category->name); ?></span><?php if($work->year): ?><span class="badge"><?php echo e($work->year); ?></span><?php endif; ?></div>
                                    <h3><?php echo e($work->title); ?></h3>
                                    <?php if($work->credit): ?><p><strong>Credit:</strong> <?php echo e($work->credit); ?></p><?php endif; ?>
                                    <p><?php echo e(\Illuminate\Support\Str::limit(strip_tags($work->short_description), 145)); ?></p>
                                    <div class="work-links">
                                        <?php echo $__env->make('frontend.partials.work-detail-button', ['work' => $work], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                        <?php $__currentLoopData = $work->resolved_external_links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $externalLink = \Illuminate\Support\Str::startsWith($link['url'], ['http://', 'https://']);
                                            ?>
                                            <a class="work-external-link" href="<?php echo e($link['url']); ?>" <?php if($externalLink): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?>><?php echo e($link['label']); ?></a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
            <?php endif; ?>

            <div class="credits-wrap">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $categoryWorks = $works->where('category_id', $category->id);
                    ?>
                    <?php if($categoryWorks->isNotEmpty()): ?>
                        <section class="credit-section" id="<?php echo e($category->slug); ?>-section" data-section="<?php echo e($category->name); ?>">
                            <div class="credit-section-head">
                                <div>
                                    <div class="section-label"><?php echo e($category->name); ?></div>
                                    <h2><?php echo e($category->name); ?></h2>
                                </div>
                                <div class="works-count"><?php echo e($categoryWorks->count()); ?> <?php echo e(\Illuminate\Support\Str::plural('credit', $categoryWorks->count())); ?></div>
                            </div>
                            <div class="credit-list">
                                <?php $__currentLoopData = $categoryWorks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $decade = $work->year ? ((int) floor($work->year / 10) * 10).'s' : '';
                                    ?>
                                    <div class="credit-row"
                                         data-type="<?php echo e($category->name); ?>"
                                         data-category-slug="<?php echo e($category->slug); ?>"
                                         data-decade="<?php echo e($decade); ?>"
                                         data-year="<?php echo e($work->year); ?>"
                                         data-title="<?php echo e(mb_strtolower($work->title)); ?>"
                                         data-credit="<?php echo e(mb_strtolower($work->credit ?? '')); ?>"
                                         data-platform="<?php echo e(mb_strtolower($work->platform ?? '')); ?>">
                                        <div class="credit-year"><?php echo e($work->year ?: '—'); ?></div>
                                        <div class="credit-thumb <?php echo e($work->image_url ? '' : 'credit-thumb-empty'); ?>">
                                            <?php if($work->image_url): ?>
                                                <img src="<?php echo e($work->image_url); ?>" alt="<?php echo e(\App\Support\MediaLibrary::altTextForPath($work->image_path, $work->title)); ?>" loading="lazy" data-fallback-text="<?php echo e(\App\Support\MediaLibrary::fallbackTextForPath($work->image_path, $siteSettings->image_fallback_text)); ?>">
                                            <?php else: ?>
                                                <span class="media-fallback is-visible"><?php echo e(\App\Support\MediaLibrary::fallbackTextForPath($work->image_path, $siteSettings->image_fallback_text)); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="credit-title">
                                            <h3><?php echo e($work->title); ?></h3>
                                            <p><?php echo e(\Illuminate\Support\Str::limit(strip_tags($work->short_description), 135)); ?></p>
                                        </div>
                                        <div class="credit-info"><span>Credit / Role</span><?php echo e($work->credit ?: $work->role ?: '—'); ?></div>
                                        <div class="credit-actions">
                                            <?php echo $__env->make('frontend.partials.work-detail-button', ['work' => $work], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            <?php $__currentLoopData = $work->resolved_external_links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $externalLink = \Illuminate\Support\Str::startsWith($link['url'], ['http://', 'https://']);
                                            ?>
                                            <a class="work-external-link" href="<?php echo e($link['url']); ?>" <?php if($externalLink): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?>><?php echo e($link['label']); ?></a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </section>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="no-results" id="noResults">No works matched your filter. Try another category, year, or search term.</div>

            <?php if($contact): ?>
                <div class="bottom-cta">
                    <div>
                        <h2><?php echo e($contact->title); ?></h2>
                        <div class="rich-content"><?php echo $contact->description; ?></div>
                    </div>
                    <div class="hero-actions bottom-cta-actions" style="margin:0">
                        <a class="btn light bottom-cta-inquiry" href="<?php echo e($contact->button_url ?: route('home').'#contact'); ?>"><?php echo e($contact->button_label ?: 'Send Inquiry'); ?></a>
                        <a class="btn outline bottom-cta-biography" href="<?php echo e(route('biography.index')); ?>">View Biography</a>
                        <a class="btn outline bottom-cta-videos" href="<?php echo e(route('videos.index')); ?>">Watch Videos</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php echo $__env->make('frontend.partials.work-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/laravel/shamima-nazneen/resources/views/frontend/works.blade.php ENDPATH**/ ?>