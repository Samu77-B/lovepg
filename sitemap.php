<?php
// Dynamic sitemap.xml - automatically uses the current domain
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domain = $_SERVER['HTTP_HOST'];
$base_url = $protocol . $domain;
$current_date = date('Y-m-d');
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
  
  <!-- Homepage: Palmers Green area guide, businesses, events, Christmas 2026 -->
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/LPG-Xmas2025-PillerBox.jpg', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Christmas on Aldermans Hill, Palmers Green</image:title>
      <image:caption>Love Palmers Green homepage hero — Christmas lights on Aldermans Hill, Palmers Green N13</image:caption>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/xmas-lights-2026-tree.jpg', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Palmers Green Christmas tree lights 2026</image:title>
      <image:caption>The Palmers Green Christmas tree lit at The Triangle after the 26 November 2026 switch-on</image:caption>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/xmas-lights-2026-community.jpg', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Palmers Green Christmas Tree Lights switch-on 2026</image:title>
      <image:caption>Families and local guests at the Palmers Green Christmas Tree Lights switch-on</image:caption>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/xmas-lights-2026-elves.jpg', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Festive helpers at Palmers Green Christmas Tree Lights 2026</image:title>
      <image:caption>Festive helpers at the Palmers Green Christmas Tree Lights switch-on</image:caption>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/stocking-hunt-2026.png', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Palmers Green Town Centre Christmas Stocking Hunt 2026</image:title>
      <image:caption>Christmas Stocking Hunt prize draw Saturday 5 December 2026 at Hommix and Bloomsbury Court Interiors</image:caption>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/aksular-christmas2026.png', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Aksular Restaurant Christmas lights, festive delights</image:title>
      <image:caption>10% off at Aksular Restaurant, Palmers Green, on Thursday 26 November 2026</image:caption>
    </image:image>
  </url>
  
  <!-- Main Pages -->
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/index.php', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/LPG-Xmas2025-PillerBox.jpg', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Christmas on Aldermans Hill, Palmers Green</image:title>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/xmas-lights-2026-tree.jpg', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Palmers Green Christmas tree lights 2026</image:title>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/stocking-hunt-2026.png', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Palmers Green Town Centre Christmas Stocking Hunt 2026</image:title>
    </image:image>
    <image:image>
      <image:loc><?php echo htmlspecialchars($base_url . '/images/aksular-christmas2026.png', ENT_XML1, 'UTF-8'); ?></image:loc>
      <image:title>Aksular Restaurant Christmas lights, festive delights</image:title>
    </image:image>
  </url>
  
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/history.php', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/the-commitee.php', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/our-vision.php', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  
  <!-- Legal Pages -->
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/privacy-policy.php', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.3</priority>
  </url>
  
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/terms-of-service.php', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.3</priority>
  </url>
  
  <url>
    <loc><?php echo htmlspecialchars($base_url . '/cookie-policy.php', ENT_XML1, 'UTF-8'); ?></loc>
    <lastmod><?php echo $current_date; ?></lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.3</priority>
  </url>
  
</urlset>
