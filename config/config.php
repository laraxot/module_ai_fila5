<?php

declare(strict_types=1);

return [
    'name' => 'AI',
    'icon' => 'heroicon-o-sparkles', // registro PanelModuleAdapter (#1315); prima 'ui-brain', SVG inesistente
    'navigation_sort' => 90,
    'fine_tuning_url' => config('services.openai.fine_tuning_url', 'http://localhost:8000/api/fine-tuning'),
];
