<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pageTitle = 'Katsina Tourism - Discover the Ancient City of Nigeria';
include 'includes/header.php';

$pdo = getDB();
$featured_attractions = $pdo->query("SELECT * FROM attractions WHERE featured=1 AND status='active' LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
$featured_packages = $pdo->query("SELECT * FROM tour_packages WHERE featured=1 AND status='active' LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
$hotels = $pdo->query("SELECT * FROM hotels WHERE status='active' LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
$stats = [
    'attractions' => $pdo->query("SELECT COUNT(*) FROM attractions")->fetchColumn(),
    'hotels' => $pdo->query("SELECT COUNT(*) FROM hotels")->fetchColumn(),
    'packages' => $pdo->query("SELECT COUNT(*) FROM tour_packages")->fetchColumn(),
    'bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn() + 1247,
];

$categories = ['Historical', 'Cultural', 'Nature', 'Adventure'];
$icons = ['🏛️', '🎭', '🌿', '⛰️'];
?>

<style>
/* HERO */
.hero {
    min-height: 92vh;
    background: linear-gradient(135deg, #3D0808 0%, var(--primary) 40%, #8B4A1A 80%, #5C3010 100%);
    display: flex;
    align-items: center;
    padding: 80px 5%;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23C9A84C' fill-opacity='0.06'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.hero-content {
    max-width: 700px;
    position: relative;
    z-index: 2;
    animation: fadeInLeft 0.8s ease;
}

@keyframes fadeInLeft {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}

.hero-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(201,168,76,0.2);
    border: 1px solid rgba(201,168,76,0.4);
    color: var(--gold-light);
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 24px;
}

.hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.2rem, 5vw, 3.8rem);
    font-weight: 900;
    color: white;
    line-height: 1.15;
    margin-bottom: 22px;
}

.hero h1 span { color: var(--gold-light); }

.hero p {
    color: rgba(255,255,255,0.85);
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 36px;
    max-width: 560px;
}

.hero-btns { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 48px; }

.hero-ornament {
    position: absolute;
    right: 5%;
    top: 50%;
    transform: translateY(-50%);
    width: min(420px, 40vw);
    text-align: center;
    animation: fadeInRight 0.8s 0.3s both;
}

@keyframes fadeInRight {
    from { opacity: 0; transform: translateX(30px) translateY(-50%); }
    to { opacity: 1; transform: translateX(0) translateY(-50%); }
}

.hero-ornament .minaret-art {
    font-size: clamp(8rem, 18vw, 14rem);
    line-height: 1;
    display: block;
    filter: drop-shadow(0 20px 40px rgba(0,0,0,0.4));
}

/* SEARCH BAR */
.search-section {
    background: white;
    padding: 30px 5%;
    box-shadow: 0 4px 30px rgba(0,0,0,0.08);
    position: relative;
    z-index: 10;
}

.search-bar {
    display: flex;
    gap: 12px;
    max-width: 900px;
    margin: 0 auto;
    background: var(--cream);
    border: 2px solid var(--sand);
    border-radius: 50px;
    padding: 6px 8px 6px 24px;
    align-items: center;
}

.search-bar input {
    flex: 1;
    border: none;
    background: transparent;
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    color: var(--text);
    outline: none;
}

.search-bar select {
    border: none;
    background: transparent;
    font-family: 'Outfit', sans-serif;
    color: var(--text-light);
    font-size: 0.9rem;
    cursor: pointer;
    outline: none;
    padding: 0 10px;
    border-left: 1px solid var(--sand);
}

/* STATS */
.stats-section {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    padding: 50px 5%;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    text-align: center;
}

.stat-item { color: white; }
.stat-number {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--gold-light);
    display: block;
}
.stat-label { font-size: 0.9rem; opacity: 0.85; margin-top: 4px; }

/* CATEGORY CARDS */
.cat-card {
    background: white;
    border-radius: 16px;
    padding: 32px 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    border: 2px solid transparent;
    box-shadow: var(--shadow);
}
.cat-card:hover { border-color: var(--gold); transform: translateY(-5px); }
.cat-icon { font-size: 3rem; margin-bottom: 14px; display: block; }
.cat-name { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.1rem; margin-bottom: 6px; }
.cat-count { color: var(--text-light); font-size: 0.88rem; }

/* ATTRACTION CARDS */
.attr-card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.3s;
}
.attr-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }

