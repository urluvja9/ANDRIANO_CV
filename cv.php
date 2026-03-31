<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function clean(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

function cleanArr(array $arr): array {
    return array_map('clean', $arr);
}

$name          = clean($_POST['full_name']      ?? '');
$title         = clean($_POST['job_title']      ?? '');
$email         = clean($_POST['email']          ?? '');
$phone         = clean($_POST['phone']          ?? '');
$location      = clean($_POST['location']       ?? '');
$linkedin      = clean($_POST['linkedin']       ?? '');
$website       = clean($_POST['website']        ?? '');
$summary       = clean($_POST['summary']        ?? '');
$skills_tech   = clean($_POST['skills_tech']    ?? '');
$skills_soft   = clean($_POST['skills_soft']    ?? '');
$languages     = clean($_POST['languages']      ?? '');
$certifications= clean($_POST['certifications'] ?? '');
$awards        = clean($_POST['awards']         ?? '');
$interests     = clean($_POST['interests']      ?? '');
$accent_color  = clean($_POST['accent_color']   ?? '#ff6eb4');

$allowed_accents = ['#ff6eb4','#ff4d94','#ffafd7','#c9748f','#a0446e','#7b2d52'];
if (!in_array($accent_color, $allowed_accents)) {
    $accent_color = '#ff6eb4';
}

$exp_titles    = cleanArr($_POST['exp_title']   ?? []);
$exp_companies = cleanArr($_POST['exp_company'] ?? []);
$exp_starts    = cleanArr($_POST['exp_start']   ?? []);
$exp_ends      = cleanArr($_POST['exp_end']     ?? []);
$exp_descs     = cleanArr($_POST['exp_desc']    ?? []);

$edu_degrees   = cleanArr($_POST['edu_degree']  ?? []);
$edu_schools   = cleanArr($_POST['edu_school']  ?? []);
$edu_years     = cleanArr($_POST['edu_year']    ?? []);
$edu_gwas      = cleanArr($_POST['edu_gwa']     ?? []);

$photo_src = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $file    = $_FILES['photo'];
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    $finfo   = finfo_open(FILEINFO_MIME_TYPE);
    $mime    = finfo_file($finfo, $file['tmp_name']);

    if (in_array($mime, $allowed) && $file['size'] <= 5 * 1024 * 1024) {
        $raw       = file_get_contents($file['tmp_name']);
        $b64       = base64_encode($raw);
        $photo_src = "data:{$mime};base64,{$b64}";
    }
}

function parseSkills(string $raw): array {
    if ($raw === '') return [];
    return array_filter(array_map('trim', explode(',', $raw)));
}

$tech_skills = parseSkills($skills_tech);
$soft_skills = parseSkills($skills_soft);

