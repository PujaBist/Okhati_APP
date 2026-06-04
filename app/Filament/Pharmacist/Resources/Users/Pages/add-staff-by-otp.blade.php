<x-filament-panels::page>
    <x-filament-panels::form wire:submit="linkUser">
        {{ $this->form }}
        
        <x-filament-panels::form.actions
            :actions="[
                \Filament\Forms\Components\Actions\Action::make('linkUser')
                    ->label('Link User')
                    ->type('submit')
                    ->color('success')
                    ->submit('linkUser'),
            ]"
        />
    </x-filament-panels::form>
</x-filament-panels::page>