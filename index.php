<?php
// ─────────────────────────────────────────────
//  Mock Vehicle Dataset
// ─────────────────────────────────────────────
$vehicles = [
    // Toyota
    ['maker' => 'Toyota', 'model' => 'Corolla',   'year' => 2018, 'type' => 'Sedan',  'price' => '$15,200', 'mileage' => '42,000 km', 'color' => 'Pearl White'],
    ['maker' => 'Toyota', 'model' => 'Corolla',   'year' => 2021, 'type' => 'Sedan',  'price' => '$19,800', 'mileage' => '18,500 km', 'color' => 'Midnight Black'],
    ['maker' => 'Toyota', 'model' => 'Camry',     'year' => 2019, 'type' => 'Sedan',  'price' => '$18,500', 'mileage' => '35,000 km', 'color' => 'Silver Metallic'],
    ['maker' => 'Toyota', 'model' => 'Camry',     'year' => 2022, 'type' => 'Sedan',  'price' => '$24,000', 'mileage' => '9,200 km',  'color' => 'Burgundy Red'],
    ['maker' => 'Toyota', 'model' => 'RAV4',      'year' => 2020, 'type' => 'SUV',    'price' => '$27,500', 'mileage' => '28,000 km', 'color' => 'Glacier Blue'],
    ['maker' => 'Toyota', 'model' => 'RAV4',      'year' => 2023, 'type' => 'SUV',    'price' => '$33,000', 'mileage' => '5,100 km',  'color' => 'Magnetic Gray'],
    ['maker' => 'Toyota', 'model' => 'Prius',     'year' => 2021, 'type' => 'Hybrid', 'price' => '$26,400', 'mileage' => '22,000 km', 'color' => 'Hazel Brown'],
    ['maker' => 'Toyota', 'model' => 'Land Cruiser','year'=> 2020, 'type' => 'SUV',   'price' => '$68,000', 'mileage' => '31,000 km', 'color' => 'Sand Beige'],
    // Honda
    ['maker' => 'Honda',  'model' => 'Civic',     'year' => 2018, 'type' => 'Sedan',  'price' => '$13,900', 'mileage' => '55,000 km', 'color' => 'Rallye Red'],
    ['maker' => 'Honda',  'model' => 'Civic',     'year' => 2022, 'type' => 'Sedan',  'price' => '$21,500', 'mileage' => '12,000 km', 'color' => 'Sonic Gray'],
    ['maker' => 'Honda',  'model' => 'Accord',    'year' => 2019, 'type' => 'Sedan',  'price' => '$17,200', 'mileage' => '40,500 km', 'color' => 'Modern Steel'],
    ['maker' => 'Honda',  'model' => 'Accord',    'year' => 2021, 'type' => 'Sedan',  'price' => '$22,800', 'mileage' => '19,700 km', 'color' => 'Crystal Black'],
    ['maker' => 'Honda',  'model' => 'CR-V',      'year' => 2020, 'type' => 'SUV',    'price' => '$25,000', 'mileage' => '33,000 km', 'color' => 'Lunar Silver'],
    ['maker' => 'Honda',  'model' => 'CR-V',      'year' => 2023, 'type' => 'SUV',    'price' => '$31,500', 'mileage' => '7,400 km',  'color' => 'Radiant Red'],
    ['maker' => 'Honda',  'model' => 'Pilot',     'year' => 2021, 'type' => 'SUV',    'price' => '$38,000', 'mileage' => '24,000 km', 'color' => 'Obsidian Blue'],
    // Nissan
    ['maker' => 'Nissan', 'model' => 'Altima',    'year' => 2019, 'type' => 'Sedan',  'price' => '$14,700', 'mileage' => '48,000 km', 'color' => 'Gun Metallic'],
    ['maker' => 'Nissan', 'model' => 'Altima',    'year' => 2022, 'type' => 'Sedan',  'price' => '$20,300', 'mileage' => '15,600 km', 'color' => 'Scarlet Ember'],
    ['maker' => 'Nissan', 'model' => 'Sentra',    'year' => 2020, 'type' => 'Sedan',  'price' => '$13,100', 'mileage' => '37,000 km', 'color' => 'Storm Blue'],
    ['maker' => 'Nissan', 'model' => 'X-Trail',   'year' => 2021, 'type' => 'SUV',    'price' => '$29,000', 'mileage' => '21,000 km', 'color' => 'Pearl White'],
    ['maker' => 'Nissan', 'model' => 'X-Trail',   'year' => 2023, 'type' => 'SUV',    'price' => '$34,500', 'mileage' => '4,800 km',  'color' => 'Deep Blue'],
    ['maker' => 'Nissan', 'model' => 'GT-R',      'year' => 2020, 'type' => 'Sports', 'price' => '$115,000','mileage' => '8,200 km',  'color' => 'Bayside Blue'],
    // Mazda
    ['maker' => 'Mazda',  'model' => 'Mazda3',    'year' => 2020, 'type' => 'Sedan',  'price' => '$18,000', 'mileage' => '29,000 km', 'color' => 'Soul Red Crystal'],
    ['maker' => 'Mazda',  'model' => 'Mazda3',    'year' => 2023, 'type' => 'Sedan',  'price' => '$23,500', 'mileage' => '6,500 km',  'color' => 'Polymetal Gray'],
    ['maker' => 'Mazda',  'model' => 'CX-5',      'year' => 2021, 'type' => 'SUV',    'price' => '$28,800', 'mileage' => '19,000 km', 'color' => 'Machine Gray'],
    ['maker' => 'Mazda',  'model' => 'CX-5',      'year' => 2023, 'type' => 'SUV',    'price' => '$35,200', 'mileage' => '3,200 km',  'color' => 'Rhodium White'],
    ['maker' => 'Mazda',  'model' => 'MX-5',      'year' => 2022, 'type' => 'Sports', 'price' => '$32,000', 'mileage' => '11,000 km', 'color' => 'Racing Orange'],
    // Subaru
    ['maker' => 'Subaru', 'model' => 'Impreza',   'year' => 2019, 'type' => 'Sedan',  'price' => '$15,500', 'mileage' => '44,000 km', 'color' => 'Ice Silver'],
    ['maker' => 'Subaru', 'model' => 'Forester',  'year' => 2021, 'type' => 'SUV',    'price' => '$27,000', 'mileage' => '23,500 km', 'color' => 'Jasper Green'],
    ['maker' => 'Subaru', 'model' => 'Forester',  'year' => 2023, 'type' => 'SUV',    'price' => '$33,800', 'mileage' => '4,100 km',  'color' => 'Crystal Black'],
    ['maker' => 'Subaru', 'model' => 'Outback',   'year' => 2022, 'type' => 'SUV',    'price' => '$31,400', 'mileage' => '14,200 km', 'color' => 'Autumn Green'],
    ['maker' => 'Subaru', 'model' => 'WRX',       'year' => 2022, 'type' => 'Sports', 'price' => '$39,000', 'mileage' => '9,800 km',  'color' => 'WR Blue Pearl'],
];

