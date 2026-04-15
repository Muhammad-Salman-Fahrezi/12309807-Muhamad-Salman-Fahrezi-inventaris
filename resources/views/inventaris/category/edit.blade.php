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
                    <form action="{{ route('category.update', $category) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- INPUT NAME -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') input-error @enderror"
                                placeholder="Enter category name..."
                                value="{{ old('name', $category->name) }}">

                            @error('name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- SELECT divisi -->
                        <div class="mb-4">
                            <label for="divisi" class="form-label">divisi</label>
                            <select
                                name="divisi"
                                id="divisi"
                                class="form-select @error('divisi') input-error @enderror">

                                <option value="">-- Choose divisi --</option>
                                <option value="Sarpas" {{ old('divisi', $category->divisi) == 'Sarpas' ? 'selected' : '' }}>Sarpas</option>
                                <option value="Tata Usaha" {{ old('divisi', $category->divisi) == 'Tata Usaha' ? 'selected' : '' }}>Tata Usaha</option>
                                <option value="Tefa" {{ old('divisi', $category->divisi) == 'Tefa' ? 'selected' : '' }}>Tefa</option>
                            </select>

                            @error('divisi')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- BUTTON -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning">
                                🔄 Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection