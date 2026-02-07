<header class="topbar">
    <div class="topbar-brand">
        <span>🚀</span>
        <span>Spacecraft Garage</span>
    </div>
    <div class="topbar-user">
        <span><?= htmlspecialchars($user['name']) ?></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</header>

<section class="dashboard-actions">
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search spacecrafts..."
               value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
    </div>

    <div class="filter-group">
        <select id="filterNationality">
            <option value="">All Countries</option>
            <?php foreach ($nationalities as $nat): ?>
                <option value="<?= htmlspecialchars($nat) ?>" <?= ($filters['nationality'] ?? '') === $nat ? 'selected' : '' ?>>
                    <?= $flags[$nat] ?? '' ?> <?= htmlspecialchars($nat) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="filterYear">
            <option value="">All Years</option>
            <?php for ($y = date('Y'); $y >= 2010; $y--): ?>
                <option value="<?= $y ?>" <?= ($filters['year_min'] ?? '') == $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
    </div>

    <button class="btn btn-ai" onclick="aiSearch()">
        🤖 AI Search
    </button>

    <a href="new.php" class="btn btn-primary">
        + New Spacecraft
    </a>
</section>

<section class="spacecraft-grid" id="spacecraftGrid">
    <?php if (empty($spacecrafts)): ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: var(--text-secondary);">
            <p style="font-size: 3rem; margin-bottom: 16px;">🛸</p>
            <p>No spacecrafts found. Create your first one!</p>
        </div>
    <?php else: ?>
        <?php foreach ($spacecrafts as $i => $s): ?>
            <a href="overview.php?id=<?= $s['id'] ?>" class="spacecraft-card" style="animation-delay: <?= $i * 0.05 ?>s">
                <?php if ($s['image']): ?>
                    <img src="storage/uploads/<?= htmlspecialchars($s['image']) ?>" class="spacecraft-card-img" alt="">
                <?php else: ?>
                    <div class="spacecraft-card-img">🚀</div>
                <?php endif; ?>
                <div class="spacecraft-card-body">
                    <h3><?= htmlspecialchars($s['name']) ?></h3>
                    <div class="spacecraft-card-meta">
                        <span class="flag"><?= $flags[$s['nationality']] ?? '🌍' ?></span>
                        <span><?= htmlspecialchars($s['nationality']) ?></span>
                        <span>•</span>
                        <span><?= $s['build_year'] ?></span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<!-- AI Search Modal -->
<div id="aiModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 20px; max-width: 500px; width: 90%;">
        <h3 style="margin-bottom: 20px;">🤖 AI Search</h3>
        <p style="color: var(--text-secondary); margin-bottom: 16px;">
            Ask in natural language, e.g. "Show me spacecrafts built in Mexico after 2022"
        </p>
        <input type="text" id="aiQuery" class="form-control" placeholder="What are you looking for?"
               style="margin-bottom: 16px;">
        <div id="aiResult" style="display: none; background: var(--bg-card); padding: 12px; border-radius: 10px; margin-bottom: 16px; font-family: monospace; font-size: 0.85rem;"></div>
        <div style="display: flex; gap: 12px;">
            <button class="btn btn-secondary" onclick="closeAiModal()" style="flex: 1;">Cancel</button>
            <button class="btn btn-ai" onclick="executeAiSearch()" style="flex: 1;">Search</button>
        </div>
    </div>
</div>

<div class="loader-overlay" id="loader">
    <div class="loader"></div>
</div>