.attr-img {
    height: 210px;
    background: linear-gradient(135deg, var(--sand) 0%, var(--gold) 50%, var(--primary) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 5rem;
    position: relative;
}

.attr-fee {
    position: absolute;
    top: 14px;
    right: 14px;
    background: var(--primary);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.attr-body { padding: 20px; }
.attr-meta { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }

/* PACKAGE CARDS */
.pkg-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
}
.pkg-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
.pkg-img { height: 230px; background: linear-gradient(135deg, var(--primary) 0%, var(--gold) 100%); display: flex; align-items: center; justify-content: center; font-size: 5rem; }
.pkg-body { padding: 24px; flex: 1; display: flex; flex-direction: column; }
.pkg-price { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--primary); font-weight: 700; }
.pkg-price span { font-family: 'Outfit', sans-serif; font-size: 0.85rem; color: var(--text-light); font-weight: 400; }

/* TESTIMONIAL */
.testimonial {
    background: white;
    border-radius: 16px;
    padding: 28px;
    box-shadow: var(--shadow);
    position: relative;
}
.testimonial::before {
    content: '"';
    font-family: 'Playfair Display', serif;
    font-size: 5rem;
    color: var(--sand);
    position: absolute;
    top: -10px;
    left: 20px;
    line-height: 1;
}
.testimonial-text { font-style: italic; margin-bottom: 16px; margin-top: 30px; color: var(--text-light); }
.testimonial-author { display: flex; align-items: center; gap: 12px; }
.author-avatar { width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--gold)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; }

@media (max-width: 768px) {
    .stats-section { grid-template-columns: repeat(2, 1fr); }
    .hero-ornament { display: none; }
}
</style>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-label">
            <span>🌍</span> Welcome to Katsina State
        </div>
        <h1>Explore the <span>Ancient City</span> of Northern Nigeria</h1>
        <p>From the majestic Gobarau Minaret to the historic Emirate Palace — Katsina awaits with centuries of culture, history, and natural wonder.</p>
        <div class="hero-btns">
            <a href="attractions.php" class="btn btn-gold"><i class="fas fa-compass"></i> Explore Attractions</a>
            <a href="packages.php" class="btn btn-outline" style="color:white;border-color:rgba(255,255,255,0.5)"><i class="fas fa-route"></i> View Tour Packages</a>
        </div>
        <div style="display:flex;gap:32px;flex-wrap:wrap;">
            <div style="color:rgba(255,255,255,0.7);font-size:0.88rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-shield-alt" style="color:var(--gold-light)"></i> Safe & Guided Tours
            </div>
            <div style="color:rgba(255,255,255,0.7);font-size:0.88rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-headset" style="color:var(--gold-light)"></i> 24/7 Support
            </div>
            <div style="color:rgba(255,255,255,0.7);font-size:0.88rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-star" style="color:var(--gold-light)"></i> Top-Rated Experiences
            </div>
        </div>
    </div>
    <div class="hero-ornament">
        <span class="minaret-art">🕌</span>
        <p style="color:rgba(255,255,255,0.6);font-size:0.85rem;margin-top:12px;letter-spacing:2px;text-transform:uppercase;">Gobarau Minaret</p>
    </div>
</section>

<!-- SEARCH -->
<div class="search-section">
    <form action="attractions.php" method="GET">
        <div class="search-bar">
            <i class="fas fa-search" style="color:var(--primary)"></i>
            <input type="text" name="search" placeholder="Search attractions, hotels, tour packages...">
            <select name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat ?>"><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary" style="border-radius:30px;padding:11px 28px;">Search</button>
        </div>
    </form>
</div>

<!-- STATS -->
<div class="stats-section">
    <div class="stat-item">
        <span class="stat-number"><?= $stats['attractions'] ?>+</span>
        <div class="stat-label">Tourist Attractions</div>
    </div>
    <div class="stat-item">
        <span class="stat-number"><?= $stats['hotels'] ?>+</span>
        <div class="stat-label">Hotels & Lodges</div>
    </div>
    <div class="stat-item">
        <span class="stat-number"><?= $stats['packages'] ?>+</span>
        <div class="stat-label">Tour Packages</div>
    </div>
    <div class="stat-item">
        <span class="stat-number"><?= number_format($stats['bookings']) ?>+</span>
        <div class="stat-label">Happy Tourists</div>
    </div>
</div>

