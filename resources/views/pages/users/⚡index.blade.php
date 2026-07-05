<?php

use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Users')] class extends Component
{
    public function deleteUser(int $id): void
    {
        if ($id === auth()->id()) {
            Flux::toast(__('You cannot delete your own account.'), variant: 'danger');

            return;
        }

        User::query()->findOrFail($id)->delete();

        Flux::toast(__('User deleted.'), variant: 'success');
    }

    public function render()
    {
        return $this->view()->with([
            'users' => User::query()->with('roles')->orderBy('name')->get(),
        ]);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">{{ __('Users') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Admin panel accounts and their roles.') }}</flux:text>
        </div>
        <flux:button :href="route('users.create')" wire:navigate variant="primary" icon="plus">{{ __('New user') }}</flux:button>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 text-left text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                    <th class="px-4 py-3 font-medium">{{ __('Name') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Email') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Roles') }}</th>
                    <th class="px-4 py-3 font-medium">{{ __('Created') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-b border-zinc-100 last:border-0 dark:border-zinc-800" wire:key="user-{{ $user->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <flux:avatar size="sm" :name="$user->name" :initials="$user->initials()" />
                                <span class="font-medium">{{ $user->name }}</span>
                                @if ($user->id === auth()->id())
                                    <flux:badge size="sm" color="zinc">{{ __('You') }}</flux:badge>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse ($user->roles as $role)
                                    <flux:badge size="sm" :color="$role->name === 'admin' ? 'indigo' : 'emerald'">{{ $role->name }}</flux:badge>
                                @empty
                                    <flux:text class="text-xs">{{ __('No role') }}</flux:text>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $user->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <flux:button :href="route('users.edit', $user)" wire:navigate size="sm" variant="ghost" icon="pencil-square" />
                                @if ($user->id !== auth()->id())
                                    <flux:button
                                        size="sm"
                                        variant="ghost"
                                        icon="trash"
                                        wire:click="deleteUser({{ $user->id }})"
                                        wire:confirm="{{ __('Delete this user? This cannot be undone.') }}"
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
