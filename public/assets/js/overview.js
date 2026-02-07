// Initialize gauges on load
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.gauge').forEach(gauge => {
        const value = parseFloat(gauge.dataset.value);
        const max = parseFloat(gauge.dataset.max);
        updateGauge(gauge, value, max);
    });
});

// Gauge animation
function updateGauge(gaugeEl, value, max) {
    const pct = Math.min((value / max) * 100, 100);
    let color = '#22c55e'; // green

    if (pct < 30) {
        color = '#ef4444'; // red
    } else if (pct < 60) {
        color = '#f97316'; // orange
    }

    gaugeEl.style.background = `conic-gradient(${color} ${pct}%, var(--bg-card) ${pct}%)`;
    gaugeEl.style.boxShadow = `0 0 ${15 + pct / 3}px ${color}40`;
}

// Animate number changes
function animateNumber(el, start, end, decimals = 0) {
    const range = end - start;
    const startTime = performance.now();
    const duration = 300;

    function step(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); // ease out cubic

        const current = start + (range * eased);
        el.textContent = current.toFixed(decimals);

        if (progress < 1) {
            requestAnimationFrame(step);
        }
    }

    requestAnimationFrame(step);
}

// Handle slider changes
document.querySelectorAll('.slider').forEach(slider => {
    const field = slider.dataset.field;
    const outputEl = document.getElementById(field + 'Out');
    const valueEl = document.getElementById(field + 'Value');
    const gaugeEl = document.getElementById(field + 'Gauge');

    slider.addEventListener('input', () => {
        const value = parseFloat(slider.value);
        const decimals = slider.step.includes('.') ? slider.step.split('.')[1].length : 0;

        // Update output display
        outputEl.textContent = value.toFixed(decimals);

        // Update gauge value if exists
        if (valueEl) {
            valueEl.textContent = value.toFixed(decimals);
        }

        // Update gauge visual if exists
        if (gaugeEl) {
            updateGauge(gaugeEl, value, parseFloat(slider.max));
        }

        // Update system status
        updateSystemStatus();
    });

    slider.addEventListener('change', () => {
        saveValue(field, slider.value);
    });
});

// Save value to server
function saveValue(field, value) {
    const outputEl = document.getElementById(field + 'Out');

    fetch('api/save_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            spacecraft_id: spacecraftId,
            field: field,
            value: value
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Flash green to indicate saved
            outputEl.classList.add('saved');
            setTimeout(() => outputEl.classList.remove('saved'), 500);
        }
    })
    .catch(err => console.error('Save failed:', err));
}

// Update system status indicator
function updateSystemStatus() {
    const statusEl = document.getElementById('systemStatus');
    const fuel = parseFloat(document.getElementById('fuelSlider').value);
    const power = parseFloat(document.getElementById('powerSlider').value);
    const co2 = parseFloat(document.getElementById('co2Slider').value);
    const temp = parseFloat(document.getElementById('cabin_tempSlider').value);

    let status = 'normal';
    let message = 'All Systems Normal';

    if (fuel < 20 || power < 20 || co2 > 0.5 || temp > 45 || temp < 0) {
        status = 'critical';
        message = 'Critical Warning!';
    } else if (fuel < 40 || power < 40 || co2 > 0.3 || temp > 35 || temp < 10) {
        status = 'warning';
        message = 'Systems Warning';
    }

    statusEl.className = `status-indicator status-${status}`;
    statusEl.innerHTML = `<span class="status-dot"></span>${message}`;
}

// AI Scenario
const aiInput = document.getElementById('aiScenarioInput');
const aiResult = document.getElementById('aiScenarioResult');
const loader = document.getElementById('loader');

aiInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') applyAiScenario();
});

function applyAiScenario() {
    const prompt = aiInput.value.trim();
    if (!prompt) return;

    loader.classList.add('active');

    fetch('api/ai_scenario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            spacecraft_id: spacecraftId,
            prompt: prompt
        })
    })
    .then(r => r.json())
    .then(data => {
        loader.classList.remove('active');

        // Show what AI generated
        aiResult.style.display = 'block';
        aiResult.innerHTML = `<strong>AI Applied:</strong> ${data.scenario}<br><pre>${JSON.stringify(data.values, null, 2)}</pre>`;

        // Apply values with animation
        for (const [field, value] of Object.entries(data.values)) {
            const slider = document.getElementById(field + 'Slider');
            const outputEl = document.getElementById(field + 'Out');
            const valueEl = document.getElementById(field + 'Value');
            const gaugeEl = document.getElementById(field + 'Gauge');

            if (slider) {
                const startValue = parseFloat(slider.value);
                const endValue = parseFloat(value);
                const decimals = slider.step.includes('.') ? slider.step.split('.')[1].length : 0;

                // Animate slider
                animateSlider(slider, startValue, endValue, () => {
                    saveValue(field, endValue);
                });

                // Animate display
                if (outputEl) {
                    animateNumber(outputEl, startValue, endValue, decimals);
                }
                if (valueEl) {
                    animateNumber(valueEl, startValue, endValue, decimals);
                }
                if (gaugeEl) {
                    updateGauge(gaugeEl, endValue, parseFloat(slider.max));
                }
            }
        }

        // Update system status after animation
        setTimeout(updateSystemStatus, 500);
    })
    .catch(err => {
        loader.classList.remove('active');
        alert('AI Scenario failed. Please try again.');
    });
}

function animateSlider(slider, start, end, callback) {
    const duration = 500;
    const startTime = performance.now();

    function step(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);

        slider.value = start + (end - start) * eased;
        slider.dispatchEvent(new Event('input'));

        if (progress < 1) {
            requestAnimationFrame(step);
        } else if (callback) {
            callback();
        }
    }

    requestAnimationFrame(step);
}
