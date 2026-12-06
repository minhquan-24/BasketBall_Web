<?php
// Fallback curated products if database query is empty
$default_featured_items = [
    [
        'id' => 1,
        'name' => 'Nike LeBron 20 "Time Machine"',
        'category_name' => 'Basketball Shoe',
        'price' => 4850000,
        'image_url' => 'images/lebron20-1.png',
        'badge' => 'BEST SELLER',
    ],
    [
        'id' => 3,
        'name' => 'Under Armour Curry Flow 10',
        'category_name' => 'Basketball Shoe',
        'price' => 3950000,
        'image_url' => 'images/curry10.jpg',
        'badge' => 'HOT DROP',
    ],
    [
        'id' => 2,
        'name' => 'Jordan Zion 1 "Z-3D"',
        'category_name' => 'Basketball Shoe',
        'price' => 3290000,
        'image_url' => 'images/zion1.webp',
        'badge' => 'GIẢM 15%',
    ],
    [
        'id' => 6,
        'name' => 'Nike Kyrie Flytrap 5',
        'category_name' => 'Basketball Shoe',
        'price' => 2190000,
        'image_url' => 'images/kyrieflytrap5.jpg',
        'badge' => 'SPEED GRIP',
    ]
];

$display_products = (!empty($featured_products) && is_array($featured_products))
    ? $featured_products
    : $default_featured_items;
?>

<!-- HERO SECTION -->
<section class="mb-4 position-relative rounded-4 overflow-hidden shadow" style="min-height: 390px; background: url('https://images.unsplash.com/photo-1519861531473-9200262188bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(95deg, rgba(11,15,25,0.92) 0%, rgba(11,15,25,0.72) 55%, rgba(11,15,25,0.35) 100%);"></div>
    <div class="position-relative z-1 p-4 p-lg-5 d-flex flex-column justify-content-center h-100 text-white" style="min-height: 390px;">
        <span class="badge bg-danger mb-3 align-self-start py-2 px-3 rounded-pill hero-anim">
            <i class="bi bi-fire me-1"></i> BỘ SƯU TẬP MỚI 2026
        </span>
        <h1 class="display-3 font-display mb-2 hero-anim" style="letter-spacing: 2px;">LÀM CHỦ SÂN ĐẤU — BỨT PHÁ GIỚI HẠN</h1>
        <p class="lead mb-4 text-white-50 hero-anim" style="max-width: 640px;">
            Giày bóng rổ chính hãng Nike, Jordan, Curry, Adidas cùng bóng thi đấu chuẩn NBA/FIBA và phụ kiện chuyên nghiệp.
        </p>
        <div class="d-flex flex-wrap gap-3 hero-anim">
            <a href="index.php?controller=products&action=index" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill text-dark">
                Mua Ngay <i class="bi bi-arrow-right ms-1"></i>
            </a>
            <a href="#best-sellers" class="btn btn-outline-light btn-lg fw-bold px-4 rounded-pill">
                Sản phẩm Hot
            </a>
        </div>
    </div>
</section>

<!-- NBA GAMEDAY TRACKER (LIVE SCOREBOARD) -->
<section class="nba-tracker-section mb-5" aria-label="NBA Today Tracker">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-3">
            <span class="nba-live-pill"><span class="nba-live-dot"></span> NBA TODAY</span>
            <h2 class="h4 font-display mb-0 text-white" style="letter-spacing: 1.2px;">LỊCH &amp; TỶ SỐ NBA HÔM NAY</h2>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span id="nba-tracker-status" class="small text-white-50">Đang đồng bộ dữ liệu ESPN...</span>
            <button type="button" id="nba-refresh-btn" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                <i class="bi bi-arrow-clockwise"></i> Làm mới
            </button>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3" id="nba-games-grid">
        <!-- Populated dynamically via ESPN NBA API with smart fallback -->
    </div>
</section>

