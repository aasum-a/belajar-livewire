<div>
  <div class="search">
    <div x-data="{ show: false, message: '' }" x-init="$wire.on('user-deleted', (msg) => {
        message = msg;
        show = true;
        setTimeout(() => show = false, 3000);
    })" x-show="show" x-transition style="color: red; background-color: #fee; padding: 10px; margin-bottom: 15px;">
      <span x-text="message"></span>
    </div>

    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama...">

    <ul>
      @foreach ($users as $user)
        <li wire:key="{{ $user->id }}">
          {{ $user->name }}
          <button wire:click="delete({{ $user->id }})" wire:confirm="Yakin mau hapus {{ $user->name }}?">Hapus</button>
          <button wire:click="$dispatch('edit-user', { user: {{ $user->id }} })">Edit</button>
        </li>
      @endforeach
    </ul>
  </div>

  <livewire:create-user />
  <livewire:edit-user />
</div>
