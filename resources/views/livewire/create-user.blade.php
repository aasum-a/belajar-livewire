<div>
  @if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" style="color: green;">
      {{ session('success') }}
    </div>
  @endif

  <div class="form-add-user">
    <h2>Tambah User</h2>
    <form wire:submit="save">
      <div>
        <label for="name">Nama:</label>
        <input type="text" id="name" wire:model.blur="name">
        <x-input-error for="name" />
      </div>
      <div>
        <label for="email">Email:</label>
        <input type="email" id="email" wire:model.blur="email" autocomplete="off">
        <x-input-error for="email" />
      </div>
      <div>
        <label for="password">Password:</label>
        <input type="password" id="password" wire:model.blur="password" autocomplete="new-password">
        {{-- @error('password')
          <span style="color:red">{{ $message }}</span>
        @enderror --}}
        <x-input-error for="password" />
      </div>

      <button type="submit">Simpan</button>
    </form>
  </div>
</div>
