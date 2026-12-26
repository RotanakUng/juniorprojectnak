@extends('layouts.app')

@section('title', 'Transcent Profumo · Settings')

@section('content')
    <style>
        .label-choices { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 18px; }
        .label-choice { width: 338px; max-width: 100%; padding: 16px; border: 2px solid var(--border); border-radius: 18px; cursor: pointer; }
        .label-choice:has(input:checked) { border-color: #2563eb; }
        .label-choice:focus-within { outline: 3px solid rgba(37, 99, 235, 0.35); }
        .label-choice-title { display: flex; align-items: center; gap: 10px; font-weight: 700; }
        .label-choice p { margin: 6px 0 12px; font-size: 0.9rem; }
        .label-choice iframe { display: block; width: 304px; height: 304px; max-width: 100%; border: 0; background: #fff; pointer-events: none; }
        .label-options { display: grid; gap: 16px; max-width: 520px; margin-top: 24px; }
        .label-switch { display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600; }
        .label-switch input, .label-choice input { width: 18px; height: 18px; accent-color: #2563eb; flex-shrink: 0; }
        .label-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 24px; }
    </style>

    <div class="dashboard-wrapper">
        <div class="brand-panel">
            <div class="brand-row">
                @include('partials.user-menu')
                <div class="brand-chip">
                    <img src="{{ asset('431219605_1100922654446504_1462438396502192723_n.jpg') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="brand-title">
                    <h1>Transcent Profumo</h1>
                    <p>Admin Panel · Settings</p>
                </div>
            </div>
            <div class="action-group">
                <a href="{{ route('orders.index') }}" class="btn btn-ghost">← Back to Orders</a>
            </div>
        </div>

        <div class="page-card dashboard-card">
            <h2 class="text-lg" style="margin:0;">Label design</h2>
            <p class="text-slate section-lead">Choose how printed labels look. This applies to everyone who prints.</p>

            @if($errors->any())
                <div class="error-alert">{{ $errors->first() }}</div>
            @endif

            <form id="label-form" action="{{ route('admin.settings.update') }}" method="POST" data-preview-url="{{ route('admin.settings.label-preview') }}">
                @csrf
                @method('PUT')

                <div class="label-choices">
                    @foreach(\App\Models\Setting::LABEL_DESIGNS as $design => [$name, $description])
                        <label class="label-choice">
                            <span class="label-choice-title">
                                <input type="radio" name="design" value="{{ $design }}" {{ old('design', $label['design']) === $design ? 'checked' : '' }}>
                                {{ $name }}
                            </span>
                            <p class="text-slate">{{ $description }}</p>
                            <iframe data-design="{{ $design }}" title="{{ $name }} label preview" tabindex="-1" loading="lazy"></iframe>
                        </label>
                    @endforeach
                </div>

                <div class="label-options">
                    <label class="label-switch">
                        <input type="checkbox" name="show_logo" value="1" {{ $label['show_logo'] ? 'checked' : '' }}>
                        Show the logo
                    </label>
                    <label class="label-switch">
                        <input type="checkbox" name="show_prices" value="1" {{ $label['show_prices'] ? 'checked' : '' }}>
                        Show item prices
                    </label>
                    <div class="form-group">
                        <label for="label-message">Message at the bottom (optional)</label>
                        <input type="text" id="label-message" name="message" maxlength="60" value="{{ old('message', $label['message']) }}" placeholder="Thank you for your order!">
                    </div>
                </div>

                <div class="label-actions">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                    <button type="button" class="btn btn-secondary" id="label-test-print">Print a Test Label</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('label-form');

    function previewUrl(design) {
        const params = new URLSearchParams({
            design: design,
            show_logo: form.elements.show_logo.checked ? 1 : 0,
            show_prices: form.elements.show_prices.checked ? 1 : 0,
            message: form.elements.message.value,
        });
        return form.dataset.previewUrl + '?' + params.toString();
    }

    function refreshPreviews() {
        form.querySelectorAll('iframe[data-design]').forEach(function (frame) {
            frame.src = previewUrl(frame.dataset.design);
        });
    }

    form.elements.show_logo.addEventListener('change', refreshPreviews);
    form.elements.show_prices.addEventListener('change', refreshPreviews);
    form.elements.message.addEventListener('change', refreshPreviews);
    refreshPreviews();

    document.getElementById('label-test-print').addEventListener('click', function () {
        window.open(previewUrl(form.elements.design.value) + '&print=1', '_blank');
    });
});
</script>
@endpush