<!-- CATEGORIES -->
<section class="section section-alt">
    <div class="section-header">
        <span class="section-label">Explore by Category</span>
        <h2 class="section-title">What Are You Looking For?</h2>
        <p class="section-subtitle">Katsina offers diverse tourism experiences from ancient history to breathtaking nature</p>
    </div>
    <div class="grid-4">
        <?php foreach ($categories as $i => $cat): ?>
        <a href="attractions.php?category=<?= $cat ?>" style="text-decoration:none;">
            <div class="cat-card">
                <span class="cat-icon"><?= $icons[$i] ?></span>
                <div class="cat-name"><?= $cat ?></div>
                <div class="cat-count">
                    <?php
                    $c = $pdo->prepare("SELECT COUNT(*) FROM attractions WHERE category=?");
                    $c->execute([$cat]);
                    echo $c->fetchColumn() . ' Sites';
                    ?>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- FEATURED ATTRACTIONS -->
<section class="section">
    <div class="section-header">
        <span class="section-label">Must-Visit Destinations</span>
        <h2 class="section-title">Featured Attractions</h2>
        <p class="section-subtitle">Discover Katsina's most iconic and historically significant landmarks</p>
    </div>
    <div class="grid-4">
        <?php
        $emojis = ['🕌', '🏰', '🌿', '🦁', '🏛️', '⛰️', '🌳', '💧'];
        foreach ($featured_attractions as $i => $attr): ?>
        <div class="attr-card">
            <div class="attr-img">
                <?= $emojis[$i % count($emojis)] ?>
                <div class="attr-fee"><?= formatCurrency($attr['entry_fee']) ?></div>
            </div>
            <div class="attr-body">
                <div class="attr-meta">
                    <span class="badge badge-primary"><?= $attr['category'] ?></span>
                    <span class="rating-stars" style="font-size:0.9rem;"><?= getStarRating($attr['rating']) ?></span>
                </div>
                <div class="card-title"><?= htmlspecialchars($attr['name']) ?></div>
                <p class="card-text"><?= mb_substr($attr['description'], 0, 90) ?>...</p>
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:14px;color:var(--text-light);font-size:0.85rem;">
                    <i class="fas fa-map-marker-alt" style="color:var(--primary)"></i>
                    <?= htmlspecialchars($attr['location']) ?>
                </div>
                <div style="display:flex;gap:8px;">
                    <a href="attraction-detail.php?id=<?= $attr['id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">Learn More</a>
                    <a href="book.php?type=attraction&id=<?= $attr['id'] ?>" class="btn btn-primary btn-sm">Book</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
        <a href="attractions.php" class="btn btn-primary"><i class="fas fa-th"></i> View All Attractions</a>
    </div>
</section>

<!-- TOUR PACKAGES -->
<section class="section section-alt">
    <div class="section-header">
        <span class="section-label">Curated Experiences</span>
        <h2 class="section-title">Featured Tour Packages</h2>
        <p class="section-subtitle">All-inclusive packages designed for unforgettable Katsina experiences</p>
    </div>
    <div class="grid-3">
        <?php
        $pkgEmojis = ['🗺️', '🌄', '🎭'];
        foreach ($featured_packages as $i => $pkg): ?>
        <div class="pkg-card">
            <div class="pkg-img"><?= $pkgEmojis[$i % 3] ?></div>
            <div class="pkg-body">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
                    <span class="badge badge-gold"><?= htmlspecialchars($pkg['duration']) ?></span>
                    <div class="pkg-price"><?= formatCurrency($pkg['price']) ?><span>/person</span></div>
                </div>
                <div class="card-title" style="font-size:1.2rem;"><?= htmlspecialchars($pkg['title']) ?></div>
                <p class="card-text"><?= mb_substr($pkg['description'], 0, 100) ?>...</p>
                <div style="margin-bottom:16px;">
                    <?php foreach (array_slice(explode('|', $pkg['inclusions']), 0, 3) as $inc): ?>
                    <div style="display:flex;align-items:center;gap:7px;font-size:0.85rem;margin-bottom:5px;color:var(--text-light);">
                        <i class="fas fa-check-circle" style="color:green"></i><?= htmlspecialchars($inc) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div style="display:flex;gap:8px;margin-top:auto;">
                    <a href="package-detail.php?id=<?= $pkg['id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">Details</a>
                    <a href="book.php?type=package&id=<?= $pkg['id'] ?>" class="btn btn-primary btn-sm">Book Now</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
        <a href="packages.php" class="btn btn-primary"><i class="fas fa-route"></i> All Tour Packages</a>
    </div>
