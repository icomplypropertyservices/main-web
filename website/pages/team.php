<?php
/**
 * Meet the Team — iComply FM team and registered specialist partners.
 * iComply does not itself hold Gas Safe, NAPIT, NICEIC or BAFE registration.
 */
require_once __DIR__ . '/../config.php';

$phoneDisplay = '07517 806082';
$phoneHref = 'tel:' . preg_replace('/\s+/', '', PHONE);
$email = defined('EMAIL') ? EMAIL : 'icomplypropertyservices@gmail.com';

$pageTitle = 'Meet the Team | iComply Property Services | ' . $phoneDisplay;
$metaDesc = 'Meet the iComply Property Services team and our registered specialist partners. We work as a facilities management (FM) company. Fully insured with £1 million public liability. Call ' . $phoneDisplay . '.';
$metaKeywords = 'iComply team, Jack Scott, Taylor Barlow, Falcon Plumbing and Heating, Ashley Weatherston, Switched On Electrical, Daniel Delaney, Gas Safe 962677, NAPIT, facilities management Stockport';
$ogImage = url('/assets/images/heroes/about-team.jpg');
$canonicalUrl = url('/pages/team');
$metaRobots = 'index, follow, max-image-preview:large';

$gasSafeCheckUrl = 'https://www.gassaferegister.co.uk/checkit';
$napitSearchUrl = 'https://search.napit.org.uk/';
$uniformSrc = assetUrl('/assets/images/brand/icomply-new-uniforms-2027.jpg');

$icomplyPeople = [
    ['name' => 'Jack Scott', 'role' => 'Owner and Head Engineer', 'initials' => 'JS'],
    ['name' => 'Taylor Barlow', 'role' => 'Apprentice', 'initials' => 'TB'],
];
$falconPeople = [
    [
        'name' => 'Ashley Weatherston',
        'role' => 'Qualified Gas Engineer',
        'initials' => 'AW',
        'note' => 'Gas Safe registration number 962677 (Falcon Plumbing and Heating).',
    ],
];
$switchedOnPeople = [
    ['name' => 'Jack Scott', 'role' => 'Qualified Electrician', 'initials' => 'JS'],
    ['name' => 'Daniel Delaney', 'role' => 'Qualified Electrician', 'initials' => 'DD'],
];

$teamSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebPage',
            '@id' => url('/pages/team') . '#webpage',
            'url' => url('/pages/team'),
            'name' => 'Meet the Team | iComply Property Services',
            'description' => $metaDesc,
            'isPartOf' => ['@type' => 'WebSite', 'name' => SITE_NAME, 'url' => SITE_URL],
        ],
        [
            '@type' => 'Organization',
            '@id' => url('/pages/team') . '#icomply',
            'name' => SITE_NAME,
            'url' => SITE_URL,
            'telephone' => $phoneDisplay,
            'email' => $email,
            'description' => 'Facilities management company. iComply does not itself hold Gas Safe, NAPIT, NICEIC or BAFE registration. Regulated work is carried out by registered specialist partners.',
        ],
    ],
];

$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'How do I get a quote?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Call or WhatsApp 07517 806082, or email icomplypropertyservices@gmail.com with the site address and what you need. We will come back with a written quote or the questions we need answered first.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Who carries out gas and electrical work?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Gas work is carried out by Falcon Plumbing and Heating (Gas Safe registration number 962677). All electrical work is carried out and certified by Switched On Electrical, our NAPIT-registered partner. iComply does not itself hold Gas Safe, NAPIT, NICEIC or BAFE registration.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'Who makes Building Regulations and Gas Safe notifications?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'All Building Regulations and Gas Safe notifications are made by these registered engineers on behalf of iComply FM.',
            ],
        ],
    ],
];

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require SITE_ROOT . '/includes/header.php';

/**
 * @param list<array{name:string,role:string,initials:string,note?:string}> $people
 */
