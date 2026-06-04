<x-filament-panels::page>
  <form wire:submit.prevent="submit">
    <input type="text" wire:model="otp" placeholder="Enter OTP" />

    <button type="submit">
      Verify OTP
    </button>
  </form>
</x-filament-panels::page>