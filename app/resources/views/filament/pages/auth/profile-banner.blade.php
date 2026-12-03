@php
    $user = auth()->user();
    $roles = $user ? $user->getRoleNames() : collect();

    $initials = collect(explode(' ', trim($user?->name ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    if ($initials === '') {
        $initials = 'U';
    }

    $roleLabels = [
        'superuser' => 'Superusuario',
        'administrador' => 'Administrador',
        'super_admin' => 'Super Admin',
    ];
@endphp

<style>
    .cobach-profile-banner {
        position: relative;
        overflow: hidden;
        border-radius: 0.9rem;
        border: 1px solid #bbf7d0;
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 55%, #ecfdf5 100%);
        padding: 1.4rem 1.5rem;
        box-shadow: 0 2px 10px rgba(21, 128, 61, 0.08);
    }

    .dark .cobach-profile-banner {
        border-color: rgba(34, 197, 94, 0.25);
        background: linear-gradient(135deg, rgba(20, 83, 45, 0.38) 0%, rgba(24, 24, 27, 0.96) 60%, rgba(6, 78, 59, 0.28) 100%);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
    }

    .cobach-profile-banner-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
    }

    .cobach-profile-identity {
        display: flex;
        align-items: center;
        gap: 1.1rem;
        min-width: 0;
    }

    .cobach-profile-avatar {
        width: 4.1rem;
        height: 4.1rem;
        flex-shrink: 0;
        border-radius: 9999px;
        background: linear-gradient(135deg, #16a34a 0%, #15803d 60%, #166534 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        box-shadow: 0 6px 14px rgba(22, 163, 74, 0.28);
        border: 3px solid #ffffff;
    }

    .dark .cobach-profile-avatar {
        border-color: rgba(39, 39, 42, 0.95);
    }

    .cobach-profile-name {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: #111827;
        line-height: 1.25;
    }

    .dark .cobach-profile-name {
        color: #f9fafb;
    }

    .cobach-profile-email {
        margin: 0.2rem 0 0.55rem 0;
        font-size: 0.875rem;
        color: #4b5563;
        word-break: break-word;
    }

    .dark .cobach-profile-email {
        color: #9ca3af;
    }

    .cobach-profile-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        align-items: center;
    }

    .cobach-badge-role {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.22rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.74rem;
        font-weight: 700;
        background: #15803d;
        color: #ffffff;
    }

    .cobach-badge-status {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.22rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.74rem;
        font-weight: 600;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .dark .cobach-badge-status {
        background: rgba(22, 163, 74, 0.18);
        color: #86efac;
        border-color: rgba(34, 197, 94, 0.3);
    }

    .cobach-profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .cobach-meta-pill {
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid #e5e7eb;
        border-radius: 0.65rem;
        padding: 0.6rem 0.9rem;
        min-width: 9.5rem;
    }

    .dark .cobach-meta-pill {
        background: rgba(39, 39, 42, 0.75);
        border-color: rgba(63, 63, 70, 0.9);
    }

    .cobach-meta-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        margin-bottom: 0.15rem;
    }

    .dark .cobach-meta-label {
        color: #9ca3af;
    }

    .cobach-meta-value {
        font-size: 0.875rem;
        font-weight: 700;
        color: #111827;
    }

    .dark .cobach-meta-value {
        color: #f3f4f6;
    }
</style>

<div class="cobach-profile-banner">
    <div class="cobach-profile-banner-inner">
        <div class="cobach-profile-identity">
            <div class="cobach-profile-avatar">
                {{ $initials }}
            </div>

            <div>
                <h2 class="cobach-profile-name">{{ $user?->name }}</h2>
                <p class="cobach-profile-email">{{ $user?->email }}</p>

                <div class="cobach-profile-badges">
                    @forelse ($roles as $role)
                        <span class="cobach-badge-role">
                            <span>●</span>
                            <span>{{ $roleLabels[$role] ?? ucfirst($role) }}</span>
                        </span>
                    @empty
                        <span class="cobach-badge-role">Usuario</span>
                    @endforelse

                    <span class="cobach-badge-status">
                        Cuenta activa
                    </span>
                </div>
            </div>
        </div>

        <div class="cobach-profile-meta">
            <div class="cobach-meta-pill">
                <div class="cobach-meta-label">Miembro desde</div>
                <div class="cobach-meta-value">{{ $user?->created_at?->format('d/m/Y') ?? '—' }}</div>
            </div>

            <div class="cobach-meta-pill">
                <div class="cobach-meta-label">Última actualización</div>
                <div class="cobach-meta-value">{{ $user?->updated_at?->format('d/m/Y') ?? '—' }}</div>
            </div>
        </div>
    </div>
</div>
