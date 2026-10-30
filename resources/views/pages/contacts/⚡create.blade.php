<?php

use App\Models\Contact;
use Livewire\Component;

new class extends Component
{
    public string $name = '';

    public string $gender = '';

    public string $phone = '';

    public string $address= '';

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'gender' => ['required', 'in:Masculino,Femenino,Otro'],
            'phone' => ['required', 'string', 'min:10'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
        ]);

        Contact::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        $this->redirectRoute('contacts.index', navigate: true);
    }
};
?>


<div class="mx-auto w-full max-w-3xl space-y-6 p-6">
    <div>
        <flux:heading size="xl">Nuevo contacto</flux:heading>
        <flux:text class="mt-1">Crea un nuevo contacto.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-5">
        <flux:input wire:model="name" label="Nombre" />
        @error('name') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror

        <flux:select wire:model="gender" label="Género" placeholder="Selecciona un género">
            <flux:select.option value="Masculino">Masculino</flux:select.option>
            <flux:select.option value="Femenino">Femenino</flux:select.option>
            <flux:select.option value="Otro">Otro</flux:select.option>
        </flux:select>
        @error('gender') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror

        <flux:input wire:model="phone" label="Teléfono" />
        @error('phone') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror

        <flux:input wire:model="address" label="Dirección"/>
        @error('address') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror

        <div class="flex gap-3">
            <flux:button href="{{ route('contacts.index') }}" wire:navigate>Cancelar</flux:button>
            <flux:button type="submit" variant="primary">Guardar</flux:button>
        </div>
    </form>
</div>