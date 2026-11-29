<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/public_site.php';
require_once __DIR__ . '/../../includes/public_pages.php';

muruli_set_security_headers();
$siteContext = muruli_get_public_site_context();
$slug = trim(muruli_string_value($_GET['slug'] ?? ''));
if (!preg_match('/^[a-z0-9-]{1,180}$/', $slug)) {
    http_response_code(404);
    $service = null;
} else {
    $statement = get_db_connection()->prepare(
        'SELECT id, title, slug, short_description, description, image_path
         FROM services WHERE slug = :slug AND is_active = 1 LIMIT 1'
    );
    $statement->execute([':slug' => $slug]);
    $service = $statement->fetch() ?: null;
    if (!$service) {
        http_response_code(404);
    }
}

$title = $service ? (string) $service['title'] : 'Service not found';
$intro = $service ? (string) ($service['short_description'] ?? '') : 'This service page is not available.';
muruli_render_public_page_start(
    $title,
    $intro,
    'services',
    $siteContext,
    'Muruli services',
    $title,
    $intro
);
?>
<section class="business-page-content">
    <div class="site-container business-copy">
        <?php if ($service): ?>
            <?php $serviceImageUrl = muruli_content_image_url('service', (int) $service['id'], $service['image_path'] ?? null); ?>
            <?php if ($serviceImageUrl !== null): ?><img class="service-detail-image" src="<?php echo e($serviceImageUrl); ?>" alt="<?php echo e($service['title']); ?>"><?php endif; ?>
            <p><?php echo nl2br(e($service['description'] ?? '')); ?></p>
            <p class="business-callout">Service availability and any provider requirements should be confirmed directly with Muruli.</p>
            <?php muruli_render_page_contact_cta('Ask about ' . (string) $service['title'], 'Send an enquiry or contact a Muruli branch.', muruli_base_path() . '/public/contact.php', 'service_detail_contact_cta'); ?>
        <?php else: ?>
            <p class="content-empty">The requested service is not currently listed.</p>
            <a class="button button-primary" href="<?php echo e(muruli_base_path()); ?>/public/services/index.php">View services</a>
        <?php endif; ?>
    </div>
</section>
<?php muruli_render_public_page_end($siteContext); ?>