<!-- FEATURED CATEGORIES (MOTION.DEV GALLERY) -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <span class="text-danger fw-bold small text-uppercase">Pro Gear Categories</span>
            <h2 class="font-display display-6 mb-0">Danh Mục Nổi Bật</h2>
        </div>
        <a href="index.php?controller=products&action=index" class="text-danger fw-bold text-decoration-none">
            Xem tất cả <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-4 g-3 motion-gallery-grid">
        <div class="col motion-gallery-item">
            <a href="index.php?controller=products&action=index&category_id=1" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 product-pro-card">
                    <div class="product-img-box" style="height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 12px;">
                        <img src="images/lebron20-1.png" alt="Giày bóng rổ" style="max-height: 176px; max-width: 100%; width: auto; height: auto; object-fit: contain;" onerror="this.src='https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=500&q=60'">
                    </div>
                    <div class="card-body text-center bg-dark text-white py-3">
                        <h5 class="card-title fw-bold mb-0">Giày Bóng Rổ</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col motion-gallery-item">
            <a href="index.php?controller=products&action=index&category_id=2" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 product-pro-card">
                    <div class="product-img-box" style="height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 12px;">
                        <img src="images/wilson.png" alt="Bóng thi đấu" style="max-height: 176px; max-width: 100%; width: auto; height: auto; object-fit: contain;" onerror="this.src='https://images.unsplash.com/photo-1515523110800-9415d13b84a8?auto=format&fit=crop&w=500&q=60'">
                    </div>
                    <div class="card-body text-center bg-dark text-white py-3">
                        <h5 class="card-title fw-bold mb-0">Bóng Thi Đấu</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col motion-gallery-item">
            <a href="index.php?controller=products&action=index&category_id=3" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 product-pro-card">
                    <div class="product-img-box" style="height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 12px;">
                        <img src="images/lakerjersey.jpg" alt="Jersey NBA" style="max-height: 176px; max-width: 100%; width: auto; height: auto; object-fit: contain;" onerror="this.src='images/celtic.jpg'">
                    </div>
                    <div class="card-body text-center bg-dark text-white py-3">
                        <h5 class="card-title fw-bold mb-0">Áo Đấu Jersey</h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col motion-gallery-item">
            <a href="index.php?controller=products&action=index&category_id=4" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 product-pro-card">
                    <div class="product-img-box" style="height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 12px;">
                        <img src="images/elite1.jpg" alt="Phụ kiện" style="max-height: 176px; max-width: 100%; width: auto; height: auto; object-fit: contain;" onerror="this.src='images/elite4.png'">
                    </div>
                    <div class="card-body text-center bg-dark text-white py-3">
                        <h5 class="card-title fw-bold mb-0">Túi &amp; Phụ Kiện</h5>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- BEST SELLERS (MOTION.DEV STAGGER GALLERY) -->
