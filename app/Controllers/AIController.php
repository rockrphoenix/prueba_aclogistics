<?php

class AIController {

    public static function parseSearchQuery(string $query): array {
        $query = strtolower($query);
        $filters = [];

        // Parse nationality
        $countries = [
            'mexico' => 'MX', 'mexican' => 'MX', 'mx' => 'MX',
            'usa' => 'US', 'united states' => 'US', 'american' => 'US', 'us' => 'US',
            'japan' => 'JP', 'japanese' => 'JP', 'jp' => 'JP',
            'germany' => 'DE', 'german' => 'DE', 'de' => 'DE',
            'france' => 'FR', 'french' => 'FR', 'fr' => 'FR',
            'uk' => 'GB', 'britain' => 'GB', 'british' => 'GB', 'england' => 'GB',
            'china' => 'CN', 'chinese' => 'CN', 'cn' => 'CN',
            'russia' => 'RU', 'russian' => 'RU', 'ru' => 'RU',
            'india' => 'IN', 'indian' => 'IN',
            'brazil' => 'BR', 'brazilian' => 'BR', 'br' => 'BR'
        ];

        foreach ($countries as $name => $code) {
            if (strpos($query, $name) !== false) {
                $filters['nationality'] = $code;
                break;
            }
        }

        // Parse year constraints
        if (preg_match('/after\s+(\d{4})/', $query, $m)) {
            $filters['year_min'] = (int)$m[1] + 1;
        }
        if (preg_match('/since\s+(\d{4})/', $query, $m)) {
            $filters['year_min'] = (int)$m[1];
        }
        if (preg_match('/from\s+(\d{4})/', $query, $m)) {
            $filters['year_min'] = (int)$m[1];
        }
        if (preg_match('/before\s+(\d{4})/', $query, $m)) {
            $filters['year_max'] = (int)$m[1] - 1;
        }
        if (preg_match('/until\s+(\d{4})/', $query, $m)) {
            $filters['year_max'] = (int)$m[1];
        }
        if (preg_match('/in\s+(\d{4})/', $query, $m)) {
            $filters['year_min'] = (int)$m[1];
            $filters['year_max'] = (int)$m[1];
        }

        // Parse name search
        if (preg_match('/named?\s+["\']?([a-z0-9\s]+)["\']?/i', $query, $m)) {
            $filters['search'] = trim($m[1]);
        }

        return $filters;
    }

    public static function parseScenario(string $prompt): array {
        $prompt = strtolower($prompt);

        // Default stable flight values
        $values = [
            'altitude' => 350,
            'velocity' => 7.5,
            'cabin_temp' => 22,
            'pressure' => 10.5,
            'co2' => 0.04,
            'inclination' => 15,
            'fuel' => 75,
            'power' => 85
        ];
        $scenario = 'Stable orbit';

        $scenarios = [
            'atmosphere|reentry|re-entry' => [
                'scenario' => 'Atmospheric reentry',
                'values' => [
                    'altitude' => 120, 'velocity' => 6.5, 'cabin_temp' => 42,
                    'pressure' => 14, 'co2' => 0.08, 'inclination' => 45,
                    'fuel' => 35, 'power' => 90
                ]
            ],
            'landing|touchdown' => [
                'scenario' => 'Landing sequence',
                'values' => [
                    'altitude' => 5, 'velocity' => 0.5, 'cabin_temp' => 28,
                    'pressure' => 12, 'co2' => 0.05, 'inclination' => 5,
                    'fuel' => 15, 'power' => 60
                ]
            ],
            'launch|takeoff|liftoff' => [
                'scenario' => 'Launch sequence',
                'values' => [
                    'altitude' => 50, 'velocity' => 3, 'cabin_temp' => 26,
                    'pressure' => 11, 'co2' => 0.03, 'inclination' => 70,
                    'fuel' => 90, 'power' => 100
                ]
            ],
            'emergency|critical|alarm' => [
                'scenario' => 'Emergency situation',
                'values' => [
                    'altitude' => 200, 'velocity' => 5, 'cabin_temp' => 48,
                    'pressure' => 8, 'co2' => 0.6, 'inclination' => 30,
                    'fuel' => 20, 'power' => 45
                ]
            ],
            'docking|dock|station' => [
                'scenario' => 'Station docking',
                'values' => [
                    'altitude' => 400, 'velocity' => 0.1, 'cabin_temp' => 21,
                    'pressure' => 10.2, 'co2' => 0.03, 'inclination' => 2,
                    'fuel' => 60, 'power' => 75
                ]
            ],
            'cruise|transit|travel' => [
                'scenario' => 'Interplanetary cruise',
                'values' => [
                    'altitude' => 450, 'velocity' => 10, 'cabin_temp' => 20,
                    'pressure' => 10.5, 'co2' => 0.02, 'inclination' => 0,
                    'fuel' => 70, 'power' => 80
                ]
            ],
            'sleep|rest|standby' => [
                'scenario' => 'Crew rest mode',
                'values' => [
                    'altitude' => 380, 'velocity' => 7.6, 'cabin_temp' => 18,
                    'pressure' => 10, 'co2' => 0.02, 'inclination' => 10,
                    'fuel' => 72, 'power' => 50
                ]
            ],
            'mars' => [
                'scenario' => 'Mars orbit insertion',
                'values' => [
                    'altitude' => 250, 'velocity' => 5, 'cabin_temp' => 24,
                    'pressure' => 9, 'co2' => 0.06, 'inclination' => 25,
                    'fuel' => 40, 'power' => 70
                ]
            ]
        ];

        foreach ($scenarios as $pattern => $data) {
            if (preg_match("/$pattern/", $prompt)) {
                $scenario = $data['scenario'];
                $values = $data['values'];
                break;
            }
        }

        return [
            'scenario' => $scenario,
            'values' => $values
        ];
    }
}
