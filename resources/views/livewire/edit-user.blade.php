<div>
  @if ($user)
    <div style="background: #f9f9f9; padding: 20px; margin-top: 20px; border: 1px solid #ddd;">
      <h2>Edit User {{ $user->name }}</h2>
      <form wire:submit="update">
        <div>
          <label for="edit-name">Nama:</label>
          <input type="text" id="edit-name" wire:model.blur="name">
          <x-input-error for="name" />
        </div>

        <div>
          <label for="edit-email">Email:</label>
          <input type="text" id="edit-email" wire:model.blur="email">
          <x-input-error for="email" />
        </div>

        <button type="submit">Update</button>
        <button type="button" wire:click="cancelEdit">Batal</button>
      </form>
    </div>
  @endif
</div>
