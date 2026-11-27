<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Dynamic XML Sitemap Generator (Clean Extensionless URLs)
 * Standards: Sitemaps XML 0.9 + W3C xhtml hreflang + Google Image Schema
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/app/bootstrap.php';

use App\Core\Database;
use App\Models\Article;
use App\Models\Event;
use App\Models\Program;

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex, follow');

$siteUrl = rtrim(BASE_URL, '/');

// Establish Database Connection
$db = Database::getConnection();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

  <!-- Core Landing Pages (Clean URLs) -->
  <url>
    <loc><?= htmlspecialchars($siteUrl, ENT_XML1) ?>/</loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl, ENT_XML1) ?>/" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
    <image:image>
      <image:loc><?= htmlspecialchars($siteUrl . '/assets/images/bali_neuroscience_hero.jpg', ENT_XML1) ?></image:loc>
      <image:title>Indonesia Neuroscience Institute (INI)</image:title>
      <image:caption>Advancing Neuroscience for a Healthier Indonesia</image:caption>
    </image:image>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/about', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/about?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/about?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/about', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/leadership', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/leadership?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/leadership?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/leadership', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/science-education', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/science-education?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/science-education?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/science-education', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/programs', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/programs?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/programs?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/programs', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/events', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/events?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/events?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/events', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/news-media', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/news-media?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/news-media?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/news-media', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/membership', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/membership?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/membership?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/membership', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/contact', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/contact?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/contact?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/contact', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>

  <url>
    <loc><?= htmlspecialchars($siteUrl . '/verify', ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($siteUrl . '/verify?lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($siteUrl . '/verify?lang=en', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($siteUrl . '/verify', ENT_XML1) ?>" />
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>

  <!-- Dynamic News & Articles (Clean URLs) -->
  <?php
  if ($db) {
      try {
          $articles = $db->query("SELECT id, title_en, title_id, image, publish_date, created_at FROM news WHERE status = 'published' ORDER BY publish_date DESC LIMIT 100")->fetchAll();
          foreach ($articles as $art):
              $artUrl = $siteUrl . '/news-media?article=' . (int)$art['id'];
              $modDate = !empty($art['publish_date']) ? date('Y-m-d', strtotime($art['publish_date'])) : date('Y-m-d');
  ?>
  <url>
    <loc><?= htmlspecialchars($artUrl, ENT_XML1) ?></loc>
    <xhtml:link rel="alternate" hreflang="id" href="<?= htmlspecialchars($artUrl . '&lang=id', ENT_XML1) ?>" />
    <xhtml:link rel="alternate" hreflang="en" href="<?= htmlspecialchars($artUrl . '&lang=en', ENT_XML1) ?>" />
    <lastmod><?= $modDate ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
    <?php if (!empty($art['image'])): 
      $imgLoc = str_starts_with($art['image'], 'http') ? $art['image'] : $siteUrl . '/' . ltrim($art['image'], '/');
    ?>
    <image:image>
      <image:loc><?= htmlspecialchars($imgLoc, ENT_XML1) ?></image:loc>
      <image:title><?= htmlspecialchars($art['title_en'] ?? 'INI Article', ENT_XML1) ?></image:title>
    </image:image>
    <?php endif; ?>
  </url>
  <?php
          endforeach;
      } catch (\Throwable $e) {}
  }
  ?>

</urlset>
