<?php

declare(strict_types=1);

function muruli_homepage_image_path(string $defaultPath): string
{
    $overrides = [
        'assets/slides/hero-phones.svg' => 'assets/slides/homepage-phones.jpg',
        'assets/slides/hero-repairs.svg' => 'assets/slides/homepage-repairs.jpg',
        'assets/slides/hero-digital.svg' => 'assets/slides/homepage-digital-services.jpg',
        'assets/slides/muruli-accessories-shop.jpeg' => 'assets/slides/homepage-accessories.jpg',
        'assets/slides/tecno-camon-phone.webp' => 'assets/slides/homepage-tecno-phone.jpg',
    ];
    $replacementPath = $overrides[$defaultPath] ?? null;
    if ($replacementPath === null) {
        return $defaultPath;
    }

    $absoluteReplacementPath = APP_PUBLIC_PATH . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $replacementPath);

    return is_file($absoluteReplacementPath) ? $replacementPath : $defaultPath;
}

function muruli_slide_image_url(string $relativePath): ?string
{
    $relativePath = str_replace('\\', '/', $relativePath);
    $isUploadedImage = preg_match('~^uploads/slides/[a-f0-9]{32}\.(jpg|jpeg|png|webp)$~', $relativePath) === 1;
    $isBundledImage = preg_match('~^assets/slides/[a-z0-9-]+\.(svg|jpg|jpeg|png|webp)$~i', $relativePath) === 1;

    if (!$isUploadedImage && !$isBundledImage) {
        return null;
    }

    $publicRoot = realpath(APP_PUBLIC_PATH);
    $imagePath = realpath(APP_PUBLIC_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath));
    if ($publicRoot === false || $imagePath === false || !is_file($imagePath)) {
        return null;
    }

    if (strpos($imagePath, $publicRoot . DIRECTORY_SEPARATOR) !== 0) {
        return null;
    }

    return '/public/' . $relativePath;
}

function muruli_valid_slide_destination(string $destination): bool
{
    if ($destination === '') {
        return true;
    }

    if (preg_match('/^#[A-Za-z0-9_-]+$/', $destination) === 1) {
        return true;
    }

    if (preg_match('~^/(?!/)[A-Za-z0-9_./?=&%#-]*$~', $destination) === 1) {
        $path = rawurldecode((string) parse_url($destination, PHP_URL_PATH));
        foreach (explode('/', $path) as $segment) {
            if ($segment === '.' || $segment === '..') {
                return false;
            }
        }
        return true;
    }

    $scheme = strtolower((string) parse_url($destination, PHP_URL_SCHEME));
    return $scheme === 'https' && filter_var($destination, FILTER_VALIDATE_URL) !== false;
}

function muruli_slide_delete_token(int $slideId): string
{
    if ($slideId < 1) {
        throw new InvalidArgumentException('A valid slide ID is required.');
    }

    muruli_init_session();
    $tokens = $_SESSION['homepage_slide_delete_tokens'] ?? [];
    $token = bin2hex(random_bytes(32));
    $tokens[(string) $slideId] = $token;
    $_SESSION['homepage_slide_delete_tokens'] = $tokens;

    return $token;
}

function muruli_verify_slide_delete_token(int $slideId, string $token): bool
{
    if ($slideId < 1 || $token === '') {
        return false;
    }

    muruli_init_session();
    $tokens = $_SESSION['homepage_slide_delete_tokens'] ?? [];
    $key = (string) $slideId;
    $expected = $tokens[$key] ?? '';
    if (!is_string($expected) || $expected === '' || !hash_equals($expected, $token)) {
        return false;
    }

    unset($tokens[$key]);
    if ($tokens) {
        $_SESSION['homepage_slide_delete_tokens'] = $tokens;
    } else {
        unset($_SESSION['homepage_slide_delete_tokens']);
    }

    return true;
}

function muruli_slide_image_is_referenced(PDO $pdo, string $imagePath): bool
{
    $queries = [
        'SELECT 1 FROM homepage_slides WHERE image_path = :path LIMIT 1',
        'SELECT 1 FROM media_library WHERE file_path = :path LIMIT 1',
        'SELECT 1 FROM product_images WHERE file_path = :path LIMIT 1',
        'SELECT 1 FROM repair_images WHERE file_path = :path LIMIT 1',
        'SELECT 1 FROM brands WHERE logo_path = :path LIMIT 1',
        'SELECT 1 FROM services WHERE image_path = :path LIMIT 1',
        'SELECT 1 FROM blog_posts WHERE featured_image = :path LIMIT 1',
        'SELECT 1 FROM website_sections WHERE image_path = :path LIMIT 1',
        'SELECT 1 FROM backups WHERE file_path = :path LIMIT 1',
    ];

    foreach ($queries as $query) {
        $statement = $pdo->prepare($query);
        $statement->execute([':path' => $imagePath]);
        if ($statement->fetchColumn() !== false) {
            return true;
        }
    }

    return false;
}
