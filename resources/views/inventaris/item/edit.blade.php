@extends('inventaris.app')

@section('content')
<style>
    body {
        background: #f1f5f9;
    }

    /* ALERT ERROR MODERN */
    .error-alert {
        background: rgba(220,53,69,0.1);
        border: 1px solid rgba(220,53,69,0.3);
        color: #b91c1c;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        backdrop-filter: blur(6px);
    }

    .error-alert ul {
        padding-left: 18px;
    }

    /* CARD MODERN */
    .card {
        border: none;
        border-radius: 20px;
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(12px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    /* HEADER (EDIT VERSION - ORANGE GRADIENT) */
    .card-header {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        padding: 20px;
        border: none;
    }

    .card-header h4 {
        margin: 0;
        font-weight: 600;
    }

    .card-body {
        padding: 25px;
    }

    /* LABEL */
    .form-label {
        font-weight: 500;
        color: #334155;
    }

    /* INPUT */
    .form-control,
    .form-select {
        border-radius: 12px;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        transition: all 0.25s ease;
        background: #fff;
    }

    /* FOCUS */
    .form-control:focus,
    .form-select:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245,158,11,0.2);
    }

    /* ERROR */
    .input-error {
        border-color: #ef4444 !important;
        background-color: #fff5f5;
    }

    .error-message {
        color: #ef4444;
        font-size: 0.8rem;
        margin-top: 5px;
    }

    /* BUTTON */
    .btn-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none;
        padding: 10px 25px;
        border-radius: 12px;
        font-weight: 500;
        color: white;
        transition: 0.3s;
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245,158,11,0.4);
    }

    /* CONTAINER */
    .container {
        margin-top: 50px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <!-- ALERT ERROR -->
            @if ($errors->any())
                <div class="error-alert">
                    <strong>⚠ Validasi gagal!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h4>✏️ Edit Category</h4>
                </div>

                <div class="card-body">
                     <form action="{{ route('item.update', $item) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- SELECT CATEGORY -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select
                                name="category_id"
                                id="category_id"
                                class="form-select @error('category_id') input-error @enderror">
                                <option value="">Pilih Kategori</option>
                                @foreach($category as $categories)
                                    <option value="{{ $categories->id }}" {{ old('categories_id', $item->categories_id) == $categories->id ? 'selected' : '' }}>
                                        {{ $categories->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- INPUT NAME -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Item Name</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') input-error @enderror"
                                placeholder="Enter item name"
                                value="{{ old('name', $item->name) }}">
                            @error('name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- INPUT TOTAL -->
                        <div class="mb-3">
                            <label for="total" class="form-label">Total Quantity</label>
                            <input
                                type="number"
                                name="total"
                                id="total"
                                class="form-control @error('total') input-error @enderror"
                                placeholder="Enter total quantity"
                                value="{{ old('total', $item->total) }}"
                                min="0">
                            @error('total')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- INPUT REPAIR -->
                        <div class="mb-3">
                            <label for="repair" class="form-label">New broke item <span style="color: gold;">(Currently: {{ $item->repair }})</span></label>
                            <input
                                type="number"
                                name="repair"
                                id="repair"
                                class="form-control @error('repair') input-error @enderror"
                                placeholder="Enter repair quantity"
                                value="{{ old('repair', $item->repair) }}"
                                min="0">
                            @error('repair')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                            <div id="repair-error" class="error-message" style="display: none;">Jumlah repair tidak boleh lebih dari total items.</div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning" id="submit-btn">Update</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const totalInput = document.getElementById('total');
        const repairInput = document.getElementById('repair');
        const repairError = document.getElementById('repair-error');
        const submitBtn = document.getElementById('submit-btn');

        function validateRepair() {
            const total = parseInt(totalInput.value) || 0;
            const repair = parseInt(repairInput.value) || 0;

            if (repair > total) {
                repairError.style.display = 'block';
                repairInput.classList.add('input-error');
                submitBtn.disabled = true;
            } else {
                repairError.style.display = 'none';
                repairInput.classList.remove('input-error');
                submitBtn.disabled = false;
            }
        }

        totalInput.addEventListener('input', validateRepair);
        repairInput.addEventListener('input', validateRepair);

        // Initial check
        validateRepair();
    });
</script>

@endsection