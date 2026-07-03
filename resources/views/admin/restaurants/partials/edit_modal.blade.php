{{-- This partial has no @extends/@section on purpose — it is injected
     directly into #editRestaurantModalContent via AJAX (.html()). --}}

<form id="editRestaurantForm" enctype="multipart/form-data" data-id="{{ $restaurant->id }}">
    @csrf
    @method('PUT')
    <div class="modal-header">
        <h5 class="modal-title">Edit Restaurant — {{ $restaurant->name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <div id="editRestaurantErrors"></div>

        <h6 class="text-muted">Owner Account</h6>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Owner Name</label>
                <input type="text" name="owner_name" class="form-control" value="{{ $restaurant->owner?->name }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Owner Email</label>
                <input type="email" name="owner_email" class="form-control" value="{{ $restaurant->owner?->email }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Owner Phone</label>
                <input type="text" name="owner_phone" class="form-control" value="{{ $restaurant->owner?->phone }}">
            </div>
        </div>

        <hr>

        <h6 class="text-muted">Restaurant Details</h6>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Restaurant Name</label>
                <input type="text" name="name" class="form-control" value="{{ $restaurant->name }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ $restaurant->slug }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Currency</label>
                <input type="text" name="currency" class="form-control" maxlength="3" value="{{ $restaurant->currency }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Default Locale</label>
                <input type="text" name="default_locale" class="form-control" maxlength="5" value="{{ $restaurant->default_locale }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" @selected($restaurant->status === 'active')>Active</option>
                    <option value="suspended" @selected($restaurant->status === 'suspended')>Suspended</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Primary Color</label>
                <input type="color" name="primary_color" class="form-control form-control-color"
                       value="{{ $restaurant->primary_color ?: '#0d6efd' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Secondary Color</label>
                <input type="color" name="secondary_color" class="form-control form-control-color"
                       value="{{ $restaurant->secondary_color ?: '#6c757d' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-control" accept="image/*">
                @if($restaurant->logo_path)
                    <div class="form-text">
                        Current: <img src="{{ Storage::url($restaurant->logo_path) }}" style="width:24px;height:24px;object-fit:cover;border-radius:4px;">
                    </div>
                @endif
            </div>
        </div>

        <hr>

        <h6 class="text-muted">Languages</h6>
        <div class="row g-2 mb-2">
            @foreach($languages as $language)
                <div class="col-md-3 col-6">
                    <div class="form-check">
                        <input class="form-check-input restaurant-language-checkbox" type="checkbox"
                               name="languages[]" value="{{ $language->id }}"
                               id="edit_lang_{{ $language->id }}"
                               @checked(in_array($language->id, $selectedLanguageIds))>
                        <label class="form-check-label" for="edit_lang_{{ $language->id }}">
                            {{ $language->name }}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mb-3">
            <label class="form-label">Default Language</label>
            <select name="default_language" class="form-select" id="editDefaultLanguage" required>
                <option value="">Select a default language</option>
                @foreach($languages as $language)
                    <option value="{{ $language->id }}"
                        @selected($language->id === $defaultLanguageId)
                        @disabled(!in_array($language->id, $selectedLanguageIds))>
                        {{ $language->name }}
                    </option>
                @endforeach
            </select>
            <div class="form-text">Only languages checked above will be selectable here.</div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="text-muted mb-0">Branches</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addBranchRowEdit">
                <i class="bi bi-plus-lg"></i> Add Branch
            </button>
        </div>
        <div id="branchRowsContainerEdit">
            @foreach($restaurant->branches as $index => $branch)
                <div class="branch-row border rounded p-3 mb-2 position-relative" data-branch-id="{{ $branch->id }}">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-branch-row"></button>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Branch Name</label>
                            <input type="text" class="form-control" data-field="name" value="{{ $branch->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" class="form-control" data-field="whatsapp_number" value="{{ $branch->whatsapp_number }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" data-field="phone" value="{{ $branch->phone }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" data-field="email" value="{{ $branch->email }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" data-field="status">
                                <option value="active" @selected($branch->status === 'active')>Active</option>
                                <option value="inactive" @selected($branch->status === 'inactive')>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" data-field="address" value="{{ $branch->address }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" data-field="city" value="{{ $branch->city }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" data-field="state" value="{{ $branch->state }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" data-field="country" value="{{ $branch->country }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <input type="hidden" name="deleted_branches_json" id="deletedBranchesJson" value="[]">
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary" id="editRestaurantSubmit">Save Changes</button>
    </div>
</form>
