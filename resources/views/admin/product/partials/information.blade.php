<?php
$information = $product->information;
$informationRoute = is_null($information) ? route('products.informations.store') : route('products.informations.update', $information->id);
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Details Information</h3>
    </div>
    <div class="card-body bg-light">
        <form action="{{ $informationRoute }}" method="POST">
            @csrf
            <input type="hidden" value="{{$product->id}}" name="product_id">
            <div class="mb-3">
                <label>Introduction</label>
                <textarea name="introduction" class="form-control" required>{{ $information->introduction ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label>Objective</label>
                <textarea name="objective" class="form-control" required>{{ $information->objective ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label>Key Features</label>
                <textarea name="key_features" class="form-control" required>{{ $information->key_features ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label>Features</label>
                <textarea name="features" class="form-control" required>{{ $information->features ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label>Modules</label>
                <textarea name="modules" class="form-control" required>{{ $information->modules ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label>Process</label>
                <textarea name="process" class="form-control" required>{{ $information->process ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label>Why Choose Us</label>
                <textarea name="why_choose_us" class="form-control" required>{{ $information->why_choose_us ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label>Packages</label>
                <textarea name="packages" class="form-control" required>{{ $information->packages ?? '' }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>