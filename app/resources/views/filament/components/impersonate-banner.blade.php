@php
    $impersonation = app(\App\Services\ImpersonationService::class);
    $currentUser = auth()->user();
    $impersonator = $impersonation->impersonator();
@endphp

@if ($impersonation->isImpersonating() && $currentUser && $impersonator)
    <div style="position: sticky; top: 0; z-index: 9998; width: 100%; background: linear-gradient(90deg, #b45309 0%, #d97706 100%); color: #ffffff; padding: 0.55rem 1.25rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; font-size: 0.82rem; box-shadow: 0 2px 8px rgba(0,0,0,0.18);">
        <div style="display: flex; align-items: center; gap: 0.6rem;">
            <span style="font-size: 1.05rem;">🕵️</span>
            <span>
                Estás navegando como <strong>{{ $currentUser->name }}</strong> ({{ $currentUser->email }})
                <span style="opacity: 0.85;">· Cuenta original: {{ $impersonator->name }}</span>
            </span>
        </div>

        <form method="POST" action="{{ route('impersonation.leave') }}" style="margin: 0;">
            @csrf
            <button
                type="submit"
                style="background: #ffffff; color: #92400e; border: none; border-radius: 0.45rem; padding: 0.35rem 0.85rem; font-size: 0.78rem; font-weight: 800; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.15);"
            >
                ← Volver a mi cuenta ({{ $impersonator->name }})
            </button>
        </form>
    </div>
@endif
