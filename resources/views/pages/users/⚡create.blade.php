<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

new #[Title('New user')] class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    /** @var array<int, string> */
    public array $roles = [];

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults() ?? 'min:8'],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles($this->roles);

        Flux::toast(__('User created.'), variant: 'success');

        $this->redirectRoute('users.index', navigate: true);
    }

    public function render()
    {
        return $this->view()->with([
            'availableRoles' => Role::query()->orderBy('name')->get(),
        ]);
    }
}; ?>

<div class="mx-auto flex w-full max-w-xl flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('New user') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Create an admin panel account.') }}</flux:text>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <flux:input wire:model="name" :label="__('Name')" required />
        <flux:input wire:model="email" :label="__('Email')" type="email" required />
        <flux:input wire:model="password" :label="__('Password')" type="password" viewable required />

        <flux:field>
            <flux:label>{{ __('Roles') }}</flux:label>
            <div class="flex flex-col gap-2">
                @foreach ($availableRoles as $role)
                    <flux:checkbox wire:model="roles" value="{{ $role->name }}" :label="ucfirst($role->name)" />
                @endforeach
            </div>
            <flux:error name="roles" />
        </flux:field>

        <div class="flex items-center justify-end gap-3">
            <flux:button :href="route('users.index')" wire:navigate variant="ghost">{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary">{{ __('Create user') }}</flux:button>
        </div>
    </form>
</div>
