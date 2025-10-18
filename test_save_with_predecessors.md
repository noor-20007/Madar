# Test: Save Predecessors

## Steps to reproduce and debug:

### 1. Create test project
```bash
php test_predecessor_flow.php
```
This creates project ID 42 (or latest) with 3 items.

### 2. Edit the project
Open: http://localhost/projects/42/edit

### 3. Make a small change
Change any value (e.g., quantity) to trigger save.

### 4. Open Network tab (F12)
Before saving, open Developer Console → Network tab

### 5. Click Save

### 6. Check Network Request
Find the POST request to `/projects/42`
Look at Form Data - should show:
```
items[project_XXX][predecessor]: project_YYY
```

### 7. Check Laravel Log
```bash
tail -f storage/logs/laravel.log
```

Look for:
```
=== PREDECESSOR MAPPING DEBUG ===
item_mapping: {"project_178": 200, "project_179": 201, ...}
validated_items: [...]
```

Then look for:
```
Processing predecessor for item
✅ Method 1: Found in mapping
✅ SUCCESS: Set predecessor
```

### Expected in log:
```
✅ SUCCESS: Set predecessor
  project_item_id: 201
  predecessor_id: 200
  
✅ SUCCESS: Set predecessor
  project_item_id: 202
  predecessor_id: 201
```

### If you see:
```
⚠️ FAILED: Could not resolve predecessor
```

Then the issue is in the mapping logic.

### 8. Verify in database
```bash
php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); \$p = App\Models\Project::find(42); \$p->items->each(fn(\$i) => print('Item ' . \$i->id . ': predecessor = ' . (\$i->predecessor ?? 'NULL') . PHP_EOL));"
```

Should show:
```
Item 200: predecessor = NULL
Item 201: predecessor = 200  ✅
Item 202: predecessor = 201  ✅
```
