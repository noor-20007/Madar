<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('general.project_name') }}</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $project->name ?? '') }}" required>
    </div>
    
    <div class="col-md-6">
        <label class="form-label">{{ __('general.client') }}</label>
        <select name="client_id" class="form-select" required>
            <option value="">{{ __('general.select_client') }}</option>
            @foreach($clients as $client)
            <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id ?? '') == $client->id)>
                {{ $client->name }}
            </option>
            @endforeach
        </select>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('general.start_date') }}</label>
        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $project->start_date ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('general.end_date') }}</label>
        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $project->end_date ?? '') }}" required>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">{{ __('general.description') }}</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $project->description ?? '') }}</textarea>
</div>

@if(isset($project) && $project->exists)
<div class="mb-3">
    <label class="form-label">{{ __('general.status') }}</label>
    <select name="status" class="form-select" required>
        <option value="active" @selected(old('status', $project->status) == 'active')>{{ __('general.active') }}</option>
        <option value="completed" @selected(old('status', $project->status) == 'completed')>{{ __('general.completed') }}</option>
        <option value="pending" @selected(old('status', $project->status) == 'pending')>{{ __('general.pending') }}</option>
    </select>
</div>
@endif

<div class="mb-3">
    <label class="form-label">{{ __('general.select_items_for_project') }}</label>
    <select id="work-items-select" class="form-select" multiple>
        @foreach($workItems as $item)
            <option value="{{ $item->id }}" data-unit="{{ $item->unit }}">{{ $item->name }} ({{ $item->unit }})</option>
        @endforeach
    </select>
    <div class="form-text">{{ __('general.select_multiple_items') }}</div>
</div>

<div id="selected-items-container">
    @if(isset($project) && $project->exists)
        @foreach($project->items as $item)
            <div class="card mb-3 item-card" data-item-id="{{ $item->work_item_id }}">
                <div class="card-body">
                    <input type="hidden" name="items[{{ $item->work_item_id }}][work_item_id]" value="{{ $item->work_item_id }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6>{{ $item->workItem->name }} ({{ $item->workItem->unit }})</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-item" data-item-id="{{ $item->work_item_id }}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('general.total_quantity') }}</label>
                            <input type="number" step="0.01" min="0" 
                                   name="items[{{ $item->work_item_id }}][total_quantity]" 
                                   class="form-control" 
                                   value="{{ old('items.'.$item->work_item_id.'.total_quantity', $item->total_quantity) }}" 
                                   required>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<script>
    const workItems = @json($workItems);
    const select = document.getElementById('work-items-select');
    const container = document.getElementById('selected-items-container');

    // Function to add item to container
    function addItemToContainer(itemId) {
        const item = workItems.find(i => i.id == itemId);
        if (!item) return;
        
        // Check if item already exists
        if (document.querySelector(`.item-card[data-item-id="${itemId}"]`)) {
            return;
        }

        const group = document.createElement('div');
        group.className = 'card mb-3 item-card';
        group.dataset.itemId = itemId;
        group.innerHTML = `
            <div class="card-body">
                <input type="hidden" name="items[${itemId}][work_item_id]" value="${itemId}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6>${item.name} (${item.unit})</h6>
                    <button type="button" class="btn btn-sm btn-danger remove-item" data-item-id="${itemId}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('general.total_quantity') }}</label>
                        <input type="number" step="0.01" min="0" 
                               name="items[${itemId}][total_quantity]" 
                               class="form-control" 
                               value="{{ old('items.${itemId}.total_quantity', '') }}" 
                               required>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(group);
        
        // Add event listener to remove button
        group.querySelector('.remove-item').addEventListener('click', function() {
            const itemId = this.dataset.itemId;
            document.querySelector(`.item-card[data-item-id="${itemId}"]`).remove();
            // Deselect in the multi-select
            Array.from(select.options).forEach(option => {
                if (option.value == itemId) {
                    option.selected = false;
                }
            });
        });
    }

    // Handle selection change
    select.addEventListener('change', function() {
        Array.from(this.selectedOptions).forEach(option => {
            addItemToContainer(option.value);
        });
    });

    // Initialize existing items (for edit mode)
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.dataset.itemId;
            document.querySelector(`.item-card[data-item-id="${itemId}"]`).remove();
            // Deselect in the multi-select
            Array.from(select.options).forEach(option => {
                if (option.value == itemId) {
                    option.selected = false;
                }
            });
        });
    });
</script>