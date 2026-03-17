<?php

require_once __DIR__ . '/config/database.php';

try {
    $pdo = getDb();

    // Profile (single row)
    $profileStmt = $pdo->query('SELECT * FROM profile LIMIT 1');
    $profile = $profileStmt ? $profileStmt->fetch() : [];
    if (!$profile) {
        $profile = [];
    }

    // Collections
    $skills = $pdo->query('SELECT * FROM skills ORDER BY sort_order ASC, id ASC')->fetchAll();
    $services = $pdo->query('SELECT * FROM services ORDER BY sort_order ASC, id ASC')->fetchAll();
    $stats = $pdo->query('SELECT * FROM stats ORDER BY sort_order ASC, id ASC')->fetchAll();
    $socialLinks = $pdo->query('SELECT * FROM social_links ORDER BY sort_order ASC, id ASC')->fetchAll();

    // Existing collections
    $projects = $pdo->query('SELECT * FROM portfolio_projects ORDER BY sort_order ASC, id ASC')->fetchAll();
    $testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC')->fetchAll();
} catch (Exception $e) {
    $profile = [];
    $skills = [];
    $services = [];
    $stats = [];
    $socialLinks = [];
    $projects = [];
    $testimonials = [];
}

// Derived values / fallbacks so page still works if DB is empty
$profileName = $profile['full_name'] ?? 'Your Name';
$profileLocation = $profile['location'] ?? 'Your City, Country';
$profileExperience = $profile['experience_years'] ?? '3+ Years';
$profileFreelance = $profile['freelance_status'] ?? 'Available';
$heroBadgeText = $profile['hero_badge'] ?? 'Welcome to my world';
$heroHeadline = $profile['headline'] ?? 'Front-end Developer';
$heroIntro = $profile['hero_intro'] ?? 'I build modern, responsive web applications with clean code and beautiful design.';
$aboutShort = $profile['about_short'] ?? "I'm a passionate developer focused on building high-quality digital experiences.\nI love turning complex problems into simple, beautiful, and intuitive designs.";
$whatIDo = $profile['what_i_do'] ?? 'I specialize in front-end development with a strong focus on responsive design, performance optimization, and modern JavaScript frameworks.';
$contactEmail = $profile['email'] ?? 'you@example.com';
$contactLocation = $profileLocation;
$contactLinkedIn = $profile['linkedin_url'] ?? '#';

$avatarUrl = !empty($profile['avatar_url'])
    ? $profile['avatar_url']
    : 'https://ui-avatars.com/api/?name=' . urlencode($profileName) . '&size=260&background=6366f1&color=fff&font-size=0.4&bold=true';

$footerName = $profileName;

include __DIR__ . '/components/header.php';

include __DIR__ . '/components/hero.php';
include __DIR__ . '/components/about.php';
include __DIR__ . '/components/skills.php';
include __DIR__ . '/components/services.php';
include __DIR__ . '/components/portfolio.php';
include __DIR__ . '/components/testimonials.php';
include __DIR__ . '/components/contact.php';

include __DIR__ . '/components/footer.php';
