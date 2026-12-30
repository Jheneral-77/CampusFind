```php
<?php
$pageTitle = 'CampusFind | Lost it? Found it?';
require __DIR__ . '/../includes/header.php';
?>

<section class="home-hero">
    <div class="home-container hero-grid">
        <div class="hero-content">
            <span class="eyebrow">TAKORADI TECHNICAL UNIVERSITY · LOST & FOUND</span>

            <h1>
                Lost something?
                <span>Let's help you find it.</span>
            </h1>

            <p class="hero-description">
                CampusFind connects TTU students and staff with their
                missing belongings. Report lost items, discover found
                belongings and reconnect with what matters.
            </p>

            <div class="hero-actions">
                <a href="/search/" class="home-btn primary-btn">
                    Browse Items
                </a>

                <a href="/auth/register.php" class="home-btn secondary-btn">
                    Create Account
                </a>
            </div>

            <div class="hero-note">
                <span>✓</span> Designed for the TTU community
            </div>
        </div>

        <div class="hero-visual">
            <div class="visual-circle"></div>

            <div class="item-card">
                <div class="item-icon">🎒</div>
                <h3>Missing belongings?</h3>
                <p>Someone may have found what you're looking for.</p>

                <div class="item-status">
                    <span class="status-dot"></span>
                    Reconnect with your items
                </div>
            </div>

            <div class="floating-tag tag-top">📍 Campus locations</div>
            <div class="floating-tag tag-bottom">🤝 Safe item recovery</div>
        </div>
    </div>
</section>

<section class="home-search">
    <div class="home-container">
        <div class="search-heading">
            <span class="eyebrow">START YOUR SEARCH</span>
            <h2>Find what you're looking for</h2>
            <p>Search reported items from across the campus.</p>
        </div>

        <form action="/search/" method="GET" class="search-form">
            <div class="search-field">
                <label for="keyword">Item name</label>
                <input
                    type="search"
                    id="keyword"
                    name="q"
                    placeholder="e.g. Calculator, wallet, phone"
                >
            </div>

            <div class="search-field">
                <label for="item_type">Item type</label>
                <select id="item_type" name="type">
                    <option value="">All items</option>
                    <option value="lost">Lost items</option>
                    <option value="found">Found items</option>
                </select>
            </div>

            <button type="submit" class="home-btn primary-btn search-btn">
                Search Items
            </button>
        </form>
    </div>
</section>

<section class="home-categories">
    <div class="home-container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">EXPLORE CAMPUSFIND</span>
                <h2>What brings you here?</h2>
            </div>
            <a href="/search/">View all items →</a>
        </div>

        <div class="category-grid">
            <article class="category-card lost-card">
                <div class="category-icon">🔍</div>
                <span class="category-label">LOST SOMETHING?</span>
                <h3>Find your missing item</h3>
                <p>
                    Search items reported missing and check whether
                    someone has found your belongings.
                </p>
                <a href="/search/?type=lost">Browse lost items →</a>
            </article>

            <article class="category-card found-card">
                <div class="category-icon">🎁</div>
                <span class="category-label">FOUND SOMETHING?</span>
                <h3>Help someone reconnect</h3>
                <p>
                    Found an item on campus? Report it so its rightful
                    owner has a chance to recover it.
                </p>
                <a href="/search/?type=found">Browse found items →</a>
            </article>
        </div>
    </div>
</section>

<section class="how-it-works">
    <div class="home-container">
        <div class="section-heading centered-heading">
            <div>
                <span class="eyebrow">SIMPLE & CONVENIENT</span>
                <h2>How CampusFind works</h2>
                <p>Four simple steps to reconnect people with their belongings.</p>
            </div>
        </div>

        <div class="steps-grid">
            <article class="step-card">
                <span class="step-number">01</span>
                <div class="step-icon">📝</div>
                <h3>Report</h3>
                <p>Sign in and submit details of a lost or found item.</p>
            </article>

            <article class="step-card">
                <span class="step-number">02</span>
                <div class="step-icon">🔎</div>
                <h3>Search</h3>
                <p>Explore listings using item names, categories and locations.</p>
            </article>

            <article class="step-card">
                <span class="step-number">03</span>
                <div class="step-icon">🛡️</div>
                <h3>Claim</h3>
                <p>Privately provide details to establish ownership.</p>
            </article>

            <article class="step-card">
                <span class="step-number">04</span>
                <div class="step-icon">🤝</div>
                <h3>Return</h3>
                <p>Complete the handover and reconnect with your belongings.</p>
            </article>
        </div>
    </div>
</section>

<section class="home-cta">
    <div class="home-container cta-content">
        <div>
            <span class="eyebrow">JOIN THE TTU COMMUNITY</span>
            <h2>Let's reconnect people with what matters.</h2>
            <p>Become part of a campus community that looks out for one another.</p>
        </div>

        <a href="/auth/register.php" class="home-btn light-btn">
            Get Started →
        </a>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
```