// ─────────────────────────────────────────────
//  Build filter options from dataset
// ─────────────────────────────────────────────
$makers = array_unique(array_column($vehicles, 'maker'));
sort($makers);

$modelsByMaker = [];
foreach ($vehicles as $v) {
    $modelsByMaker[$v['maker']][] = $v['model'];
}
foreach ($modelsByMaker as $maker => &$models) {
    $models = array_values(array_unique($models));
    sort($models);
}
unset($models);

$years = array_unique(array_column($vehicles, 'year'));
sort($years);

// ─────────────────────────────────────────────
//  Filtering Logic
// ─────────────────────────────────────────────
$filtered   = [];
$hasSearch  = false;
$selMaker   = '';
$selModel   = '';
$selYear    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hasSearch = true;
    $selMaker  = trim($_POST['maker'] ?? '');
    $selModel  = trim($_POST['model'] ?? '');
    $selYear   = trim($_POST['year']  ?? '');

    foreach ($vehicles as $v) {
        if ($selMaker && $v['maker'] !== $selMaker) continue;
        if ($selModel && $v['model'] !== $selModel) continue;
        if ($selYear  && (string)$v['year'] !== $selYear) continue;
        $filtered[] = $v;
    }

    usort($filtered, fn($a, $b) => $b['year'] - $a['year']);
}

