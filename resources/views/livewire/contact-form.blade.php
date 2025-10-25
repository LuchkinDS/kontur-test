<div>
    <form wire:submit.prevent="submit" class="space-y-3">
        <div>
            <input type="text" wire:model.defer="name" placeholder="Имя" class="border p-2 w-full">
            @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <input type="text" wire:model.defer="phone" placeholder="Телефон" class="border p-2 w-full">
            @error('phone') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <input type="email" wire:model.defer="email" placeholder="Email" class="border p-2 w-full">
            @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Отправить
        </button>

        @if(session()->has('success'))
            <div class="text-green-600 mt-2">{{ session('success') }}</div>
        @endif
    </form>
</div>
