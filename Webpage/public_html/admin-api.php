<?php
session_start();

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$contentFile = __DIR__ . '/content/content.json';

// Helper to set value by dot notation
function array_set(&$array, $key, $value) {
    if (is_null($key)) return $array = $value;
    $keys = explode('.', $key);
    while (count($keys) > 1) {
        $key = array_shift($keys);
        if (!isset($array[$key]) || !is_array($array[$key])) {
            $array[$key] = [];
        }
        $array = &$array[$key];
    }
    $array[array_shift($keys)] = $value;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $content = json_decode(file_get_contents($contentFile), true);
    if (!$content) {
        http_response_code(500);
        echo json_encode(['error' => 'Could not read content file']);
        exit;
    }

    // Handle standard edits
    if (!empty($input['changes'])) {
        foreach ($input['changes'] as $path => $value) {
            array_set($content, $path, $value);
        }
    }

    // Handle section operations
    if (!empty($input['action'])) {
        $action = $input['action'];
        $pageName = $input['page'] ?? 'home';
        
        if ($action === 'add_section') {
            $type = $input['type'] ?? 'split';
            $index = $input['index'] ?? null;

            if (!isset($content['pages'][$pageName]['sections'])) {
                $content['pages'][$pageName]['sections'] = [];
            }

            $newSection = get_preset_section($type);

            if ($index !== null && is_numeric($index)) {
                // Insert at specific index
                array_splice($content['pages'][$pageName]['sections'], (int)$index, 0, [$newSection]);
            } else {
                // Append to end
                $content['pages'][$pageName]['sections'][] = $newSection;
            }
        }
        
        if ($action === 'delete_section') {
            $index = $input['index'] ?? -1;
            if (isset($content['pages'][$pageName]['sections'][$index])) {
                array_splice($content['pages'][$pageName]['sections'], $index, 1);
            }
        }
        
        if ($action === 'update_section_color') {
            $index = $input['index'] ?? -1;
            $color = $input['color'] ?? '#ffffff';
            if (isset($content['pages'][$pageName]['sections'][$index])) {
                $content['pages'][$pageName]['sections'][$index]['bg_color'] = $color;
            }
        }
        
        if ($action === 'save_all') {
            // Save complete state from editor
            $sections = $input['sections'] ?? [];
            $contentUpdates = $input['content'] ?? [];
            
            // Rebuild sections array
            $newSections = [];
            foreach ($sections as $sectionData) {
                $type = $sectionData['type'] ?? 'split';
                $section = get_preset_section($type);
                
                // Apply background color if set
                if (!empty($sectionData['bgColor'])) {
                    $section['bg_color'] = $sectionData['bgColor'];
                }
                
                $newSections[] = $section;
            }
            
            // Replace sections
            $content['pages'][$pageName]['sections'] = $newSections;
            
            // Apply all content updates
            foreach ($contentUpdates as $key => $value) {
                array_set($content, $key, $value);
            }
        }
    }

    if (file_put_contents($contentFile, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))) {
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to save file']);
    }
    exit;
}

function get_preset_section($type) {
    switch ($type) {
        case 'split':
            return [
                'type' => 'split',
                'label' => 'New Section',
                'title' => 'Your Title Here',
                'text' => 'This is a description text for your new section. Click to edit it.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800'
            ];
        case 'banner':
            return [
                'type' => 'banner',
                'label' => 'Banner Label',
                'title' => 'Call to Action Title',
                'text' => 'A short description for your banner.',
                'link_text' => 'Get Started',
                'link_url' => '#'
            ];
        case 'grid':
            return [
                'type' => 'grid',
                'title' => 'Our Core Features',
                'items' => [
                    ['title' => 'Personalized Strategy', 'text' => 'We tailor every plan to your unique needs and goals.'],
                    ['title' => 'Expert Guidance', 'text' => 'Benefit from decades of industry experience and leadership.'],
                    ['title' => 'Sustainable Growth', 'text' => 'Build a foundation that ensures long-term success and balance.']
                ]
            ];
        case 'testimonials':
            return [
                'type' => 'testimonials',
                'title' => 'What Clients Say',
                'items' => [
                    [
                        'quote' => 'This service changed my life! I highly recommend it to everyone.',
                        'author' => 'Happy Client',
                        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop'
                    ],
                    [
                        'quote' => 'Professional, insightful, and truly transformative.',
                        'author' => 'Satisfied Customer',
                        'image' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop'
                    ]
                ]
            ];
        default: return [
             'type' => 'banner', 
             'label' => 'Error', 
             'title' => 'Unknown Section Type', 
             'text' => 'Something went wrong adding this section.',
             'link_text' => 'Remove Me',
             'link_url' => '#'
        ];
    }
}
?>