$resultCount = count($filtered);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nobuko Japan — Vehicle Search</title>
    <link rel="stylesheet" href="assets/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="logo">
            <span class="logo-mark">N</span>
            <span class="logo-text">Nobuko <em>Japan</em></span>
        </div>
        <nav class="header-nav">
            <span>Inventory</span>
            <span>About</span>
            <span>Contact</span>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <p class="hero-eyebrow">Premium Pre-Owned Vehicles</p>
        <h1 class="hero-title">Find Your<br><span>Perfect Drive</span></h1>
        <p class="hero-sub">Browse our curated selection of quality-inspected vehicles from Japan's finest makers.</p>
    </div>
</section>

<main class="main-wrap">
    <section class="filter-panel" id="search">
        <div class="filter-header">
            <h2 class="filter-title">Search Inventory</h2>
            <p class="filter-subtitle">Use the filters below to narrow your results</p>
        </div>

        <form method="POST" action="#search" id="filterForm" novalidate>
            <div class="filter-grid">
                <div class="filter-field">
                    <label for="maker">Make</label>
                    <div class="select-wrap">
                        <select name="maker" id="maker">
                            <option value="">All Makes</option>
                            <?php foreach ($makers as $m): ?>
                                <option value="<?= htmlspecialchars($m) ?>"
                                    <?= $selMaker === $m ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="select-arrow">↓</span>
                    </div>
                </div>

                <div class="filter-field">
                    <label for="model">Model</label>
                    <div class="select-wrap">
                        <select name="model" id="model">
                            <option value="">All Models</option>
                            <?php
                            if ($selMaker && isset($modelsByMaker[$selMaker])):
                                foreach ($modelsByMaker[$selMaker] as $mod):
                            ?>
                                <option value="<?= htmlspecialchars($mod) ?>"
                                    <?= $selModel === $mod ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($mod) ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                        <span class="select-arrow">↓</span>
                    </div>
                </div>

                <div class="filter-field">
                    <label for="year">Year</label>
                    <div class="select-wrap">
                        <select name="year" id="year">
                            <option value="">All Years</option>
                            <?php foreach (array_reverse($years) as $y): ?>
                                <option value="<?= $y ?>"
                                    <?= (string)$selYear === (string)$y ? 'selected' : '' ?>>
                                    <?= $y ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="select-arrow">↓</span>
                    </div>
                </div>

                <div class="filter-field filter-action">
                    <button type="submit" class="btn-search" id="searchBtn">
                        <span class="btn-text">Search Vehicles</span>
                        <span class="btn-icon">→</span>
                    </button>
                </div>
            </div>

            <?php if ($hasSearch): ?>
                <div class="active-filters">
                    <?php if ($selMaker): ?>
                        <span class="filter-tag">Make: <?= htmlspecialchars($selMaker) ?> <a href="?clear=1" class="tag-remove" title="Clear">×</a></span>
                    <?php endif; ?>
                    <?php if ($selModel): ?>
                        <span class="filter-tag">Model: <?= htmlspecialchars($selModel) ?></span>
                    <?php endif; ?>
                    <?php if ($selYear): ?>
                        <span class="filter-tag">Year: <?= htmlspecialchars($selYear) ?></span>
                    <?php endif; ?>
                    <a href="index.php" class="clear-all">Clear all filters</a>
                </div>
            <?php endif; ?>
        </form>
    </section>

    <section class="results-section">

        <?php if ($hasSearch): ?>
            <div class="results-header">
                <h3 class="results-count">
                    <?php if ($resultCount > 0): ?>
                        <span class="count-num"><?= $resultCount ?></span>
                        vehicle<?= $resultCount !== 1 ? 's' : '' ?> found
                    <?php else: ?>
                        No results
                    <?php endif; ?>
                </h3>
                <?php if ($resultCount > 0): ?>
                    <p class="results-hint">Sorted by newest year first</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($hasSearch && $resultCount === 0): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="40" cy="40" r="39" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/>
                        <path d="M20 50 Q30 32 40 36 Q50 40 60 30" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="40" cy="40" r="4" fill="currentColor" opacity="0.3"/>
                    </svg>
                </div>
                <h3 class="empty-title">No Vehicles Match Your Search</h3>
                <p class="empty-message">We couldn't find any vehicles matching your selected filters. Try broadening your search by removing one or more filters — our inventory updates regularly.</p>
                <a href="index.php" class="btn-reset">Browse All Vehicles</a>
            </div>

        <?php elseif ($hasSearch && $resultCount > 0): ?>
            <div class="vehicle-grid" id="vehicleGrid">
                <?php foreach ($filtered as $i => $v): ?>
                    <article class="vehicle-card" style="--delay: <?= $i * 60 ?>ms">
                        <div class="card-badge"><?= htmlspecialchars($v['type']) ?></div>
                        <div class="card-visual">
                            <div class="car-illustration">
                                <?php
                                    $typeIcon = match($v['type']) {
                                        'SUV'    => '🚙',
                                        'Sports' => '🏎️',
                                        'Hybrid' => '🔋',
                                        default  => '🚗',
                                    };
                                    echo $typeIcon;
                                ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card-maker"><?= htmlspecialchars($v['maker']) ?></div>
                            <h4 class="card-model"><?= htmlspecialchars($v['model']) ?></h4>
                            <div class="card-year"><?= $v['year'] ?></div>
                            <div class="card-meta">
                                <span class="meta-item">
                                    <span class="meta-label">Mileage</span>
                                    <span class="meta-val"><?= htmlspecialchars($v['mileage']) ?></span>
                                </span>
                                <span class="meta-item">
                                    <span class="meta-label">Color</span>
                                    <span class="meta-val"><?= htmlspecialchars($v['color']) ?></span>
                                </span>
                            </div>
                            <div class="card-footer">
                                <span class="card-price"><?= htmlspecialchars($v['price']) ?></span>
                                <button class="btn-details" onclick="showDetails(this)"
                                    data-maker="<?= htmlspecialchars($v['maker']) ?>"
                                    data-model="<?= htmlspecialchars($v['model']) ?>"
                                    data-year="<?= $v['year'] ?>"
                                    data-price="<?= htmlspecialchars($v['price']) ?>"
                                    data-mileage="<?= htmlspecialchars($v['mileage']) ?>"
                                    data-color="<?= htmlspecialchars($v['color']) ?>"
                                    data-type="<?= htmlspecialchars($v['type']) ?>">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="default-state">
                <div class="default-inner">
                    <p class="default-label">Ready to search</p>
                    <p class="default-msg">Select your filters above and click <strong>Search Vehicles</strong> to browse our inventory of <?= count($vehicles) ?> quality-checked vehicles.</p>
                </div>
            </div>
        <?php endif; ?>

    </section>
