<header class="topbar">
    <div class="topbar-brand">
        <a href="dashboard.php" style="display: flex; align-items: center; gap: 8px;">
            ← Back to Dashboard
        </a>
    </div>
    <div class="topbar-user">
        <span class="status-indicator status-normal" id="systemStatus">
            <span class="status-dot"></span>
            All Systems Normal
        </span>
    </div>
</header>

<div class="overview-container">
    <div class="overview-left">
        <?php if ($craft['image']): ?>
            <img src="storage/uploads/<?= htmlspecialchars($craft['image']) ?>" class="spacecraft-image" alt="">
        <?php else: ?>
            <div class="spacecraft-image">🚀</div>
        <?php endif; ?>

        <div class="spacecraft-info">
            <h2><?= htmlspecialchars($craft['name']) ?></h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nationality</label>
                    <span><?= $flags[$craft['nationality']] ?? '🌍' ?> <?= htmlspecialchars($craft['nationality']) ?></span>
                </div>
                <div class="info-item">
                    <label>Build Year</label>
                    <span><?= $craft['build_year'] ?></span>
                </div>
                <div class="info-item">
                    <label>Max Speed</label>
                    <span><?= number_format($craft['max_speed']) ?> km/h</span>
                </div>
                <div class="info-item">
                    <label>Value</label>
                    <span>$<?= number_format($craft['price']) ?></span>
                </div>
            </div>
        </div>

        <div class="ai-panel">
            <h3>🤖 AI Scenario</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 12px;">
                Describe a scenario and AI will adjust the values automatically.
            </p>
            <div class="ai-input">
                <input type="text" id="aiScenarioInput" placeholder="e.g. entering atmosphere">
                <button class="btn btn-ai" onclick="applyAiScenario()">Apply</button>
            </div>
            <div id="aiScenarioResult" style="display: none; margin-top: 12px; padding: 12px; background: var(--bg-card); border-radius: 10px; font-family: monospace; font-size: 0.85rem;"></div>
        </div>
    </div>

    <div class="overview-right">
        <div class="gauges-row">
            <div class="gauge" id="fuelGauge" data-value="<?= $status['fuel'] ?>" data-max="100">
                <div class="gauge-content">
                    <span class="gauge-value" id="fuelValue"><?= $status['fuel'] ?></span>
                    <span class="gauge-label">Fuel %</span>
                </div>
            </div>
            <div class="gauge" id="powerGauge" data-value="<?= $status['power'] ?>" data-max="100">
                <div class="gauge-content">
                    <span class="gauge-value" id="powerValue"><?= $status['power'] ?></span>
                    <span class="gauge-label">Power %</span>
                </div>
            </div>
            <div class="gauge" id="altitudeGauge" data-value="<?= $status['altitude'] ?>" data-max="500">
                <div class="gauge-content">
                    <span class="gauge-value" id="altitudeValue"><?= $status['altitude'] ?></span>
                    <span class="gauge-label">Alt km</span>
                </div>
            </div>
            <div class="gauge" id="velocityGauge" data-value="<?= $status['velocity'] ?>" data-max="15">
                <div class="gauge-content">
                    <span class="gauge-value" id="velocityValue"><?= $status['velocity'] ?></span>
                    <span class="gauge-label">km/s</span>
                </div>
            </div>
        </div>

        <div class="controls-section">
            <h3>Flight Controls</h3>
            <div class="controls-grid">
                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">Altitude (km)</span>
                        <span class="control-value" id="altitudeOut"><?= $status['altitude'] ?></span>
                    </div>
                    <input type="range" class="slider" id="altitudeSlider"
                           min="0" max="500" step="1" value="<?= $status['altitude'] ?>"
                           data-field="altitude">
                </div>

                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">Velocity (km/s)</span>
                        <span class="control-value" id="velocityOut"><?= $status['velocity'] ?></span>
                    </div>
                    <input type="range" class="slider" id="velocitySlider"
                           min="0" max="15" step="0.1" value="<?= $status['velocity'] ?>"
                           data-field="velocity">
                </div>

                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">Fuel (%)</span>
                        <span class="control-value" id="fuelOut"><?= $status['fuel'] ?></span>
                    </div>
                    <input type="range" class="slider" id="fuelSlider"
                           min="0" max="100" step="1" value="<?= $status['fuel'] ?>"
                           data-field="fuel">
                </div>

                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">Power (%)</span>
                        <span class="control-value" id="powerOut"><?= $status['power'] ?></span>
                    </div>
                    <input type="range" class="slider" id="powerSlider"
                           min="0" max="100" step="1" value="<?= $status['power'] ?>"
                           data-field="power">
                </div>
            </div>
        </div>

        <div class="controls-section">
            <h3>Environment</h3>
            <div class="controls-grid">
                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">Cabin Temp (C)</span>
                        <span class="control-value" id="cabin_tempOut"><?= $status['cabin_temp'] ?></span>
                    </div>
                    <input type="range" class="slider" id="cabin_tempSlider"
                           min="-20" max="60" step="1" value="<?= $status['cabin_temp'] ?>"
                           data-field="cabin_temp">
                </div>

                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">Pressure (psi)</span>
                        <span class="control-value" id="pressureOut"><?= $status['pressure'] ?></span>
                    </div>
                    <input type="range" class="slider" id="pressureSlider"
                           min="0" max="20" step="0.1" value="<?= $status['pressure'] ?>"
                           data-field="pressure">
                </div>

                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">CO2 Level (%)</span>
                        <span class="control-value" id="co2Out"><?= $status['co2'] ?></span>
                    </div>
                    <input type="range" class="slider" id="co2Slider"
                           min="0" max="1" step="0.01" value="<?= $status['co2'] ?>"
                           data-field="co2">
                </div>

                <div class="control-item">
                    <div class="control-header">
                        <span class="control-label">Inclination (deg)</span>
                        <span class="control-value" id="inclinationOut"><?= $status['inclination'] ?></span>
                    </div>
                    <input type="range" class="slider" id="inclinationSlider"
                           min="0" max="90" step="1" value="<?= $status['inclination'] ?>"
                           data-field="inclination">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="loader-overlay" id="loader">
    <div class="loader"></div>
</div>

<script>
    const spacecraftId = <?= $craft['id'] ?>;
</script>
