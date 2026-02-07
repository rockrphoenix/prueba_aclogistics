<header class="topbar">
    <div class="topbar-brand">
        <a href="dashboard.php" style="display: flex; align-items: center; gap: 8px;">
            ← Back to Dashboard
        </a>
    </div>
</header>

<div class="form-container" style="max-width: 600px;">
    <div class="form-card">
        <h2>🚀 New Spacecraft</h2>

        <?php if (!empty($error)): ?>
            <div class="form-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Spacecraft Name *</label>
                <input type="text" id="name" name="name" class="form-control"
                       placeholder="e.g. Mars Pioneer" required
                       value="<?= htmlspecialchars($formData['name'] ?? '') ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nationality">Nationality *</label>
                    <select id="nationality" name="nationality" class="form-control" required>
                        <option value="">Select country</option>
                        <?php foreach ($countries as $code => $name): ?>
                            <option value="<?= $code ?>" <?= ($formData['nationality'] ?? '') === $code ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="build_year">Build Year *</label>
                    <input type="number" id="build_year" name="build_year" class="form-control"
                           placeholder="e.g. 2024" required min="1950" max="<?= date('Y') + 10 ?>"
                           value="<?= htmlspecialchars($formData['build_year'] ?? date('Y')) ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="max_speed">Max Speed (km/h)</label>
                    <input type="number" id="max_speed" name="max_speed" class="form-control"
                           placeholder="e.g. 28000"
                           value="<?= htmlspecialchars($formData['max_speed'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="price">Price (USD)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01"
                           placeholder="e.g. 150000000"
                           value="<?= htmlspecialchars($formData['price'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Spacecraft Image</label>
                <div class="file-input-wrapper">
                    <div class="file-input-button" id="fileButton">
                        📷 Click or drag to upload image
                    </div>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <img id="imagePreview" class="image-preview" alt="Preview">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Create Spacecraft
            </button>
        </form>
    </div>
</div>

<script>
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const fileButton = document.getElementById('fileButton');

    imageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            imagePreview.classList.add('active');
            fileButton.textContent = file.name;
        }
    });
</script>
