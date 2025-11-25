<style>
    .spec-row {
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }
    .btn-remove-spec {
        margin-left: 10px;
    }
    .btn {
        cursor: pointer;
    }
</style>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Spesifikasi Produk</h5>
        <button type="button" class="btn btn-sm btn-primary" id="addSpec">
            <i class="fa fa-plus"></i> Tambah Spesifikasi
        </button>
    </div>
    <div class="card-body">
        <div id="specifications-container">
            @if(!empty(old('spec_keys', isset($menu) ? $menu->specifications : [])))
                @php
                    $specs = old('spec_keys', $menu->specifications ?? []);
                    $values = old('spec_values', $menu->specifications ?? []);
                @endphp
                @foreach($specs as $index => $key)
                    <div class="row mb-3 spec-row">
                        <div class="col-md-5">
                            <input type="text" 
                                   name="spec_keys[]" 
                                   class="form-control" 
                                   placeholder="Nama Spesifikasi" 
                                   value="{{ $key }}" 
                                   required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" 
                                   name="spec_values[]" 
                                   class="form-control" 
                                   placeholder="Nilai" 
                                   value="{{ $values[$index] ?? '' }}" 
                                   required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-remove-spec">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="row mb-3 spec-row">
                    <div class="col-md-5">
                        <input type="text" 
                               name="spec_keys[]" 
                               class="form-control" 
                               placeholder="Contoh: Panjang" 
                               required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" 
                               name="spec_values[]" 
                               class="form-control" 
                               placeholder="Contoh: 100 cm" 
                               required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-remove-spec">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Add row function
function addSpecificationRow() {
    var container = document.getElementById('specifications-container');
    if (!container) return;
    
    var newRow = document.createElement('div');
    newRow.className = 'row mb-3 spec-row';
    newRow.innerHTML = `
        <div class="col-md-5">
            <input type="text" 
                   name="spec_keys[]" 
                   class="form-control" 
                   placeholder="Nama Spesifikasi" 
                   required>
        </div>
        <div class="col-md-5">
            <input type="text" 
                   name="spec_values[]" 
                   class="form-control" 
                   placeholder="Nilai" 
                   required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-remove-spec">
                <i class="fa fa-trash"></i>
            </button>
        </div>`;
    
    container.appendChild(newRow);
}

// Remove row function
function removeSpecificationRow(button) {
    var row = button.closest('.spec-row');
    var allRows = document.querySelectorAll('.spec-row');
    
    if (allRows.length > 1) {
        row.remove();
    } else {
        // Clear inputs if it's the last row
        var inputs = row.querySelectorAll('input');
        inputs.forEach(function(input) {
            input.value = '';
        });
    }
}

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', function() {
    // Make function available globally
    window.addSpecificationRow = addSpecificationRow;
    
    // Add button click handler
    var addButton = document.getElementById('addSpec');
    if (addButton) {
        addButton.onclick = function(e) {
            e.preventDefault();
            addSpecificationRow();
        };
    }
    
    // Handle remove buttons using event delegation
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove-spec')) {
            e.preventDefault();
            removeSpecificationRow(e.target.closest('.btn-remove-spec'));
        }
    });
});
</script>