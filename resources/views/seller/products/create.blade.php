@extends('layouts.app')

@section('title', 'Upload Eco Product - Seller Center')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('seller.products.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-arrow-left"></i> Back to Product List
    </a>
</div>

<div class="auth-container glass-panel" style="max-width: 680px; margin: 0 auto; padding: 3rem;">
    <div class="auth-title" style="margin-bottom: 1.5rem; text-align: left;">
        Upload <span>Green Product</span>
    </div>
    <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: -1rem; margin-bottom: 2rem;">
        Provide product specifics, register carbon metrics, and support sustainable online shopping.
    </p>

    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Product Title</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="form-control" placeholder="e.g. Organic Bamboo Water Bottle">
        </div>

        <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 0; margin-top: 0;">
            <div class="form-group">
                <label for="price">Unit Price ($)</label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" step="0.01" min="0.01" required class="form-control" placeholder="19.99">
            </div>

            <div class="form-group">
                <label for="stock">Initial Stock Quantity</label>
                <input type="number" name="stock" id="stock" value="{{ old('stock', 10) }}" min="0" required class="form-control" placeholder="50">
            </div>
        </div>

        <!-- Environmental Impact Settings Box -->
        <div class="glass-panel" style="padding: 1.5rem; margin-bottom: 1.5rem; border-color: rgba(16, 185, 129, 0.2); background: rgba(16, 185, 129, 0.01);">
            <h4 style="font-family: var(--font-outfit); font-size: 1rem; color: var(--accent); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.4rem;">
                <i class="fa-solid fa-leaf"></i> Carbon Footprint & Environmental Analysis
            </h4>
            
            <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 0; margin-top: 0;">
                <div class="form-group">
                    <label for="carbon_level">Carbon Footprint Rating</label>
                    <select name="carbon_level" id="carbon_level" class="form-control" required>
                        <option value="low" {{ old('carbon_level') === 'low' ? 'selected' : '' }}>Low (+30 EXP to user) 🟢</option>
                        <option value="medium" {{ old('carbon_level', 'medium') === 'medium' ? 'selected' : '' }}>Medium (+15 EXP to user) 🟡</option>
                        <option value="high" {{ old('carbon_level') === 'high' ? 'selected' : '' }}>High (+5 EXP to user) 🔴</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="carbon_value">Carbon Emission Value (kg CO<sub>2</sub>e)</label>
                    <input type="number" name="carbon_value" id="carbon_value" value="{{ old('carbon_value', 1.50) }}" step="0.01" min="0" required class="form-control" placeholder="1.50">
                </div>
            </div>
            
            <p style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.4; margin-top: 0.5rem;">
                * Low rating applies to products emitting very minimal carbon (usually under 3kg CO2e). Highly sustainable choices credit shoppers with increased gamification EXP rewards!
            </p>
        </div>

        <div class="form-group">
            <label for="image">Product Image File</label>
            <input type="file" name="image" id="image" class="form-control" style="padding: 0.5rem; height: auto;">
            <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">Supported formats: JPG, PNG, WEBP (Max 2MB)</p>
        </div>

        <div class="form-group">
            <label for="description">Product Description</label>
            <textarea name="description" id="description" rows="5" required class="form-control" placeholder="Detail the materials used, how the product is manufactured, and its sustainability attributes..." style="resize: vertical;">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; height: 46px; font-size: 1rem;">
            <i class="fa-solid fa-circle-check"></i> Upload Product to Store
        </button>
    </form>
</div>
@endsection
