<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

new #[Title('Edit user')] class extends Component
{
    public User $user;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    /** @var array<int, string> */
    public array $roles = [];

    public function mount(User $user): void
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->roles = $user->roles->pluck('name')->toArray();
    }

    public function save(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$this->user->id],
            'password' => ['nullable', 'string', Password::defaults() ?? 'min:8'],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ];

        $validated = $this->validate($rules);

        $this->user->name = $validated['name'];
        $this->user->email = $validated['email'];

        if (filled($this->password)) {
            $this->user->password = Hash::make($this->password);
        }

        $this->user->save();
        $this->user->syncRoles($this->roles);

        Flux::toast(__('User updated.'), variant: 'success');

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
        <flux:heading size="xl">{{ __('Edit user') }}</flux:heading>
        <flux:text class="mt-1">{{ $user->email }}</flux:text>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <flux:input wire:model="name" :label="__('Name')" required />
        <flux:input wire:model="email" :label="__('Email')" type="email" required />
        <flux:input wire:model="password" :label="__('New password')" type="password" viewable :description="__('Leave blank to keep current password.')" />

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
            <flux:button type="submit" variant="primary">{{ __('Save changes') }}</flux:button>
        </div>
    </form>
</div>
