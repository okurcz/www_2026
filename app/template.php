<?php
declare(strict_types=1);
if (!in_array($lang ?? '', ['pl', 'en'], true)) { http_response_code(404); exit; }
$c = require __DIR__ . '/company.php';
$t = require __DIR__ . '/lang/' . $lang . '.php';

require_once __DIR__ . '/counter.php';
$visits = countVisit();

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$base = rtrim($c['url'], '/');
$urls = ['pl' => $base . '/', 'en' => $base . '/en/'];
$schema = ['@context' => 'https://schema.org', '@type' => 'Organization', '@id' => $base . '/#company', 'name' => $c['name'], 'url' => $base, 'taxID' => $c['nip'], 'address' => ['@type' => 'PostalAddress', 'streetAddress' => $c['street'], 'postalCode' => $c['zip'], 'addressLocality' => $c['city'], 'addressCountry' => $c['country']]];
if ($c['email'] !== '') $schema['email'] = $c['email'];
if ($c['phone'] !== '') $schema['telephone'] = $c['phone'];
header('Content-Type: text/html; charset=UTF-8');
header('Content-Language: ' . $lang);
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; style-src 'self'; img-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'none'");
?>
<!doctype html>
<!doctype html>
<html lang="<?= e($lang) ?>">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light dark">
  <title>
    <?=e ($c[ 'name']) ?>|
      <?=e ($t[ 'company']) ?>| IT Lead</title>
  <meta name="description" content="<?= e($t['description']) ?>">
  <link rel="canonical" href="<?= e($urls[$lang]) ?>">
  <link rel="alternate" hreflang="pl" href="<?= e($urls['pl']) ?>">
  <link rel="alternate" hreflang="en" href="<?= e($urls['en']) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e($urls['pl']) ?>">
  <link rel="stylesheet" href="/style.css">
  <script type="application/ld+json">
  <?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>
  </script>
</head>

<body>
  <div class="wrap">
    <header>
      <a class="mono" href="<?= $lang === 'pl' ? '/' : '/en/' ?>">BLINDNET / IT</a>
      <nav aria-label="<?= e($t['nav']) ?>">
        <a href="#company">
          <?=e ($t['company']) ?>
        </a>
        <a href="#skills"><?=e ($t['skills']) ?></a>
        <a href="#practical-skills"><?=e ($t['practical-skills']) ?></a> 
        <a href="#supply"><?=e ($t['supply_title']) ?></a> 
        <a href="/" lang="pl" hreflang="pl"<?= $lang === 'pl' ? ' aria-current="page"' : '' ?>>PL</a>
        <a href="/en/" lang="en" hreflang="en"<?= $lang === 'en' ? ' aria-current="page"' : '' ?>>EN</a>
      </nav>
    </header>
    <main>
      
      <div class="hero">
        <span class="eyebrow">INFRASTRUCTURE / OPERATIONS </span>
        <h2 class="profile-name">
          <?=e ($c[ 'owner']) ?>
        </h2>
        <!-- <p class="role">IT Lead &amp; Infrastructure Engineer</p> -->
        <p class="lead">
          <?=e ($t[ 'lead']) ?>
        </p>
      </div>
            <section>
        <h2>
          <?=e ($t[ 'approach']) ?>
        </h2>
        <p>
          <?=e ($t[ 'principles']) ?>
        </p>
        <p><?=e ($t[ 'qualification']) ?></p> 
      </section>
      <section id="skills">
        <h2>
          <?=e ($t[ 'skills']) ?>
        </h2>
        <div class="grid">
        <?php foreach ($t[ 'skills_list'] as $i=>[$title, $description]): ?>
          <article>
            <span class="num" aria-hidden="true">
              <?=sprintf( '%02d', $i + 1) ?>
            </span>
            <h3>
              <?=e ($title) ?>
            </h3>
            <p>
              <?=e ($description) ?>
            </p>
          </article>
        <?php endforeach; ?>
        </div>
      </section>
      <section id="practical-skills">
        <h2>
          <?=e ($t[ 'practical_title']) ?>
        </h2>
        <p>
          <?=e ($t[ 'practical_intro']) ?>
        </p>
        <div class="grid">
          <?php foreach ($t[ 'practical_skills'] as $i=>$skill): ?>
          <article>
            <span class="num" aria-hidden="true">
              <?=sprintf( '%02d', $i + 1) ?>
            </span>
            <h3>
              <?=e ($skill[ 'title']) ?>
            </h3>
            <p>
              <?=e ($skill[ 'description']) ?>
            </p>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="supply">
        <h2><?= e($t['supply_title']) ?></h2>
        <p><?= e($t['supply_intro']) ?></p>
    
        <div class="grid">
            <?php foreach ($t['supply_list'] as $i => [$title, $description]): ?>
                <article>
                    <span class="num" aria-hidden="true">
                        <?= sprintf('%02d', $i + 1) ?>
                    </span>
                    <h3><?= e($title) ?></h3>
                    <p><?= e($description) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
      </section>
      <section class="company" id="company" aria-labelledby="company-title">
        <div class="eyebrow">
          <?=e ($t[ 'company']) ?>
        </div>
        <h1 id="company-title">
          <?=e ($c[ 'name']) ?>
        </h1>
        <dl class="company-data">
          <div>
            <dt>
              <?=e ($t[ 'nip']) ?>
            </dt>
            <dd>
              <?=e ($c[ 'nip']) ?>
            </dd>
          </div>
          <div>
            <dt>
              <?=e ($t[ 'address']) ?>
            </dt>
            <dd>
              <?=e ($c[ 'street']) ?>
                <br>
                <?=e ($c[ 'zip'] . ' ' . $c[ 'city']) ?>
                  <br>
                  <?=e ($t[ 'country']) ?>
            </dd>
          </div>
          <div>
            <dt>
              <?=e ($t[ 'website']) ?>
            </dt>
            <dd>
              <a href="<?= e($base) ?>">
                <?=e (parse_url($base, PHP_URL_HOST)) ?>
              </a>
            </dd>
          </div>
          <?php foreach ([ 'regon', 'email', 'phone'] as $key): ?>
          <?php if ($c[$key] !=='' ): ?>
          <div>
            <dt>
              <?=e ($t[$key] ?? 'REGON') ?>
            </dt>
            <dd>
              <?php if ($key==='email' ): ?>
              <a href="mailto:<?= e($c[$key]) ?>">
                <?=e ($c[$key]) ?>
              </a>
              <?php elseif ($key==='phone' ): ?>
              <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $c[$key])) ?>">
                <?=e ($c[$key]) ?>
              </a>
              <?php else: ?>
              <?=e ($c[$key]) ?>
                <?php endif; ?>
            </dd>
          </div>
          <?php endif; endforeach; ?>
        </dl>
      </section>
      
    </main>
    <footer>
      <?=e ($c[ 'name']) ?>· IT Infrastructure &amp; Operations</footer>
    <?php if ($visits !== null): ?>
    <span class="counter">
        <?= number_format($visits, 0, ',', ' ') ?>
    </span>
<?php endif; ?>
  </div>
</body>

</html>