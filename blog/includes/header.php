<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? SITE_TITLE;
$metaDesc  = $metaDesc  ?? SITE_TAGLINE;
$canonical = $canonical ?? (SITE_URL . ltrim($_SERVER['REQUEST_URI'] ?? '', '/'));
$ogImage   = $ogImage   ?? (SITE_URL . 'assets/og-default.jpg');
$bodyClass = $bodyClass ?? 'blog-body';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(SITE_TITLE) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($metaDesc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($metaDesc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<link href="/css/bootstrap.min.css" rel="stylesheet">
<link href="/css/style.css" rel="stylesheet">
<link href="/css/responsive.css" rel="stylesheet">
<link href="/css/font-awesome.min.css" rel="stylesheet">
<link href="/blog/assets/blog.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:400,500,600,700" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto:400,500,600,700,800" rel="stylesheet">
</head>
<body class="<?= e($bodyClass) ?>">
<header class="blog-site-header">
  <div class="container">
    <div class="blog-header-top">
      <div class="blog-logo"><a href="/index.html"><img src="/images/new-logo.png" alt="INSD Andheri / Ghatkopar" style="height:70px"></a></div>
      <div class="blog-header-title">
        <a href="<?= e(SITE_URL) ?>"><?= e(SITE_TITLE) ?></a>
        <span><?= e(SITE_TAGLINE) ?></span>
      </div>
    </div>
    <nav class="blog-nav">
      <a href="/index.html">Home</a>
      <a href="/about.html">About</a>
      <a href="/news.html">News</a>
      <a href="<?= e(SITE_URL) ?>" class="active">Blog</a>
      <a href="/contact.html">Contact</a>
    </nav>
  </div>
</header>
<main class="blog-main">