<section id="best-sellers" class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <span class="text-danger fw-bold small text-uppercase">Trending Now</span>
            <h2 class="font-display display-6 mb-0">Sản Phẩm Bán Chạy</h2>
        </div>
        <a href="index.php?controller=products&action=index" class="btn btn-outline-dark rounded-pill btn-sm px-3 fw-bold">
            Xem tất cả <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 motion-gallery-grid">
        <?php foreach ($display_products as $prod):
            $prod_id = $prod['id'] ?? 1;
            $prod_name = $prod['name'] ?? 'Giày bóng rổ';
            $prod_price = is_numeric($prod['price']) ? (float)$prod['price'] : 2500000;
            $formatted_price = ($prod_price < 1000)
                ? number_format($prod_price * 25400, 0, ',', '.') . ' đ'
                : number_format($prod_price, 0, ',', '.') . ' đ';
            $prod_img = !empty($prod['image_url']) ? $prod['image_url'] : 'images/lebron20-1.png';
            $prod_cat = $prod['category_name'] ?? 'Bóng Rổ';
            $prod_badge = $prod['badge'] ?? 'HOT';
        ?>
            <div class="col motion-gallery-item">
                <div class="card h-100 product-pro-card position-relative">
                    <?php if($prod_badge): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-3 z-1 rounded-pill px-2 py-1"><?php echo htmlspecialchars($prod_badge); ?></span>
                    <?php endif; ?>

                    <a href="index.php?controller=products&action=show&id=<?php echo $prod_id; ?>" class="product-img-box text-decoration-none" style="height: 210px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 12px;">
                        <img src="<?php echo htmlspecialchars($prod_img); ?>" alt="<?php echo htmlspecialchars($prod_name); ?>" style="max-height: 186px; max-width: 100%; width: auto; height: auto; object-fit: contain;" onerror="this.src='images/wilson.png'">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <span class="text-muted small fw-semibold mb-1"><?php echo htmlspecialchars($prod_cat); ?></span>
                        <h6 class="card-title fw-bold mb-2">
                            <a href="index.php?controller=products&action=show&id=<?php echo $prod_id; ?>" class="text-dark text-decoration-none">
                                <?php echo htmlspecialchars($prod_name); ?>
                            </a>
                        </h6>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="fw-bold text-danger fs-5"><?php echo $formatted_price; ?></span>
                            <a href="index.php?controller=products&action=show&id=<?php echo $prod_id; ?>" class="btn btn-sm btn-dark rounded-pill px-3">Chi tiết</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- COURT PERKS -->
<section class="mb-4 bg-white border py-4 rounded-4 shadow-sm">
    <div class="px-3">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <i class="bi bi-truck fs-2 text-danger mb-2 d-block"></i>
                <h6 class="fw-bold mb-1">Giao Hỏa Tốc 2H</h6>
                <p class="text-muted small mb-0">Nhận hàng siêu nhanh nội thành</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-arrow-repeat fs-2 text-danger mb-2 d-block"></i>
                <h6 class="fw-bold mb-1">Đổi Size 7 Ngày</h6>
                <p class="text-muted small mb-0">Hỗ trợ đổi size miễn phí</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-shield-check fs-2 text-danger mb-2 d-block"></i>
                <h6 class="fw-bold mb-1">100% Chính Hãng</h6>
                <p class="text-muted small mb-0">Đền bù gấp đôi nếu phát hiện Fake</p>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-headset fs-2 text-danger mb-2 d-block"></i>
                <h6 class="fw-bold mb-1">Tư Vấn 24/7</h6>
                <p class="text-muted small mb-0">Hỗ trợ chọn giày theo vị trí chơi</p>
            </div>
        </div>
    </div>
</section>

