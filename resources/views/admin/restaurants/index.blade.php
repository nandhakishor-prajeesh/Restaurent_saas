@extends('admin.layout')

@section('title', 'Restaurants')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Restaurants</h4>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRestaurantModal">
            <i class="bi bi-plus-lg"></i> Add Restaurant
        </button>
    </div>

    <div id="restaurant-alert-box"></div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" id="restaurant-search" class="form-control"
                           placeholder="Search by restaurant name, slug, owner name or email">
                </div>
                <div class="col-md-3">
                    <select id="restaurant-status-filter" class="form-select">
                        <option value="">All statuses</option>
                        <option value="active">Active</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div id="restaurant-table-container">
                {{-- Filled by AJAX call to admin.restaurants.table on page load --}}
                <div class="text-center py-5 text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== CREATE MODAL ===================== --}}
<div class="modal fade" id="createRestaurantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form id="createRestaurantForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Restaurant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="createRestaurantErrors"></div>

                    <h6 class="text-muted">Owner Account</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="owner_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Owner Email</label>
                            <input type="email" name="owner_email" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Owner Phone</label>
                            <input type="text" name="owner_phone" class="form-control">
                        </div>
                        <div class="col-12">
                            <div class="form-text">
                                A password-set link will be emailed to the owner automatically.
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-muted">Restaurant Details</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Restaurant Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Slug <span class="text-muted">(optional, auto-generated)</span></label>
                            <input type="text" name="slug" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Currency</label>
                            <input type="text" name="currency" class="form-control" maxlength="3" value="USD" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Default Locale</label>
                            <input type="text" name="default_locale" class="form-control" maxlength="5" value="en" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active">Active</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Primary Color</label>
                            <input type="color" name="primary_color" class="form-control form-control-color" value="#0d6efd">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Secondary Color</label>
                            <input type="color" name="secondary_color" class="form-control form-control-color" value="#6c757d">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Logo</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <hr>

                    <h6 class="text-muted">Languages</h6>
                    <div class="row g-2 mb-2">
                        @foreach($languages as $language)
                            <div class="col-md-3 col-6">
                                <div class="form-check">
                                    <input class="form-check-input restaurant-language-checkbox" type="checkbox"
                                           name="languages[]" value="{{ $language->id }}" id="lang_{{ $language->id }}">
                                    <label class="form-check-label" for="lang_{{ $language->id }}">
                                        {{ $language->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Default Language</label>
                        <select name="default_language" class="form-select" id="createDefaultLanguage" required>
                            <option value="">Select a default language</option>
                            @foreach($languages as $language)
                                <option value="{{ $language->id }}" disabled>{{ $language->name }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Only languages checked above will be selectable here.</div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted mb-0">Branches</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addBranchRow">
                            <i class="bi bi-plus-lg"></i> Add Branch
                        </button>
                    </div>
                    <div id="branchRowsContainer"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="createRestaurantSubmit">Create Restaurant</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== EDIT MODAL (content injected via AJAX) ===================== --}}
<div class="modal fade" id="editRestaurantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" id="editRestaurantModalContent">
            {{-- filled by GET admin.restaurants.edit-modal --}}
        </div>
    </div>
</div>

{{-- Reusable row template for a NEW branch, cloned by JS --}}
<template id="branchRowTemplate">
    <div class="branch-row border rounded p-3 mb-2 position-relative">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-branch-row"></button>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label">Branch Name</label>
                <input type="text" class="form-control" data-field="name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">WhatsApp Number</label>
                <input type="text" class="form-control" data-field="whatsapp_number" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" data-field="phone">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" data-field="email">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select" data-field="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Address</label>
                <input type="text" class="form-control" data-field="address">
            </div>
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" class="form-control" data-field="city">
            </div>
            <div class="col-md-4">
                <label class="form-label">State</label>
                <input type="text" class="form-control" data-field="state">
            </div>
            <div class="col-md-4">
                <label class="form-label">Country</label>
                <input type="text" class="form-control" data-field="country">
            </div>
        </div>
    </div>
</template>

@endsection

@push('scripts')
    <script src="{{ asset('js/admin/restaurants.js') }}"></script>
@endpush
