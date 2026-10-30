<?php

use App\Models\Contact;
use Livewire\Component;

new class extends Component
{
    public Contact $contact;

    public string $name = '';

    public string $gender = '';

    public string $phone = '';

    public string $address = '';

    public function mount(Contact $contact): void
    {
        abort_unless($contact->user_id === auth()->id(), 404);

        $this->name = $contact->name;
        $this->gender = $contact->gender;
        $this->phone = $contact->phone;
        $this->address = $contact->address;
    }

    public function update(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'gender' => ['required', 'in:Masculino,Femenino,Otro'],
            'phone' => ['required', 'string', 'min:10'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
        ]);

        $this->contact->update($validated);

        $this->redirectRoute('contacts.index', navigate: true);
    }
};
?>

<div class="mx-auto w-full max-w-3xl space-y-6 p-6">
    <div>
        <flux:heading size="xl">Editar contacto</flux:heading>
        <flux:text class="mt-1">Actualiza el contacto.</flux:text>
    </div>

    <form wire:submit="update" class="space-y-5">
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

        <flux:input wire:model="address" label="Dirección" />
        @error('address') <flux:text class="text-red-600">{{ $message }}</flux:text> @enderror


        <div class="flex gap-3">
            <flux:button href="{{ route('contacts.index') }}" wire:navigate>Cancelar</flux:button>
            <flux:button type="submit" variant="primary">Actualizar</flux:button>
        </div>
    </form>
</div>