<!-- MOTION.DEV GALLERY ANIMATIONS & NBA LIVE SCOREBOARD SCRIPT -->
<script type="module">
    import { animate, inView, stagger } from "https://cdn.jsdelivr.net/npm/motion@11/+esm";

    // Hero entrance motion
    animate(
        ".hero-anim",
        { opacity: [0, 1], y: [24, 0] },
        { duration: 0.6, delay: stagger(0.1), easing: [0.22, 1, 0.36, 1] }
    );

    // Scroll-triggered stagger gallery animation for Categories & Best Sellers
    document.querySelectorAll(".motion-gallery-grid").forEach((grid) => {
        const items = grid.querySelectorAll(".motion-gallery-item");
        items.forEach((el) => { el.style.opacity = "0"; });
        inView(grid, () => {
            animate(
                items,
                { opacity: [0, 1], y: [28, 0], scale: [0.96, 1] },
                { duration: 0.5, delay: stagger(0.08), easing: [0.22, 1, 0.36, 1] }
            );
        }, { amount: 0.15 });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const grid = document.getElementById('nba-games-grid');
    const statusEl = document.getElementById('nba-tracker-status');
    const refreshBtn = document.getElementById('nba-refresh-btn');

    const fallbackGames = [
        {
            status: 'FINAL', isLive: false,
            away: { abbr: 'LAL', score: '118', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/lal.png' },
            home: { abbr: 'GSW', score: '114', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/gs.png' },
            note: 'LeBron 31 PTS • Curry 29 PTS'
        },
        {
            status: 'LIVE • Q3 04:12', isLive: true,
            away: { abbr: 'BOS', score: '86', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/bos.png' },
            home: { abbr: 'DEN', score: '84', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/den.png' },
            note: 'Tatum vs Jokic'
        },
        {
            status: 'HÔM NAY • 08:30', isLive: false,
            away: { abbr: 'MIL', score: '-', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/mil.png' },
            home: { abbr: 'MIA', score: '-', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/mia.png' },
            note: 'Eastern Conference'
        },
        {
            status: 'HÔM NAY • 09:00', isLive: false,
            away: { abbr: 'OKC', score: '-', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/okc.png' },
            home: { abbr: 'DAL', score: '-', logo: 'https://a.espncdn.com/i/teamlogos/nba/500/dal.png' },
            note: 'Western Conference'
        }
    ];

    function renderGames(games, sourceNote) {
        statusEl.textContent = sourceNote;
        grid.innerHTML = games.map(g => `
            <div class="col">
                <div class="nba-game-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge ${g.isLive ? 'bg-danger' : 'bg-secondary bg-opacity-50'} rounded-pill" style="font-size:0.7rem;">
                            ${g.status}
                        </span>
                        <span class="text-white-50" style="font-size:0.72rem;">${g.note || 'NBA'}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <img src="${g.away.logo}" alt="${g.away.abbr}" class="nba-team-logo" style="width:32px;height:32px;object-fit:contain;flex-shrink:0;">
                            <span class="fw-bold">${g.away.abbr}</span>
                        </div>
                        <span class="fs-5 fw-bold ${g.isLive ? 'text-warning' : ''}">${g.away.score}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="${g.home.logo}" alt="${g.home.abbr}" class="nba-team-logo" style="width:32px;height:32px;object-fit:contain;flex-shrink:0;">
                            <span class="fw-bold">${g.home.abbr}</span>
                        </div>
                        <span class="fs-5 fw-bold ${g.isLive ? 'text-warning' : ''}">${g.home.score}</span>
                    </div>
                </div>
            </div>
        `).join('');
    }

    async function loadNbaGames() {
        statusEl.textContent = 'Đang tải lịch thi đấu NBA...';
        try {
            const res = await fetch('https://site.api.espn.com/apis/site/v2/sports/basketball/nba/scoreboard');
            if (!res.ok) throw new Error('API error');
            const data = await res.json();
            const events = (data.events || []).slice(0, 4);
            if (events.length === 0) {
                renderGames(fallbackGames, 'Hiện chưa có trận NBA trực tiếp (Hiển thị lịch tiêu biểu)');
                return;
            }
            const parsed = events.map(ev => {
                const comp = ev.competitions?.[0];
                const competitors = comp?.competitors || [];
                const home = competitors.find(c => c.homeAway === 'home') || competitors[0] || {};
                const away = competitors.find(c => c.homeAway === 'away') || competitors[1] || {};
                const st = ev.status?.type || {};
                return {
                    status: st.shortDetail || st.description || 'Scheduled',
                    isLive: st.state === 'in',
                    away: {
                        abbr: away.team?.abbreviation || 'AWAY',
                        score: st.state === 'pre' ? '-' : (away.score ?? '0'),
                        logo: away.team?.logo || ''
                    },
                    home: {
                        abbr: home.team?.abbreviation || 'HOME',
                        score: st.state === 'pre' ? '-' : (home.score ?? '0'),
                        logo: home.team?.logo || ''
                    },
                    note: comp?.venue?.address?.city || 'NBA Arena'
                };
            });
            renderGames(parsed, 'Cập nhật trực tiếp từ ESPN NBA');
        } catch (err) {
            renderGames(fallbackGames, 'Chế độ ngoại tuyến (Lịch NBA tiêu biểu)');
        }
    }

    loadNbaGames();
    if (refreshBtn) refreshBtn.addEventListener('click', loadNbaGames);
});
</script>
