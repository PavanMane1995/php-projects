<?php
// Shows the event from banners/events/ whose dates include today
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$event = null;

foreach (glob(__DIR__ . '/events/*.php') ?: [] as $file) {
    $e = include $file;
    if ($today >= $e['from'] && $today <= $e['to'] && (!$event || $e['from'] > $event['from'])) {
        $event = $e;
    }
}
if (!$event) return; // no event: the page looks normal

$background = $event['background'];
if (!empty($event['image']) && is_file(__DIR__ . '/../' . $event['image'])) {
    $background = "url('{$event['image']}') center/cover, $background";
}
?>
<style>
    section:has(a.card-lift) {
        position: relative;
        background: <?= $background ?>;
        border-radius: 2rem;
    }
    section:has(a.card-lift)::before {
        content: "<?= $event['title'] ?>";
        display: block;
        text-align: center;
        font: 800 clamp(1.6rem, 4vw, 3rem)/1.3 'Poppins', sans-serif;
        color: #FFD873;
        text-shadow: 0 3px 12px rgba(0,0,0,.45);
        margin-bottom: 1.5rem;
    }
    section:has(a.card-lift) h2,
    section:has(a.card-lift) p:not(.card-lift p) { color: #fff; }
    a.card-lift { position: relative; border: 3px solid #fff; }
    a.card-lift::after {
        content: "<?= $event['tag'] ?>";
        position: absolute;
        top: .75rem;
        right: .75rem;
        z-index: 3;
        background: #FFD873;
        color: #1B1033;
        font-size: .75rem;
        font-weight: 700;
        padding: .3rem .75rem;
        border-radius: 999px;
    }
        /* tidy-up */
        section:has(a.card-lift) {
            margin: 1.5rem 1rem;
            padding-top: 2rem !important;
            padding-bottom: 2.5rem !important;
        }
        section:has(a.card-lift)::before {
            font-size: clamp(1.2rem, 2.5vw, 1.8rem);
            margin-bottom: .5rem;
        }
        section:has(a.card-lift) h2 {
            font-size: clamp(1.5rem, 3vw, 2.25rem) !important;
            margin-top: 0;
            margin-bottom: .25rem !important;
        }
        section:has(a.card-lift) h2 + p {
            margin-bottom: 0 !important;
        }
        a.card-lift::after {
            right: auto;
            left: .75rem;
        }
</style>
