<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/public_site.php';
require_once __DIR__ . '/../includes/public_pages.php';
require_once __DIR__ . '/../includes/public_forms.php';

muruli_set_security_headers();
$siteContext = muruli_get_public_site_context();
$contactContent = muruli_fetch_content_sections(get_db_connection(), ['contact_call_visit', 'contact_message_heading']);
$contactCallVisit = $contactContent['contact_call_visit'];
$contactMessageHeading = $contactContent['contact_message_heading'];
$phone = trim((string) ($siteContext['settings']['business_phone'] ?? ''));
$phoneHref = preg_replace('/[^0-9+]/', '', $phone) ?? '';
$whatsAppNumber = preg_replace('/\D/', '', (string) ($siteContext['settings']['business_whatsapp_number'] ?? '')) ?? '';
$form = muruli_handle_public_enquiry('general', muruli_base_path() . '/public/contact.php');
$success = isset($_GET['sent']) && !empty($_SESSION['public_enquiry_sent']);
unset($_SESSION['public_enquiry_sent']);

muruli_render_public_page_start(
    'Contact Muruli',
    'Contact Muruli Enterprises Limited by phone or send a website enquiry.',
    'contact',
    $siteContext,
    'Get in touch',
    'Contact Muruli',
    'Call the business or send an enquiry. A phone number is required so the team can follow up.',
    'page_contact'
);
?>
<section class="business-page-content">
    <div class="site-container">
        <div class="feature-grid">
            <div class="business-copy">
                <h2><?php echo e($contactCallVisit['title']); ?></h2>
                <?php if ($phoneHref !== ''): ?><p>Call Muruli on <a href="tel:<?php echo e($phoneHref); ?>"><?php echo e($phone); ?></a>, or visit one of the active branches listed below.</p><?php endif; ?>
                <?php if ($whatsAppNumber !== ''): ?><p><a class="button button-primary" href="https://wa.me/<?php echo e($whatsAppNumber); ?>" target="_blank" rel="noopener noreferrer">Chat with Muruli on WhatsApp</a></p><?php endif; ?>
                <?php muruli_render_branch_cards($siteContext['branches'] ?? []); ?>
            </div>
            <div>
                <h2><?php echo e($contactMessageHeading['title']); ?></h2>
                <?php muruli_render_form_messages($form['errors'], $success ? 'Thank you. Your enquiry has been received.' : ''); ?>
                <form class="business-form" method="post" action="<?php echo e(muruli_base_path()); ?>/public/contact.php">
                    <input type="hidden" name="csrf_token" value="<?php echo e(muruli_generate_csrf_token()); ?>">
                    <div class="honeypot-field" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div class="business-form-grid">
                        <label>Name <input type="text" name="name" maxlength="150" autocomplete="name" required value="<?php echo e($form['values']['name']); ?>"></label>
                        <label>Phone number <input type="tel" name="phone" maxlength="30" autocomplete="tel" required value="<?php echo e($form['values']['phone']); ?>"></label>
                        <label>Email <input type="email" name="email" maxlength="190" autocomplete="email" value="<?php echo e($form['values']['email']); ?>"><small>Optional</small></label>
                        <label>Enquiry type
                            <select name="enquiry_type">
                                <?php foreach (['general' => 'General enquiry', 'product_request' => 'Product request', 'service' => 'Service enquiry'] as $value => $label): ?>
                                    <option value="<?php echo e($value); ?>" <?php echo $form['values']['enquiry_type'] === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="wide">Subject <input type="text" name="subject" maxlength="190" value="<?php echo e($form['values']['subject']); ?>"></label>
                        <label class="wide">Product or item requested <input type="text" name="product_request" maxlength="200" value="<?php echo e($form['values']['product_request']); ?>"><small>Optional unless this is a product request.</small></label>
                        <label class="wide">Message <textarea name="message" maxlength="10000" required><?php echo e($form['values']['message']); ?></textarea></label>
                    </div>
                    <button class="button button-primary" type="submit">Send enquiry</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php muruli_render_public_page_end($siteContext); ?>
