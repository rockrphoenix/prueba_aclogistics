<?php
require_once __DIR__ . '/../Models/Spacecraft.php';

class SpacecraftController {

    public static function index(int $userId, array $filters = []): array {
        return [
            'spacecrafts' => Spacecraft::getAllByUser($userId, $filters),
            'nationalities' => Spacecraft::getNationalities()
        ];
    }

    public static function show(int $id, int $userId): ?array {
        return Spacecraft::findWithStatus($id, $userId);
    }

    public static function create(int $userId, array $data, ?array $file = null): array {
        $result = ['success' => false, 'error' => null, 'id' => null];

        // Validations
        $name = trim($data['name'] ?? '');
        $nationality = $data['nationality'] ?? '';
        $buildYear = (int)($data['build_year'] ?? 0);

        if (empty($name)) {
            $result['error'] = 'Spacecraft name is required.';
            return $result;
        }

        $validCountries = ['MX', 'US', 'JP', 'DE', 'FR', 'GB', 'CN', 'RU', 'IN', 'BR'];
        if (empty($nationality) || !in_array($nationality, $validCountries)) {
            $result['error'] = 'Please select a valid nationality.';
            return $result;
        }

        if ($buildYear < 1950 || $buildYear > date('Y') + 10) {
            $result['error'] = 'Please enter a valid build year.';
            return $result;
        }

        // Handle image upload
        $imageName = null;
        if ($file && !empty($file['name']) && $file['error'] === UPLOAD_ERR_OK) {
            $imageResult = self::handleImageUpload($file);
            if ($imageResult['error']) {
                $result['error'] = $imageResult['error'];
                return $result;
            }
            $imageName = $imageResult['filename'];
        }

        // Create spacecraft
        $id = Spacecraft::create([
            'user_id' => $userId,
            'name' => $name,
            'nationality' => $nationality,
            'build_year' => $buildYear,
            'max_speed' => (int)($data['max_speed'] ?? 0),
            'price' => (float)($data['price'] ?? 0),
            'image' => $imageName
        ]);

        $result['success'] = true;
        $result['id'] = $id;

        return $result;
    }

    public static function updateStatus(int $spacecraftId, int $userId, string $field, $value): array {
        $result = ['success' => false, 'error' => null];

        if (!Spacecraft::belongsToUser($spacecraftId, $userId)) {
            $result['error'] = 'Access denied.';
            return $result;
        }

        $success = Spacecraft::updateStatus($spacecraftId, $field, $value);

        if (!$success) {
            $result['error'] = 'Invalid field.';
            return $result;
        }

        $result['success'] = true;
        return $result;
    }

    private static function handleImageUpload(array $file): array {
        $result = ['filename' => null, 'error' => null];

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = mime_content_type($file['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            $result['error'] = 'Only JPG, PNG, GIF and WebP images are allowed.';
            return $result;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            $result['error'] = 'Image size must be less than 5MB.';
            return $result;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('spacecraft_') . '.' . $ext;
        $uploadPath = __DIR__ . '/../../public/storage/uploads/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $result['error'] = 'Failed to upload image.';
            return $result;
        }

        $result['filename'] = $filename;
        return $result;
    }

    public static function getCountries(): array {
        return [
            'MX' => 'Mexico',
            'US' => 'United States',
            'JP' => 'Japan',
            'DE' => 'Germany',
            'FR' => 'France',
            'GB' => 'United Kingdom',
            'CN' => 'China',
            'RU' => 'Russia',
            'IN' => 'India',
            'BR' => 'Brazil'
        ];
    }

    public static function getFlags(): array {
        return [
            'MX' => '🇲🇽', 'US' => '🇺🇸', 'JP' => '🇯🇵', 'DE' => '🇩🇪', 'FR' => '🇫🇷',
            'GB' => '🇬🇧', 'CN' => '🇨🇳', 'RU' => '🇷🇺', 'IN' => '🇮🇳', 'BR' => '🇧🇷'
        ];
    }
}
