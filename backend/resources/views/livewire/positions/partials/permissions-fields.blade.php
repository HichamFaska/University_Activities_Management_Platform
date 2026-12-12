@php
    $permissionGroups = $permissions->groupBy(
        fn ($permission) => \Illuminate\Support\Str::before($permission->name, '.')
    );
@endphp

<flux:card class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="lg">Permissions</flux:heading>
        <flux:text>Sélectionnez les permissions à attribuer à ce poste.</flux:text>
    </div>

    <div class="space-y-6">
        @forelse ($permissionGroups as $feature => $featurePermissions)
            <div class="space-y-2" wire:key="position-permissions-{{ $feature }}">
                <flux:heading size="sm">
                    {{ __("permissions.groups.$feature") }}
                </flux:heading>

                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($featurePermissions as $permission)
                        <flux:checkbox
                            wire:model="form.permissions"
                            :value="$permission->id"
                            :label="__('permissions.' . $permission->name)"
                            :description="$permission->description"
                        />
                    @endforeach
                </div>
            </div>
        @empty
            <flux:text>Aucune permission disponible.</flux:text>
        @endforelse
    </div>

    <flux:error name="form.permissions" />
    <flux:error name="form.permissions.*" />
</flux:card>
