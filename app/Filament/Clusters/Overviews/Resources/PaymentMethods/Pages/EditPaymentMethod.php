<?php

namespace App\Filament\Clusters\Overviews\Resources\PaymentMethods\Pages;

use App\Filament\Clusters\Overviews\Resources\PaymentMethods\PaymentMethodResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPaymentMethod extends EditRecord
{
    protected static string $resource = PaymentMethodResource::class;

    protected static ?string $pageTitle = 'Edit Metode Pembayaran';
    protected static ?string $title = 'Edit Metode Pembayaran';
    protected static ?string $slug = 'edit-payment-method';

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Simpan Perubahan')->color('primary')->icon(Heroicon::PencilSquare),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Metode Pembayaran berhasil diperbarui';
    }

    protected function getSavedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getSavedNotificationColor(): ?string
    {
        return 'success';
    }

    protected function getSavedNotificationMessage(): ?string
    {
        return 'Metode Pembayaran berhasil diperbarui';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth('web')->user()->id;
        $data['updated_by'] = auth('web')->user()->id;

        return $data;
    }

    protected function mutateFormDataBeforeUpdate(array $data): array
    {
        $data['updated_by'] = auth('web')->user()->id;

        return $data;
    }



}
