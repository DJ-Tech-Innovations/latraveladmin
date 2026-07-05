<?php

use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

new #[Title('Roles & Permissions')] class extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $roleName = '';

    /** @var array<int, string> */
    public array $selectedPermissions = [];

    /** @var array<string, string[]> */
    public array $systemRoles = ['admin', 'staff'];

    public function openCreate(): void
    {
        $this->editingId = null;
        $this->roleName = '';
        $this->selectedPermissions = [];
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->editingId = $id;
        $this->roleName = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'roleName' => ['required', 'string', 'max:255'],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['string', 'exists:permissions,name'],
        ]);

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
            $role->name = $this->roleName;
            $role->save();
        } else {
            $this->validate(['roleName' => ['unique:roles,name']]);
            $role = Role::create(['name' => $this->roleName, 'guard_name' => 'web']);
        }

        $role->syncPermissions($this->selectedPermissions);

        Flux::toast(__('Role saved.'), variant: 'success');

        $this->showForm = false;
        $this->editingId = null;
        $this->roleName = '';
        $this->selectedPermissions = [];
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->roleName = '';
        $this->selectedPermissions = [];
    }

    public function deleteRole(int $id): void
    {
        $role = Role::findOrFail($id);

        if (in_array($role->name, $this->systemRoles, true)) {
            Flux::toast(__('System roles cannot be deleted.'), variant: 'danger');

            return;
        }

        $role->delete();

        Flux::toast(__('Role deleted.'), variant: 'success');
    }

    public function render()
    {
        return $this->view()->with([
            'roles' => Role::with('permissions')->orderBy('name')->get(),
            'allPermissions' => Permission::query()->orderBy('name')->get(),
        ]);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">{{ __('Roles & Permissions') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Define roles and what each role can do.') }}</flux:text>
        </div>
        @if (!$showForm)
            <flux:button wire:click="openCreate" variant="primary" icon="plus">{{ __('New role') }}</flux:button>
        @endif
    </div>

    @if ($showForm)
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg" class="mb-4">{{ $editingId ? __('Edit role') : __('New role') }}</flux:heading>

            <form wire:submit="save" class="flex flex-col gap-5">
                <flux:input wire:model="roleName" :label="__('Role name')" placeholder="e.g. editor" required />

                <flux:field>
                    <flux:label>{{ __('Permissions') }}</flux:label>
                    <div class="mt-1 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach ($allPermissions as $permission)
                            <flux:checkbox
                                wire:model="selectedPermissions"
                                value="{{ $permission->name }}"
                                :label="ucwords(str_replace(['_', '-'], ' ', $permission->name))"
                            />
                        @endforeach
                    </div>
                    <flux:error name="selectedPermissions" />
                </flux:field>

                <div class="flex items-center justify-end gap-3">
                    <flux:button wire:click="cancel" variant="ghost" type="button">{{ __('Cancel') }}</flux:button>
                    <flux:button type="submit" variant="primary">{{ __('Save role') }}</flux:button>
                </div>
            </form>
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 text-left text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                    <th class="px-4 py-3 font-medium">{{ __('Role') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Permissions') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Users') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr class="border-b border-zinc-100 last:border-0 dark:border-zinc-800" wire:key="role-{{ $role->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="font-medium">{{ $role->name }}</span>
                                @if (in_array($role->name, ['admin', 'staff']))
                                    <flux:badge size="sm" color="zinc">{{ __('system') }}</flux:badge>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse ($role->permissions as $perm)
                                    <flux:badge size="sm" color="blue">{{ $perm->name }}</flux:badge>
                                @empty
                                    <flux:text class="text-xs text-zinc-400">{{ __('No permissions') }}</flux:text>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3 text-zinc-500">
                            {{ $role->users()->count() }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <flux:button wire:click="openEdit({{ $role->id }})" size="sm" variant="ghost" icon="pencil-square" />
                                @if (!in_array($role->name, ['admin', 'staff']))
                                    <flux:button
                                        size="sm"
                                        variant="ghost"
                                        icon="trash"
                                        wire:click="deleteRole({{ $role->id }})"
                                        wire:confirm="{{ __('Delete this role? Users with this role will lose its permissions.') }}"
                                    />
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