</section>

<!-- HOTELS PREVIEW -->
<section class="section">
    <div class="section-header">
        <span class="section-label">Comfortable Stays</span>
        <h2 class="section-title">Featured Accommodations</h2>
        <p class="section-subtitle">From luxury hotels to cozy lodges, find your perfect Katsina home</p>
    </div>
    <div class="grid-3">
        <?php
        $hotelEmojis = ['🏨', '🏩', '🏡'];
        foreach ($hotels as $i => $hotel): ?>
        <div class="card">
            <div class="card-img" style="background:linear-gradient(135deg, <?= ['#8B1A1A','#1A3A5C','#1A5C2E'][$i % 3] ?>, var(--gold));font-size:4rem;">
                <?= $hotelEmojis[$i % 3] ?>
            </div>
            <div class="card-body">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <span class="badge badge-gold"><?= $hotel['star_rating'] ?> ★ Hotel</span>
                    <span style="color:var(--primary);font-weight:700;"><?= formatCurrency($hotel['price_per_night']) ?><small style="color:var(--text-light);font-weight:400;">/night</small></span>
                </div>
                <div class="card-title"><?= htmlspecialchars($hotel['name']) ?></div>
                <p style="color:var(--text-light);font-size:0.88rem;margin-bottom:10px;">
                    <i class="fas fa-map-marker-alt" style="color:var(--primary)"></i> <?= htmlspecialchars($hotel['location']) ?>
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px;">
                    <?php foreach (array_slice(explode('|', $hotel['amenities']), 0, 4) as $am): ?>
                    <span style="background:var(--cream);padding:3px 10px;border-radius:12px;font-size:0.78rem;color:var(--text-light);"><?= htmlspecialchars($am) ?></span>
                    <?php endforeach; ?>
                </div>
                <a href="book.php?type=hotel&id=<?= $hotel['id'] ?>" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">Book This Hotel</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
        <a href="hotels.php" class="btn btn-outline"><i class="fas fa-hotel"></i> View All Hotels</a>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="section section-alt">
    <div class="section-header">
        <span class="section-label">Visitor Stories</span>
        <h2 class="section-title">What Tourists Say</h2>
    </div>
    <div class="grid-3">
        <?php
        $testimonials = [
            ['The Gobarau Minaret was breathtaking! A must-visit for anyone interested in West African history and Islamic architecture. Our guide was incredibly knowledgeable.', 'Ibrahim Suleiman', 'Lagos, Nigeria', '5'],
            ['The Katsina Heritage Trail package was perfectly organized. Hotel was comfortable, food was amazing, and we visited all major sites in 3 days!', 'Dr. Fatima Hassan', 'Abuja, Nigeria', '5'],
            ['Daura Ancient City Walls exceeded my expectations. The history is remarkable and the locals are extremely welcoming. Will definitely return!', 'James O. Thompson', 'London, UK', '5'],
        ];
        foreach ($testimonials as $t): ?>
        <div class="testimonial">
            <p class="testimonial-text"><?= $t[0] ?></p>
            <div class="testimonial-author">
                <div class="author-avatar"><?= strtoupper($t[1][0]) ?></div>
                <div>
                    <div style="font-weight:600;font-size:0.95rem;"><?= $t[1] ?></div>
                    <div style="font-size:0.82rem;color:var(--text-light);"><?= $t[2] ?></div>
                    <div style="color:var(--gold)"><?= str_repeat('★', $t[3]) ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA SECTION -->
<section style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); padding: 80px 5%; text-align: center;">
    <span style="font-size:0.8rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--gold-light);display:block;margin-bottom:14px;">START YOUR JOURNEY</span>
    <h2 style="font-family:'Playfair Display',serif;font-size:2.4rem;color:white;margin-bottom:16px;">Ready to Explore Katsina?</h2>
    <p style="color:rgba(255,255,255,0.8);font-size:1.05rem;margin-bottom:36px;max-width:550px;margin-left:auto;margin-right:auto;">Book your tour today and experience the magic of one of Nigeria's most historically rich states</p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="book.php" class="btn btn-gold"><i class="fas fa-calendar-check"></i> Book Your Tour Now</a>
        <a href="contact.php" class="btn btn-outline" style="color:white;border-color:rgba(255,255,255,0.5)"><i class="fas fa-phone"></i> Talk to an Expert</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