</main>

<div class="modal-overlay" id="detailModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-card">
        <button class="modal-close" id="modalClose" aria-label="Close">×</button>
        <div class="modal-header">
            <p class="modal-maker" id="modalMaker"></p>
            <h2 class="modal-title" id="modalTitle"></h2>
            <span class="modal-badge" id="modalType"></span>
        </div>
        <div class="modal-body">
            <div class="modal-stat"><span>Year</span><strong id="modalYear"></strong></div>
            <div class="modal-stat"><span>Mileage</span><strong id="modalMileage"></strong></div>
            <div class="modal-stat"><span>Color</span><strong id="modalColor"></strong></div>
            <div class="modal-stat modal-price-stat"><span>Price</span><strong id="modalPrice"></strong></div>
        </div>
        <button class="btn-enquire">Enquire About This Vehicle</button>
    </div>
</div>

<footer class="site-footer">
    <div class="footer-inner">
        <span class="footer-logo">Nobuko Japan</span>
        <span class="footer-copy">© <?= date('Y') ?> · All rights reserved</span>
    </div>
</footer>

<script>
    const modelsByMaker = <?= json_encode($modelsByMaker) ?>;
    const selectedModel = <?= json_encode($selModel) ?>;
</script>
<script src="assets/app.js"></script>
</body>
</html>
