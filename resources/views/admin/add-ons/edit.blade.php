@extends('layout')

@section('title', 'Edit Add-on')
@section('page-title', 'Edit Add-on')

@section('content')
    <style>
        .back-link {
            margin-bottom: 20px;
        }

        .back-link a {
            color: var(--ocean-blue);
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .back-link a:hover {
            gap: 10px;
        }

        .form-container {
            max-width: 600px;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 13px;
            color: var(--dark-gray);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .required {
            color: #E74C3C;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 4px rgba(14, 107, 168, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-group input {
            width: auto;
            margin: 0;
        }

        .icon-preview {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #E3F2FD 0%, #F3E5F5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--ocean-blue);
            margin-top: 10px;
        }

        .error-message {
            color: #E74C3C;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #E0E0E0;
        }

        .btn {
            padding: 12px 24px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--ocean-blue);
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            background: #0a4a7d;
        }

        .btn-secondary {
            background: #E0E0E0;
            color: var(--dark-gray);
            flex: 1;
        }

        .btn-secondary:hover {
            background: #D0D0D0;
        }
    </style>

    <div class="back-link">
        <a href="{{ route('settings.index-add-ons') }}">
            <i class="fas fa-arrow-left"></i> Back to Add-ons
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('settings.update-add-ons', $addOn) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Add-on Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" placeholder="e.g., Extra Pillow" value="{{ old('name', $addOn->name) }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Describe this add-on...">{{ old('description', $addOn->description) }}</textarea>
                @error('description')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Price <span class="required">*</span></label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $addOn->price) }}" required>
                    @error('price')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category">Category <span class="required">*</span></label>
                    <select id="category" name="category" required>
                        <option value="bedding" {{ old('category', $addOn->category) === 'bedding' ? 'selected' : '' }}>Bedding</option>
                        <option value="furnishing" {{ old('category', $addOn->category) === 'furnishing' ? 'selected' : '' }}>Furnishing</option>
                        <option value="amenities" {{ old('category', $addOn->category) === 'amenities' ? 'selected' : '' }}>Amenities</option>
                        <option value="service" {{ old('category', $addOn->category) === 'service' ? 'selected' : '' }}>Service</option>
                        <option value="food" {{ old('category', $addOn->category) === 'food' ? 'selected' : '' }}>Food</option>
                    </select>
                    @error('category')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="icon">Icon (Font Awesome Class) <span class="required">*</span></label>
                <input type="text" id="icon" name="icon" placeholder="e.g., fas fa-pillow" value="{{ old('icon', $addOn->icon) }}" required oninput="updateIconPreview()">
                <div class="icon-preview" id="iconPreview">
                    <i class="{{ old('icon', $addOn->icon) }}"></i>
                </div>
                @error('icon')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $addOn->is_active) ? 'checked' : '' }}>
                    <label for="is_active" style="margin: 0; text-transform: none;">Active (Available for guests to select)</label>
                </div>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Add-on
                </button>
                <a href="{{ route('settings.index-add-ons') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        function updateIconPreview() {
            const iconInput = document.getElementById('icon').value;
            const preview = document.getElementById('iconPreview');
            preview.innerHTML = `<i class="${iconInput}"></i>`;
        }
    </script>
@endsection
