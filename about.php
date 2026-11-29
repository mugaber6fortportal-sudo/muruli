<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/public_site.php';
require_once __DIR__ . '/../includes/public_pages.php';
require_once __DIR__ . '/../includes/content_sections.php';

muruli_set_security_headers();
$pdo = get_db_connection();
$siteContext = muruli_get_public_site_context();
$aboutContent = muruli_fetch_content_sections($pdo, ['about_intro', 'about_history', 'about_mission', 'about_vision']);
$aboutIntro = muruli_require_content_section($aboutContent, 'about_intro');
$aboutHistory = muruli_require_content_section($aboutContent, 'about_history');
$aboutMission = muruli_require_content_section($aboutContent, 'about_mission');
$aboutVision = muruli_require_content_section($aboutContent, 'about_vision');

muruli_render_public_page_start(
    'About Muruli',
    'Learn about Muruli Enterprises Limited, its phone and accessories business, and its Fort Portal and Kyenjojo locations.',
    'about',
    $siteContext,
    'About Muruli',
    'Muruli Enterprises Limited',
    'A phone, accessories, and related digital services business serving Fort Portal and Kyenjojo.',
    'page_about'
);
?>
<section class="business-page-content">
    <div class="site-container business-copy">
        <h2><?php echo e($aboutIntro['title']); ?></h2>
        <?php $aboutImageUrl = muruli_content_section_image_url($aboutIntro); ?>
        <?php if ($aboutImageUrl !== null): ?><img class="content-section-image" src="<?php echo e($aboutImageUrl); ?>" alt="<?php echo e($aboutIntro['title']); ?>"><?php endif; ?>
        <?php muruli_render_content_paragraphs($aboutIntro['content']); ?>
        <h2><?php echo e($aboutHistory['title']); ?></h2>
        <?php muruli_render_content_paragraphs($aboutHistory['content']); ?>
        <?php if (trim((string) $aboutMission['content']) !== ''): ?>
            <h2><?php echo e($aboutMission['title']); ?></h2>
            <?php muruli_render_content_paragraphs($aboutMission['content']); ?>
        <?php endif; ?>
        <?php if (trim((string) $aboutVision['content']) !== ''): ?>
            <h2><?php echo e($aboutVision['title']); ?></h2>
            <?php muruli_render_content_paragraphs($aboutVision['content']); ?>
        <?php endif; ?>
        <h2>Our locations</h2>
        <?php muruli_render_branch_cards($siteContext['branches'] ?? []); ?>
        <?php muruli_render_page_contact_cta('Speak with Muruli', 'Contact the team about phones, accessories, or services.', muruli_base_path() . '/public/contact.php', 'about_contact_cta'); ?>
    </div>
</section>
<?php muruli_render_public_page_end($siteContext); ?>
