<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../includes/bootstrap.php';
require_once __DIR__ . '/../../../includes/admin.php';
require_once __DIR__ . '/../../../includes/media.php';
require_once __DIR__ . '/../../../includes/admin_layout.php';

muruli_set_security_headers();
muruli_require_permission('services_manage');
$pdo = get_db_connection();
$rawId = muruli_string_value($_GET['id'] ?? $_POST['id'] ?? '');
$id = $rawId === '' ? null : filter_var($rawId, FILTER_VALIDATE_INT);
$service = ['title' => '', 'short_description' => '', 'description' => '', 'image_path' => null, 'is_active' => 1];
$serviceSlug = '';
$errors = [];
$uploadedImage = null;
$editing = is_int($id) && $id > 0;
$invalidId = $rawId !== '' && !$editing;
if ($invalidId) {
    http_response_code(404);
    $errors[] = 'Choose a valid service.';
}
if ($editing) {
    $statement = $pdo->prepare('SELECT id, title, slug, short_description, description, image_path, is_active FROM services WHERE id = :id LIMIT 1');
    $statement->execute([':id' => $id]);
    $storedService = $statement->fetch();
    if (!$storedService) {
        http_response_code(404);
        $errors[] = 'The requested service does not exist.';
        $editing = false;
        $id = false;
    } else {
        $service = $storedService;
        $serviceSlug = (string) $storedService['slug'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$invalidId) {
    if (!muruli_verify_csrf_token(muruli_string_value($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        $errors[] = 'Your session expired. Reload this page and try again.';
    } else {
        $service = [
            'title' => trim(muruli_string_value($_POST['title'] ?? '')),
            'short_description' => trim(muruli_string_value($_POST['short_description'] ?? '')),
            'description' => trim(muruli_string_value($_POST['description'] ?? '')),
            'image_path' => $editing ? ($service['image_path'] ?? null) : null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if ($service['title'] === '' || strlen($service['title']) > 180) {
            $errors[] = 'Enter a service title up to 180 characters.';
        }
        if ($service['short_description'] === '' || strlen($service['short_description']) > 500) {
            $errors[] = 'Enter a short description up to 500 characters.';
        }
        if ($service['description'] === '' || strlen($service['description']) > 10000) {
            $errors[] = 'Enter a service description up to 10,000 characters.';
        }

        $slug = $editing ? $serviceSlug : muruli_create_slug($service['title']);
        if ($slug === '' || strlen($slug) > 180) {
            $errors[] = 'The service title must produce a valid URL identifier.';
        }
        if (!$errors) {
            $duplicate = $pdo->prepare('SELECT id FROM services WHERE slug = :slug AND id <> :id LIMIT 1');
            $duplicate->execute([':slug' => $slug, ':id' => $editing ? (int) $id : 0]);
            if ($duplicate->fetchColumn()) {
                $errors[] = 'Another service already uses this title or URL identifier.';
            }
        }

        if (!$errors) {
            try {
                $uploadedImage = muruli_store_uploaded_image($_FILES['image'] ?? [], 'services');
            } catch (RuntimeException $exception) {
                $errors[] = $exception->getMessage();
            }
        }

        if (!$errors) {
            try {
                $pdo->beginTransaction();
                $oldImagePath = $editing ? ($service['image_path'] ?? null) : null;
                $imagePath = $uploadedImage !== null
                    ? $uploadedImage['file_path']
                    : (isset($_POST['remove_image']) ? null : $oldImagePath);
                if ($editing) {
                    $statement = $pdo->prepare(
                        'UPDATE services SET title = :title, slug = :slug, short_description = :short_description,
                         description = :description, image_path = :image_path, is_active = :is_active WHERE id = :id'
                    );
                    $statement->execute([
                        ':title' => $service['title'], ':slug' => $slug,
                        ':short_description' => $service['short_description'], ':description' => $service['description'],
                        ':image_path' => $imagePath, ':is_active' => $service['is_active'], ':id' => $id,
                    ]);
                    muruli_log_admin_activity('service_updated', $service['title'], (int) $_SESSION['user_id'], 'service', (int) $id);
                    $message = 'Service updated.';
                } else {
                    $statement = $pdo->prepare(
                        'INSERT INTO services (title, slug, short_description, description, image_path, is_active, created_at, updated_at)
                         VALUES (:title, :slug, :short_description, :description, :image_path, :is_active, NOW(), NOW())'
                    );
                    $statement->execute([
                        ':title' => $service['title'], ':slug' => $slug,
                        ':short_description' => $service['short_description'], ':description' => $service['description'],
                        ':image_path' => $imagePath, ':is_active' => $service['is_active'],
                    ]);
                    $id = (int) $pdo->lastInsertId();
                    muruli_log_admin_activity('service_created', $service['title'], (int) $_SESSION['user_id'], 'service', (int) $id);
                    $message = 'Service added.';
                }
                $pdo->commit();
                if ($imagePath !== $oldImagePath) {
                    muruli_delete_uploaded_image_if_unreferenced($pdo, $oldImagePath);
                }
                header('Location: ' . muruli_base_path() . '/public/admin/services/index.php?message=' . rawurlencode($message), true, 303);
                exit;
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if ($uploadedImage !== null) {
                    muruli_delete_uploaded_image_if_unreferenced($pdo, $uploadedImage['file_path']);
                }
                error_log('Service save failed: ' . $exception->getMessage());
                $errors[] = 'The service could not be saved.';
            } catch (RuntimeException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if ($uploadedImage !== null) {
                    muruli_delete_uploaded_image_if_unreferenced($pdo, $uploadedImage['file_path']);
                }
                $errors[] = 'The service image could not be safely updated.';
            }
        }
    }
}

$csrfToken = muruli_generate_csrf_token();
muruli_render_admin_start($editing ? 'Edit service' : 'Add service', 'Services');
?>
<?php foreach ($errors as $error): ?><p class="notice notice-error" role="alert"><?php echo e($error); ?></p><?php endforeach; ?>
<section class="panel form-panel">
    <form method="post" enctype="multipart/form-data" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
        <?php if ($editing): ?><input type="hidden" name="id" value="<?php echo (int) $id; ?>"><?php endif; ?>
        <label class="wide">Service title <span class="required">*</span><input name="title" maxlength="180" required value="<?php echo e($service['title']); ?>"></label>
        <label class="wide">Short description <span class="required">*</span><textarea name="short_description" maxlength="500" required><?php echo e($service['short_description']); ?></textarea></label>
        <label class="wide">Full description <span class="required">*</span><textarea name="description" maxlength="10000" required><?php echo e($service['description']); ?></textarea></label>
        <?php $serviceImageUrl = muruli_content_image_url('service', (int) ($service['id'] ?? 0), $service['image_path'] ?? null); ?>
        <?php if ($serviceImageUrl !== null): ?>
            <div class="image-preview wide"><img src="<?php echo e($serviceImageUrl); ?>" alt=""><label class="check-row"><input type="checkbox" name="remove_image" value="1"> Remove current service image</label></div>
        <?php endif; ?>
        <label class="wide">Service image<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><small class="help">Optional JPG, PNG, or WebP image up to 5 MB.</small></label>
        <label class="check-row wide"><input type="checkbox" name="is_active" value="1" <?php echo (int) $service['is_active'] === 1 ? 'checked' : ''; ?>> Active on the public website</label>
        <div class="form-actions wide"><button class="button button-primary" type="submit">Save service</button></div>
    </form>
</section>
<?php muruli_render_admin_end(); ?>
