<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/admin.php';
require_once __DIR__ . '/../../includes/admin_layout.php';

muruli_set_security_headers();
muruli_init_session();
muruli_require_permission('dashboard_view');

$stats = muruli_dashboard_stats();
muruli_render_admin_start('Dashboard', 'Overview');
?>
<section class="stats">
    <article class="stat-card"><div class="stat-label">Products</div><div class="stat-value"><?php echo (int) $stats['products']; ?></div><small><?php echo (int) $stats['active_products']; ?> active</small></article>
    <article class="stat-card"><div class="stat-label">Brands</div><div class="stat-value"><?php echo (int) $stats['brands']; ?></div></article>
    <article class="stat-card"><div class="stat-label">Categories</div><div class="stat-value"><?php echo (int) $stats['categories']; ?></div></article>
    <article class="stat-card"><div class="stat-label">Customers</div><div class="stat-value"><?php echo (int) $stats['customers']; ?></div><small>From recorded enquiries and requests</small></article>
    <article class="stat-card"><div class="stat-label">Enquiries</div><div class="stat-value"><?php echo (int) $stats['enquiries']; ?></div><small><?php echo (int) $stats['pending_enquiries']; ?> new</small></article>
    <article class="stat-card"><div class="stat-label">Product requests</div><div class="stat-value"><?php echo (int) $stats['product_requests']; ?></div></article>
    <article class="stat-card"><div class="stat-label">Repair requests</div><div class="stat-value"><?php echo (int) $stats['repairs']; ?></div><small><?php echo (int) $stats['pending_repairs']; ?> active</small></article>
    <article class="stat-card"><div class="stat-label">Branches</div><div class="stat-value"><?php echo (int) $stats['branch_count']; ?></div></article>
</section>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-heading"><div><h2>Recent enquiries</h2><p class="muted">Latest customer messages and product requests.</p></div><a class="text-link" href="<?php echo htmlspecialchars(muruli_url('/public/admin/enquiries/index.php'), ENT_QUOTES, 'UTF-8'); ?>">View all</a></div>
        <div class="activity-list">
            <?php if ($stats['recent_enquiries']): ?>
                <?php foreach ($stats['recent_enquiries'] as $enquiry): ?>
                    <div class="activity-item">
                        <strong><a class="text-link" href="<?php echo htmlspecialchars(muruli_url('/public/admin/enquiries/view.php?id=' . (int) $enquiry['id']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($enquiry['name'], ENT_QUOTES, 'UTF-8'); ?></a></strong>
                        <small><?php echo htmlspecialchars((string) $enquiry['subject'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', (string) $enquiry['enquiry_type'])), ENT_QUOTES, 'UTF-8'); ?></small>
                        <small><?php echo htmlspecialchars(ucwords((string) $enquiry['status']), ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars((string) $enquiry['created_at'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No customer enquiries have been received yet.</p>
            <?php endif; ?>
        </div>
    </section>
    <section class="panel">
        <h2>Branch information</h2>
        <div class="branch-list">
            <?php if ($stats['branches']): ?>
                <?php foreach ($stats['branches'] as $branch): ?>
                    <div class="branch-item"><strong><?php echo htmlspecialchars($branch['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <small><?php echo htmlspecialchars((string) ($branch['city'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars((string) ($branch['phone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> · <?php echo (int) $branch['is_active'] === 1 ? 'Active' : 'Inactive'; ?></small></div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="muted">No branch records are available yet.</p>
            <?php endif; ?>
        </div>
    </section>
    <section class="panel">
        <h2>Recent business activities</h2>
        <div class="activity-list">
            <?php if ($stats['recent_activity']): ?>
                <?php foreach ($stats['recent_activity'] as $activity): ?>
                    <div class="activity-item"><strong><?php echo htmlspecialchars((string) $activity['action'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <small><?php echo htmlspecialchars((string) ($activity['details'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></small>
                        <small><?php echo htmlspecialchars((string) ($activity['username'] ?? 'system'), ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars((string) $activity['created_at'], ENT_QUOTES, 'UTF-8'); ?></small></div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="muted">No activity has been recorded yet.</p>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php muruli_render_admin_end(); ?>