function icomplyTeamCards(array $people): void
{
    foreach ($people as $person) {
        $name = htmlspecialchars($person['name'], ENT_QUOTES, 'UTF-8');
        $role = htmlspecialchars($person['role'], ENT_QUOTES, 'UTF-8');
        $initials = htmlspecialchars($person['initials'], ENT_QUOTES, 'UTF-8');
        $note = isset($person['note']) ? htmlspecialchars($person['note'], ENT_QUOTES, 'UTF-8') : '';
        // Use <div>, not <article>: the site quality-floor injects before the last </article>.
        echo '<div class="border border-zinc-200 rounded-3xl p-6 bg-white hover:border-[#FF6B00] transition">';
        echo '  <div class="flex items-start gap-4">';
        echo '    <div class="w-16 h-16 rounded-full bg-[#0B1F3A] text-white flex items-center justify-center text-lg font-semibold shrink-0" aria-hidden="true">' . $initials . '</div>';
        echo '    <div>';
        echo '      <h3 class="text-xl font-semibold tracking-tight text-[#0B1F3A]">' . $name . '</h3>';
        echo '      <p class="mt-1 text-sm text-zinc-600">' . $role . '</p>';
        if ($note !== '') {
            echo '      <p class="mt-3 text-sm text-zinc-700">' . $note . '</p>';
        }
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
    }
}
?>
<script type="application/ld+json"><?= json_encode($teamSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<main id="team-page">
<!-- HERO -->
<section class="page-hero relative overflow-hidden bg-[#0B1F3A] text-white">
    <div class="relative max-w-7xl mx-auto px-6 py-14 md:py-20">
        <nav class="text-xs text-white/50 mb-6 flex flex-wrap gap-2 items-center" aria-label="Breadcrumb">
            <a href="<?= rtrim(SITE_URL, '/') ?>/" class="hover:text-white">Home</a>
            <span>/</span>
            <span class="text-white/80">Meet the Team</span>
        </nav>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs tracking-widest uppercase mb-5">
            <span class="w-2 h-2 rounded-full bg-[#FF6B00]"></span>
            iComply FM · Stockport SK2 5DE
        </div>
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-semibold tracking-tighter leading-[1.05]">
            Meet the<br>
            <span class="text-[#FF6B00]">Team</span>
        </h1>
        <p class="mt-6 text-lg md:text-xl text-white/80 max-w-3xl">
            iComply Property Services works as a facilities management (FM) company: we manage your job end to end and use registered specialists for regulated work. iComply does not hold these accreditations itself, but we are fully insured (£1 million public liability) and every job is carried out properly and above board.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?= htmlspecialchars($phoneHref, ENT_QUOTES, 'UTF-8') ?>" class="px-8 py-4 rounded-2xl bg-[#FF6B00] hover:bg-orange-600 font-semibold text-white"><?= htmlspecialchars($phoneDisplay, ENT_QUOTES, 'UTF-8') ?></a>
            <a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" class="px-8 py-4 rounded-2xl bg-white text-[#0B1F3A] font-semibold hover:bg-zinc-100"><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></a>
            <a href="<?= url('/contact.php') ?>" class="px-8 py-4 rounded-2xl border border-white/40 font-semibold hover:bg-white/10">Get a free quote</a>
        </div>
    </div>
</section>

<!-- UNIFORMS -->
<section class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-12 md:py-16 grid lg:grid-cols-2 gap-10 items-center">
        <div>
            <div class="text-xs uppercase tracking-[3px] text-[#FF6B00] font-semibold">New for 2027</div>
            <h2 class="text-3xl md:text-4xl font-semibold tracking-tight text-[#0B1F3A] mt-2">New uniforms coming in 2027</h2>
            <p class="mt-4 text-zinc-600 max-w-xl">Navy and orange softshells for the team in the new year. Photos of Jack, Taylor and Ashley will be added to this page when they are ready — initials are shown as placeholders for now.</p>
        </div>
        <div class="rounded-3xl overflow-hidden border border-zinc-200 bg-zinc-50">
            <img src="<?= htmlspecialchars($uniformSrc, ENT_QUOTES, 'UTF-8') ?>" alt="iComply Property Services navy and orange softshell uniform, coming in 2027" class="brand w-full h-auto object-cover" width="1200" height="800" data-pe-slot="real-photo">
        </div>
    </div>
</section>

<!-- ICOMPLY -->
<section id="icomply-property-services" class="max-w-7xl mx-auto px-6 py-16 md:py-20">
    <div class="text-xs uppercase tracking-[3px] text-[#FF6B00] font-semibold">Facilities management</div>
    <h2 class="text-3xl md:text-4xl font-semibold tracking-tight text-[#0B1F3A] mt-2">iComply Property Services</h2>
    <p class="mt-4 text-zinc-600 max-w-3xl">The iComply team manages your job from first enquiry through to completion.</p>
    <div class="mt-8 grid sm:grid-cols-2 gap-5">
        <?php icomplyTeamCards($icomplyPeople); ?>
    </div>
</section>

<!-- FALCON -->
<section id="falcon-plumbing-and-heating" class="bg-zinc-50 border-y">
    <div class="max-w-7xl mx-auto px-6 py-16 md:py-20">
        <div class="text-xs uppercase tracking-[3px] text-[#FF6B00] font-semibold">Gas</div>
        <h2 class="text-3xl md:text-4xl font-semibold tracking-tight text-[#0B1F3A] mt-2">Falcon Plumbing and Heating</h2>
        <p class="mt-4 text-zinc-600 max-w-3xl">Gas work is carried out by Falcon Plumbing and Heating. iComply does not itself hold Gas Safe registration.</p>
        <div class="mt-8 grid sm:grid-cols-2 gap-5">
            <?php icomplyTeamCards($falconPeople); ?>
        </div>
        <p class="mt-6 text-sm text-zinc-700 max-w-3xl">
            Check this registration on the official Gas Safe Register:
            <a href="<?= htmlspecialchars($gasSafeCheckUrl, ENT_QUOTES, 'UTF-8') ?>" class="text-[#FF6B00] font-semibold underline hover:text-[#0B1F3A]" rel="noopener noreferrer" target="_blank"><?= htmlspecialchars($gasSafeCheckUrl, ENT_QUOTES, 'UTF-8') ?></a>
        </p>
    </div>
</section>

<!-- SWITCHED ON -->
<section id="switched-on-electrical" class="max-w-7xl mx-auto px-6 py-16 md:py-20">
    <div class="text-xs uppercase tracking-[3px] text-[#FF6B00] font-semibold">Electrical</div>
    <h2 class="text-3xl md:text-4xl font-semibold tracking-tight text-[#0B1F3A] mt-2">Switched On Electrical</h2>
    <p class="mt-4 text-zinc-600 max-w-3xl">All electrical work is carried out and certified by Switched On Electrical, our NAPIT-registered partner. iComply is not NAPIT, NICEIC or BAFE registered.</p>
    <div class="mt-8 grid sm:grid-cols-2 gap-5">
        <?php icomplyTeamCards($switchedOnPeople); ?>
    </div>
    <p class="mt-6 text-sm text-zinc-700 max-w-3xl">
        Search the official NAPIT register:
        <a href="<?= htmlspecialchars($napitSearchUrl, ENT_QUOTES, 'UTF-8') ?>" class="text-[#FF6B00] font-semibold underline hover:text-[#0B1F3A]" rel="noopener noreferrer" target="_blank"><?= htmlspecialchars($napitSearchUrl, ENT_QUOTES, 'UTF-8') ?></a>
    </p>
</section>

<!-- CLOSING -->
<section class="bg-[#0B1F3A] text-white" data-quality-floor="1">
    <div class="max-w-7xl mx-auto px-6 py-16 md:py-20">
        <h2 class="text-2xl md:text-3xl font-semibold tracking-tight">Notifications</h2>
        <p class="mt-4 text-lg text-white/85 max-w-3xl">All Building Regulations and Gas Safe notifications are made by these registered engineers on behalf of iComply FM.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?= htmlspecialchars($phoneHref, ENT_QUOTES, 'UTF-8') ?>" class="px-8 py-4 rounded-2xl bg-[#FF6B00] hover:bg-orange-600 font-semibold text-white"><?= htmlspecialchars($phoneDisplay, ENT_QUOTES, 'UTF-8') ?></a>
            <a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" class="px-8 py-4 rounded-2xl bg-white text-[#0B1F3A] font-semibold hover:bg-zinc-100"><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></a>
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="team-faq" class="max-w-7xl mx-auto px-6 py-16">
    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-[#0B1F3A]">Questions</h2>
    <div class="mt-8 space-y-6 max-w-3xl">
        <div>
            <h3 class="font-semibold text-[#0B1F3A]">How do I get a quote?</h3>
            <p class="mt-2 text-zinc-600">Call or WhatsApp 07517 806082, or email icomplypropertyservices@gmail.com with the site address and what you need. We will come back with a written quote or the questions we need answered first.</p>
        </div>
        <div>
            <h3 class="font-semibold text-[#0B1F3A]">Who carries out gas and electrical work?</h3>
            <p class="mt-2 text-zinc-600">Gas work is carried out by Falcon Plumbing and Heating (Gas Safe registration number 962677). All electrical work is carried out and certified by Switched On Electrical, our NAPIT-registered partner. iComply does not itself hold Gas Safe, NAPIT, NICEIC or BAFE registration.</p>
        </div>
        <div>
            <h3 class="font-semibold text-[#0B1F3A]">Who makes Building Regulations and Gas Safe notifications?</h3>
            <p class="mt-2 text-zinc-600">All Building Regulations and Gas Safe notifications are made by these registered engineers on behalf of iComply FM.</p>
        </div>
    </div>
</section>
</main>

<section class="max-w-3xl mx-auto px-6 py-10">
    <?php require_once SITE_ROOT . '/includes/share.php'; ?>
    <?= shareButtonsHtml($pageTitle, $metaDesc) ?>
</section>

<?php require SITE_ROOT . '/includes/footer.php'; ?>
