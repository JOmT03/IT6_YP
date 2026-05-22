@extends('layouts.app')

@section('title', 'Edit Product')

@push('styles')
<style>
.admin-page { background: var(--surface); min-height: 100vh; padding: 48px 80px; }
.admin-page h2 { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 300; color: var(--cream); margin-bottom: 32px; }
.back-link { display: inline-flex; align-items: center; gap: 8px; color: var(--muted); font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; text-decoration: none; margin-bottom: 32px; transition: color .2s; }
.back-link:hover { color: var(--gold); }
.form-card { background: var(--bg); border: 1px solid var(--border); border-radius: 2px; padding: 40px; max-width: 660px; }
.form-group { margin-bottom: 24px; }
.form-label { display: block; font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
.form-control { width: 100%; padding: 12px 16px; background: var(--surface); border: 1px solid var(--border); color: var(--cream); font-family: 'DM Sans', sans-serif; font-size: 14px; outline: none; transition: border-color .2s; box-sizing: border-box; }
.form-control:focus { border-color: var(--gold); }
select.form-control option { background: #1a1a1a; }
.form-hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
.error-msg { color: #e74c3c; font-size: 12px; margin-top: 4px; }

/* Options builder */
.options-section { margin-bottom: 24px; }
.options-section h4 { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); margin-bottom: 16px; }
.option-row { display: flex; gap: 12px; align-items: center; margin-bottom: 10px; }
.option-row .form-control { flex: 1; }
.option-row .price-input { flex: 0 0 140px; }
.remove-option-btn { background: transparent; border: 1px solid rgba(231,76,60,0.4); color: #e74c3c; padding: 12px 16px; cursor: pointer; font-size: 16px; line-height: 1; transition: background .2s; flex-shrink: 0; }
.remove-option-btn:hover { background: rgba(231,76,60,0.15); }
.add-option-btn { display: inline-flex; align-items: center; gap: 8px; background: transparent; border: 1px dashed var(--border); color: var(--muted); padding: 10px 20px; cursor: pointer; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; transition: border-color .2s, color .2s; margin-top: 4px; }
.add-option-btn:hover { border-color: var(--gold); color: var(--gold); }

.avail-toggle { display: flex; align-items: center; gap: 12px; }
.avail-toggle input[type=checkbox] { width: 18px; height: 18px; accent-color: var(--gold); cursor: pointer; }
.avail-toggle label { font-size: 14px; color: var(--cream); cursor: pointer; }

.current-image { margin-bottom: 12px; }
.current-image img { width: 80px; height: 80px; object-fit: cover; border: 1px solid var(--border); }
.current-image span { display: block; font-size: 12px; color: var(--muted); margin-top: 4px; }

.btn-submit { display: inline-flex; align-items: center; gap: 8px; padding: 14px 36px; background: var(--gold); color: #000; font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .2s; }
.btn-submit:hover { background: var(--gold-lt); }
.btn-delete { display: inline-flex; align-items: center; gap: 8px; padding: 14px 24px; background: transparent; color: #e74c3c; font-size: 12px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; border: 1px solid rgba(231,76,60,0.4); cursor: pointer; font-family: 'DM Sans', sans-serif; transition: all .2s; text-decoration: none; margin-left: 12px; }
.btn-delete:hover { background: rgba(231,76,60,0.1); }
.form-actions { display: flex; align-items: center; margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border); }

.admin-page {
    display: none !important;
}

.center-container {
    width: 100vw !important;
    min-height: calc(100vh - 64px);
    display: flex !important;
    justify-content: center !important;
    align-items: flex-start !important;
    padding: 60px 20px !important;
}

.form-card {
    width: 760px !important;
    max-width: 760px !important;
    margin: 0 auto !important;
}

</style>
@endpush

@section('content')
<div class="center-container">
    <div class="form-card">

        <a href="{{ route('admin.products') }}" class="back-link">← Back to Products</a>
        <h2>Edit Product</h2>

        @if($errors->any())
            <div style="background:rgba(231,76,60,.1);border:1px solid rgba(231,76,60,.3);padding:16px 20px;margin-bottom:24px;">
                @foreach($errors->all() as $error)
                    <p style="color:#e74c3c;font-size:13px;margin:0 0 4px;">⚠ {{ $error }}</p>
                @endforeach
            </div>
        @endif


        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="form-group">
                <label class="form-label">Product Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" placeholder="e.g. Pepperoni Pizza" required>
            </div>

            {{-- Description --}}
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Short description (optional)">{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Category --}}
            <div class="form-group">
                <label class="form-label">Category *</label>
                <select name="category" class="form-control" required>
                    <option value="">— Select or type below —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $product->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <input type="text" name="category" id="category-custom" class="form-control" style="margin-top:8px;" placeholder="Or type a new category..." value="{{ old('category', $product->category) }}">
                <p class="form-hint">Pick from dropdown or type a new one above.</p>
            </div>

            {{-- Image --}}
            <div class="form-group">
                <label class="form-label">Product Image</label>
                @if($product->image_url)
                    <div class="current-image">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        <span>Current image — upload a new one to replace it</span>
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp">
                <p class="form-hint">JPG, PNG or WebP · max 2MB</p>
            </div>

            {{-- Availability --}}
            <div class="form-group">
                <div class="avail-toggle">
                    <input type="checkbox" name="is_available" id="is_available" value="1"
                        {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                    <label for="is_available">Available for ordering</label>
                </div>
            </div>

            {{-- ── SIZE / PRICE OPTIONS (pre-filled from DB) ── --}}
            <div class="options-section">
                <h4>Sizes &amp; Prices *</h4>
                <div id="options-container">
                    {{-- Pre-fill existing options from the database --}}
                    @php $existingOptions = old('options', $product->options->toArray()); @endphp
                    @forelse($existingOptions as $i => $opt)
                        <div class="option-row">
                            <input type="text"
                                   name="options[{{ $i }}][name]"
                                   class="form-control"
                                   placeholder="Size label (e.g. Small, Medium, Large)"
                                   value="{{ $opt['name'] ?? '' }}"
                                   required>
                            <input type="number"
                                   name="options[{{ $i }}][price]"
                                   class="form-control price-input"
                                   placeholder="Price (₱)"
                                   step="0.01" min="0"
                                   value="{{ isset($opt['price']) ? number_format((float)$opt['price'], 2, '.', '') : '' }}"
                                   required>
                            <button type="button" class="remove-option-btn" onclick="removeOption(this)" title="Remove">×</button>
                        </div>
                    @empty
                        {{-- Fallback: at least one empty row --}}
                        <div class="option-row">
                            <input type="text" name="options[0][name]" class="form-control" placeholder="Size label (e.g. Regular)" required>
                            <input type="number" name="options[0][price]" class="form-control price-input" placeholder="Price (₱)" step="0.01" min="0" required>
                            <button type="button" class="remove-option-btn" onclick="removeOption(this)" title="Remove">×</button>
                        </div>
                    @endforelse
                </div>
                <button type="button" class="add-option-btn" onclick="addOption()">+ Add another size</button>
                <p class="form-hint">Every product needs at least one size/price. The lowest price is shown as the starting price on the menu.</p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Update Product</button>
                <a href="{{ route('admin.products.delete', $product->id) }}"
                   onclick="return confirm('Delete {{ addslashes($product->name) }}? This cannot be undone.')"
                   class="btn-delete">Delete</a>
            </div>
        </form>
    </div>
</div>

<script>
// Track option row index (start after existing options count)
let optionIndex = {{ $product->options->count() > 0 ? $product->options->count() : 1 }};

function addOption() {
    const container = document.getElementById('options-container');
    const row = document.createElement('div');
    row.className = 'option-row';
    row.innerHTML = `
        <input type="text" name="options[${optionIndex}][name]" class="form-control"
               placeholder="Size label (e.g. Small, Medium, Large)" required>
        <input type="number" name="options[${optionIndex}][price]" class="form-control price-input"
               placeholder="Price (₱)" step="0.01" min="0" required>
        <button type="button" class="remove-option-btn" onclick="removeOption(this)" title="Remove">×</button>
    `;
    container.appendChild(row);
    optionIndex++;
    row.querySelector('input').focus();
}

function removeOption(btn) {
    const rows = document.querySelectorAll('.option-row');
    if (rows.length <= 1) {
        alert('At least one size/price option is required.');
        return;
    }
    btn.closest('.option-row').remove();
    // Re-index remaining rows so names stay sequential
    document.querySelectorAll('.option-row').forEach((row, i) => {
        row.querySelector('input[type="text"]').name  = `options[${i}][name]`;
        row.querySelector('input[type="number"]').name = `options[${i}][price]`;
    });
    optionIndex = document.querySelectorAll('.option-row').length;
}

// When dropdown changes, sync the text field
document.querySelector('select[name="category"]').addEventListener('change', function() {
    if (this.value) document.getElementById('category-custom').value = this.value;
});
// When text field changes, clear dropdown
document.getElementById('category-custom').addEventListener('input', function() {
    document.querySelector('select[name="category"]').value = '';
});
</script>
@endsection