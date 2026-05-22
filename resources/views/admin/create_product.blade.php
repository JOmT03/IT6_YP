@extends('layouts.app')

@section('title', 'Add Product')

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

.btn-submit { display: inline-flex; align-items: center; gap: 8px; padding: 14px 36px; background: var(--gold); color: #000; font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .2s; margin-top: 32px; }
.btn-submit:hover { background: var(--gold-lt); }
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
        <h2>Add New Product</h2>

        @if($errors->any())
            <div style="background:rgba(231,76,60,.1);border:1px solid rgba(231,76,60,.3);padding:16px 20px;margin-bottom:24px;">
                @foreach($errors->all() as $error)
                    <p style="color:#e74c3c;font-size:13px;margin:0 0 4px;">⚠ {{ $error }}</p>
                @endforeach
            </div>
        @endif


        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Name --}}
            <div class="form-group">
                <label class="form-label">Product Name *</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" placeholder="e.g. Pepperoni Pizza" required>
            </div>

            {{-- Description --}}
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"
                          placeholder="Short description (optional)">{{ old('description') }}</textarea>
            </div>

            {{-- Category --}}
            <div class="form-group">
                <label class="form-label">Category *</label>
                <select name="category" id="category-select" class="form-control">
                    <option value="">— Pick existing or type new below —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <input type="text" name="category" id="category-custom" class="form-control"
                       style="margin-top:8px;" placeholder="Or type a new category..."
                       value="{{ old('category') }}">
                <p class="form-hint">Select from the dropdown, or type a brand-new category name.</p>
            </div>

            {{-- Image --}}
            <div class="form-group">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control"
                       accept="image/jpg,image/jpeg,image/png,image/webp">
                <p class="form-hint">JPG, PNG or WebP · max 2MB · optional</p>
            </div>

            {{-- Availability --}}
            <div class="form-group">
                <div class="avail-toggle">
                    <input type="checkbox" name="is_available" id="is_available" value="1"
                           {{ old('is_available', true) ? 'checked' : '' }}>
                    <label for="is_available">Available for ordering</label>
                </div>
            </div>

            {{-- ── SIZE / PRICE OPTIONS ── --}}
            <div class="options-section">
                <h4>Sizes &amp; Prices *</h4>
                <div id="options-container">
                    @php $oldOptions = old('options', [['name'=>'','price'=>'']]) @endphp
                    @foreach($oldOptions as $i => $opt)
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
                               value="{{ $opt['price'] ?? '' }}"
                               required>
                        <button type="button" class="remove-option-btn" onclick="removeOption(this)" title="Remove">×</button>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="add-option-btn" onclick="addOption()">+ Add another size</button>
                <p class="form-hint">Add one row per size. The lowest price shows as the starting price on the menu.</p>
            </div>

            <button type="submit" class="btn-submit">Save Product</button>
        </form>
    </div>
</div>

<script>
let optionIndex = {{ count(old('options', [[]])) }};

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
    document.querySelectorAll('.option-row').forEach((row, i) => {
        row.querySelector('input[type="text"]').name   = `options[${i}][name]`;
        row.querySelector('input[type="number"]').name = `options[${i}][price]`;
    });
    optionIndex = document.querySelectorAll('.option-row').length;
}

document.getElementById('category-select').addEventListener('change', function() {
    if (this.value) document.getElementById('category-custom').value = this.value;
});
document.getElementById('category-custom').addEventListener('input', function() {
    document.getElementById('category-select').value = '';
});
</script>
@endsection