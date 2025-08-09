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
<div id="selected-items-container"></div>

<script>
    const workItems = @json($workItems);
    const select = document.getElementById('work-items-select');
    const container = document.getElementById('selected-items-container');

    select.addEventListener('change', function() {
        // Clear container
        container.innerHTML = '';
        // For each selected option, add input fields
        Array.from(select.selectedOptions).forEach(option => {
            const itemId = option.value;
            const item = workItems.find(i => i.id == itemId);
            const group = document.createElement('div');
            group.className = 'card mb-3';
            group.innerHTML = `
                <div class="card-body">
                    <input type="hidden" name="items[${itemId}][work_item_id]" value="${itemId}">
                    <h6 class="mb-3">${item.name} (${item.unit})</h6>
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('general.total_quantity') }}</label>
                            <input type="number" step="0.01" min="0" name="items[${itemId}][total_quantity]" class="form-control" required>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(group);
        });
    });
</script>