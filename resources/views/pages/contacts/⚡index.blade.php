<?php

use App\Models\Contact;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function deleteContact(int $contactId): void
    {
        Contact::query()
            ->where('user_id', auth()->id())
            ->whereKey($contactId)
            ->delete();
    }

    public function render(): mixed
    {
        return $this->view([
            'contacts' => Contact::query()
                ->where('user_id', auth()->id())
                ->when($this->search !== '', fn ($query) => $query->where(function ($query): void {
                    $query->where('name', 'like', "%{$this->search}%")
                        ->orWhere('phone', 'like', "%{$this->search}%");
                }))
                ->latest()
                ->paginate(5),
        ]);
    }
};
?>

<div class="mx-auto w-full max-w-6xl space-y-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">Contactos</flux:heading>
            <flux:text class="mt-1">Administra tus contactos.</flux:text>
        </div>

        <flux:button href="{{ route('contacts.create') }}" variant="primary" wire:navigate>
            Nuevo contacto
        </flux:button>
    </div>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Buscar por nombre o teléfono..." />

    <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr>
                    <th class="px-4 py-3 font-medium">Nombre</th>
                    <th class="px-4 py-3 font-medium">Género</th>
                    <th class="px-4 py-3 font-medium">Teléfono</th>
                    <th class="px-4 py-3 font-medium">Dirección</th>
                    <th class="px-4 py-3 text-right font-medium">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse ($contacts as $contact)
                    <tr wire:key="contact-{{ $contact->id }}">
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $contact->name }}</div>
                            <td class="px-4 py-3">{{ $contact->gender }}</td>
                            <td class="px-4 py-3">{{ $contact->phone }}</td>
                            <td class="px-4 py-3">{{ $contact->address }}</td>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <flux:button href="{{ route('contacts.edit', $contact) }}" size="sm" wire:navigate>
                                    Editar
                                </flux:button>
                                <flux:button
                                    type="button"
                                    size="sm"
                                    variant="danger"
                                    wire:click="deleteContact({{ $contact->id }})"
                                    wire:confirm="¿Eliminar este contacto?"
                                >
                                    Eliminar
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-zinc-500">
                            No hay contactos para mostrar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $contacts->links() }}
</div>