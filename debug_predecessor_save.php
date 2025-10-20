<?php

echo "=== Debugging Predecessor Save Issue ===\n\n";

// Simulate what the form sends
$formData = [
    'items' => [
        'project_178' => [
            'work_item_id' => 1,
            'predecessor' => '',  // No predecessor
            'total_quantity' => 100,
        ],
        'project_179' => [
            'work_item_id' => 2,
            'predecessor' => 'project_178',  // ← This is what form sends!
            'total_quantity' => 200,
        ],
        'project_180' => [
            'work_item_id' => 3,
            'predecessor' => 'project_179',  // ← This too!
            'total_quantity' => 300,
        ],
    ]
];

echo "Step 1: Form data received\n";
print_r($formData['items']);
echo "\n";

// Step 2: Create items and build mapping
$itemMapping = [];
$order = 0;
$newId = 200;  // Simulated new IDs

echo "Step 2: Creating items and building mapping\n";
foreach ($formData['items'] as $itemKey => $itemData) {
    echo "  Creating item from key: $itemKey\n";
    echo "    New ID will be: $newId\n";
    
    $itemMapping[$itemKey] = $newId;
    $newId++;
    $order++;
}

echo "\nItem Mapping:\n";
print_r($itemMapping);
echo "\n";

// Step 3: Try to resolve predecessors
echo "Step 3: Resolving predecessors\n\n";

foreach ($formData['items'] as $itemKey => $itemData) {
    if (!empty($itemData['predecessor']) && isset($itemMapping[$itemKey])) {
        $projectItemId = $itemMapping[$itemKey];
        $predecessorTempId = $itemData['predecessor'];
        
        echo "Item Key: $itemKey\n";
        echo "  Project Item ID: $projectItemId\n";
        echo "  Predecessor Temp ID: $predecessorTempId\n";
        
        // Check if predecessor is in mapping
        if (isset($itemMapping[$predecessorTempId])) {
            $realPredecessorId = $itemMapping[$predecessorTempId];
            echo "  ✅ Found in mapping! Real predecessor ID: $realPredecessorId\n";
            echo "  SQL: UPDATE project_items SET predecessor = $realPredecessorId WHERE id = $projectItemId\n";
        } else {
            echo "  ❌ NOT found in mapping!\n";
            echo "  Available keys: " . implode(', ', array_keys($itemMapping)) . "\n";
        }
        
        echo "\n";
    }
}

echo "\n=== Expected Result ===\n";
echo "Item 200: predecessor = NULL\n";
echo "Item 201: predecessor = 200 ✅\n";
echo "Item 202: predecessor = 201 ✅\n";

echo "\n=== Test this logic ===\n";
echo "Run this script to verify the mapping logic works correctly.\n";
echo "If you see ✅ for both items, the logic is correct.\n";
echo "\nIf you see ❌, the issue is in how we build the mapping.\n";