function formatMonth(string $ym): string {
    if ($ym === '') return 'Present';
    $ts = strtotime($ym . '-01');
    return $ts ? date('M Y', $ts) : $ym;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $name ? "{$name} — CV" : 'Your CV' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <style>
    :root { --accent: <?= $accent_color ?>; }
  </style>
</head>
<body class="cv-page">

  <div class="cv-toolbar no-print">
    <a href="index.php" class="toolbar-btn back-btn">← Edit CV</a>
    <span class="toolbar-title">Beautifully Yours</span>
    <button class="toolbar-btn print-btn" onclick="window.print()">⊞ Print / Save PDF</button>
  </div>

  <div class="cv-document" id="cvDocument">

    <aside class="cv-sidebar">

      <?php if ($photo_src): ?>
      <div class="cv-photo-wrap">
        <img src="<?= $photo_src ?>" alt="<?= $name ?>" class="cv-photo" />
      </div>
      <?php else: ?>
      <div class="cv-photo-wrap cv-photo-placeholder">
        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
          <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
        </svg>
      </div>
      <?php endif; ?>

      <div class="sidebar-section">
        <h3 class="sidebar-heading">Contact</h3>
        <ul class="contact-list">
          <?php if ($email): ?><li><span class="contact-icon">✉</span><span><?= $email ?></span></li><?php endif; ?>
          <?php if ($phone): ?><li><span class="contact-icon">✆</span><span><?= $phone ?></span></li><?php endif; ?>
          <?php if ($location): ?><li><span class="contact-icon">◎</span><span><?= $location ?></span></li><?php endif; ?>
          <?php if ($linkedin): ?><li><span class="contact-icon">in</span><span><?= $linkedin ?></span></li><?php endif; ?>
          <?php if ($website): ?><li><span class="contact-icon">⬡</span><span><?= $website ?></span></li><?php endif; ?>
        </ul>
      </div>

      <?php if (!empty($tech_skills)): ?>
      <div class="sidebar-section">
        <h3 class="sidebar-heading">Technical Skills</h3>
        <div class="skill-tags">
          <?php foreach ($tech_skills as $sk): ?><span class="skill-tag"><?= $sk ?></span><?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if (!empty($soft_skills)): ?>
      <div class="sidebar-section">
        <h3 class="sidebar-heading">Soft Skills</h3>
        <ul class="plain-list">
          <?php foreach ($soft_skills as $sk): ?><li><?= $sk ?></li><?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if ($languages): ?>
      <div class="sidebar-section">
        <h3 class="sidebar-heading">Languages</h3>
        <ul class="plain-list">
          <?php foreach (parseSkills($languages) as $lang): ?><li><?= $lang ?></li><?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if ($interests): ?>
      <div class="sidebar-section">
        <h3 class="sidebar-heading">Interests</h3>
        <ul class="plain-list">
          <?php foreach (parseSkills($interests) as $int): ?><li><?= $int ?></li><?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

    </aside>

    <main class="cv-main">

      <header class="cv-header">
        <h1 class="cv-name"><?= $name ?: 'Your Name' ?></h1>
        <p class="cv-job-title"><?= $title ?></p>
        <div class="cv-header-line"></div>
      </header>

      <?php if ($summary): ?>
      <section class="cv-section">
        <h2 class="cv-section-title"><span class="title-marker">◆</span> Profile</h2>
        <p class="cv-summary"><?= nl2br($summary) ?></p>
      </section>
      <?php endif; ?>

      <?php
        $hasExp = false;
        foreach ($exp_titles as $i => $t) {
          if ($t || ($exp_companies[$i] ?? '')) { $hasExp = true; break; }
        }
      ?>
      <?php if ($hasExp): ?>
      <section class="cv-section">
        <h2 class="cv-section-title"><span class="title-marker">◆</span> Work Experience</h2>
        <?php foreach ($exp_titles as $i => $exp_title): ?>
          <?php
            $co    = $exp_companies[$i] ?? '';
            $start = formatMonth($exp_starts[$i] ?? '');
            $end   = formatMonth($exp_ends[$i]   ?? '');
            $desc  = $exp_descs[$i] ?? '';
            if (!$exp_title && !$co) continue;
          ?>
          <div class="cv-entry">
            <div class="entry-header">
              <div class="entry-left">
                <h3 class="entry-title"><?= $exp_title ?></h3>
                <p class="entry-sub"><?= $co ?></p>
              </div>
              <div class="entry-dates"><?= $start ?> <?= ($start && $end) ? '–' : '' ?> <?= ($end !== 'Present' || $start) ? $end : '' ?></div>
            </div>
            <?php if ($desc): ?>
            <div class="entry-desc">
              <?php foreach (array_filter(explode("\n", $desc)) as $line): ?>
                <?php $line = trim($line); if ($line) echo "<p>{$line}</p>"; ?>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </section>
      <?php endif; ?>

      <?php
        $hasEdu = false;
        foreach ($edu_degrees as $i => $d) {
          if ($d || ($edu_schools[$i] ?? '')) { $hasEdu = true; break; }
        }
      ?>
      <?php if ($hasEdu): ?>
      <section class="cv-section">
        <h2 class="cv-section-title"><span class="title-marker">◆</span> Education</h2>
        <?php foreach ($edu_degrees as $i => $deg): ?>
          <?php
            $sch = $edu_schools[$i] ?? '';
            $yr  = $edu_years[$i]   ?? '';
            $gwa = $edu_gwas[$i]    ?? '';
            if (!$deg && !$sch) continue;
          ?>
          <div class="cv-entry">
            <div class="entry-header">
              <div class="entry-left">
                <h3 class="entry-title"><?= $deg ?></h3>
                <p class="entry-sub"><?= $sch ?></p>
                <?php if ($gwa): ?><p class="entry-gwa"><?= $gwa ?></p><?php endif; ?>
              </div>
              <?php if ($yr): ?><div class="entry-dates"><?= $yr ?></div><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </section>
      <?php endif; ?>

      <?php if ($certifications): ?>
      <section class="cv-section">
        <h2 class="cv-section-title"><span class="title-marker">◆</span> Certifications</h2>
        <div class="entry-desc">
          <?php foreach (explode("\n", $certifications) as $cert): ?>
            <?php $cert = trim($cert); if ($cert) echo "<p>{$cert}</p>"; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if ($awards): ?>
      <section class="cv-section">
        <h2 class="cv-section-title"><span class="title-marker">◆</span> Awards &amp; Achievements</h2>
        <div class="entry-desc">
          <?php foreach (explode("\n", $awards) as $aw): ?>
            <?php $aw = trim($aw); if ($aw) echo "<p>{$aw}</p>"; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

    </main>
  </div>

</body>
</html>