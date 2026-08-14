<?php
/**
 * SHOEHUB PK - Size guide
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'       => 'Size Guide | ' . site_name(),
    'description' => 'Find your perfect shoe size with the ' . site_name() . ' size guide.',
    'canonical'   => url('size-guide.php'),
]);

$sizeTables = [
    'men' => [
        'title' => 'Men',
        'head'  => ['US', 'UK', 'EU', 'Foot Length (cm)', 'Foot Length (inches)'],
        'rows'  => [
            ['7', '6.5', '40', '25.0', '9.8'],
            ['7.5', '7', '40.5', '25.4', '10.0'],
            ['8', '7.5', '41', '25.8', '10.2'],
            ['8.5', '8', '42', '26.2', '10.3'],
            ['9', '8.5', '42.5', '26.7', '10.5'],
            ['9.5', '9', '43', '27.1', '10.7'],
            ['10', '9.5', '44', '27.5', '10.8'],
            ['10.5', '10', '44.5', '27.9', '11.0'],
            ['11', '10.5', '45', '28.3', '11.1'],
            ['12', '11.5', '46', '29.0', '11.4'],
        ],
    ],
    'women' => [
        'title' => 'Women',
        'head'  => ['US', 'UK', 'EU', 'Foot Length (cm)', 'Foot Length (inches)'],
        'rows'  => [
            ['5', '3', '35.5', '22.0', '8.7'],
            ['5.5', '3.5', '36', '22.4', '8.8'],
            ['6', '4', '36.5', '22.8', '9.0'],
            ['6.5', '4.5', '37', '23.2', '9.1'],
            ['7', '5', '37.5', '23.6', '9.3'],
            ['7.5', '5.5', '38', '24.0', '9.4'],
            ['8', '6', '38.5', '24.4', '9.6'],
            ['8.5', '6.5', '39', '24.8', '9.8'],
            ['9', '7', '39.5', '25.2', '9.9'],
            ['9.5', '7.5', '40', '25.6', '10.1'],
            ['10', '8', '41', '26.0', '10.2'],
        ],
    ],
    'kids' => [
        'title' => 'Kids',
        'head'  => ['US', 'UK', 'EU', 'Foot Length (cm)'],
        'rows'  => [
            ['1K', '0.5K', '16', '9.3'],
            ['2K', '1.5K', '17', '10.0'],
            ['3K', '2.5K', '18', '10.7'],
            ['4K', '3.5K', '19', '11.4'],
            ['5K', '4.5K', '20', '12.1'],
            ['6K', '5.5K', '21', '12.7'],
            ['7K', '6.5K', '22', '13.3'],
            ['8K', '7.5K', '23', '14.0'],
            ['9K', '8.5K', '24', '14.7'],
            ['10K', '9.5K', '25', '15.4'],
            ['11K', '10.5K', '26', '16.0'],
        ],
    ],
];

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:60px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">Perfect fit, every time</span>
            <h1>Size Guide</h1>
            <p>Find your size using the tables below. Measure your foot length and match it to the closest size.</p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="prose" style="max-width:760px">
            <h2>How to Measure</h2>
            <ol>
                <li>Place your foot on a piece of paper against a wall.</li>
                <li>Mark the longest point of your toe and the back of your heel.</li>
                <li>Measure the distance in centimetres - that is your foot length.</li>
                <li>Match it to the table below, and add about 1cm of breathing room.</li>
            </ol>
            <p><strong>Tip:</strong> measure your feet in the evening when they are slightly larger. If you are between sizes, choose the larger size - especially for closed shoes and boots.</p>
        </div>

        <div class="size-guide-tabs" id="sizeTabs" style="margin-top:36px">
            <?php foreach ($sizeTables as $key => $t): ?>
                <button type="button" class="sg-tab <?= $key === 'men' ? 'active' : '' ?>" data-sg="<?= $key ?>"><?= e($t['title']) ?></button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($sizeTables as $key => $t): ?>
            <div class="sg-panel <?= $key === 'men' ? '' : 'd-none' ?>" data-sg-panel="<?= $key ?>">
                <div class="sg-table-wrap">
                    <table class="sg-table">
                        <thead><tr><?php foreach ($t['head'] as $h): ?><th><?= e($h) ?></th><?php endforeach; ?></tr></thead>
                        <tbody>
                            <?php foreach ($t['rows'] as $row): ?>
                                <tr><?php foreach ($row as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="faq-list" style="margin-top:44px">
            <div class="faq-item open">
                <button type="button" class="faq-q">Still not sure about your size? <i class="fa-solid fa-chevron-down"></i></button>
                <div class="faq-a" style="max-height:200px"><div class="faq-a-inner">No problem. Order your usual size and if it does not fit, use our easy <a href="<?= url('returns.php') ?>">7-day exchange</a> and we will swap it for the right size.</div></div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>
