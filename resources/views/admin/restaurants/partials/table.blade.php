{{-- This partial has no @extends/@section on purpose — it is injected
     directly into #restaurant-table-container via AJAX (.html()). --}}

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Logo</th>
                <th>Restaurant</th>
                <th>Owner</th>
                <th>Branches</th>
                <th>Currency</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($restaurants as $restaurant)
                <tr data-restaurant-id="{{ $restaurant->id }}">
                    <td>{{ $restaurant->id }}</td>
                    <td>
                        @if($restaurant->logo_path)
                            <img src="{{ Storage::url($restaurant->logo_path) }}" alt="{{ $restaurant->name }}"
                                 style="width:36px;height:36px;object-fit:cover;border-radius:6px;">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $restaurant->name }}</div>
                        <div class="text-muted small">{{ $restaurant->slug }}</div>
                    </td>
                    <td>
                        <div>{{ $restaurant->owner?->name }}</div>
                        <div class="text-muted small">{{ $restaurant->owner?->email }}</div>
                    </td>
                    <td>{{ $restaurant->branches_count }}</td>
                    <td>{{ $restaurant->currency }}</td>
                    <td>
                        <span class="badge {{ $restaurant->status === 'active' ? 'bg-success' : 'bg-secondary' }} status-badge">
                            {{ ucfirst($restaurant->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-primary btn-edit-restaurant"
                                    data-id="{{ $restaurant->id }}" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-toggle-status"
                                    data-id="{{ $restaurant->id }}"
                                    data-current-status="{{ $restaurant->status }}"
                                    title="{{ $restaurant->status === 'active' ? 'Suspend' : 'Activate' }}">
                                <i class="bi bi-power"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-delete-restaurant"
                                    data-id="{{ $restaurant->id }}" data-name="{{ $restaurant->name }}" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No restaurants found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-2">
    <div class="text-muted small">
        Showing {{ $restaurants->firstItem() ?? 0 }}–{{ $restaurants->lastItem() ?? 0 }}
        of {{ $restaurants->total() }}
    </div>
    <div>
        {{ $restaurants->links() }}
    </div>
</div>
