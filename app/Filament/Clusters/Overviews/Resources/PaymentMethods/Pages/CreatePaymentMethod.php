<?php

namespace App\Filament\Clusters\Overviews\Resources\PaymentMethods\Pages;

use App\Filament\Clusters\Overviews\Resources\PaymentMethods\PaymentMethodResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreatePaymentMethod extends CreateRecord
{
    protected static string $resource = PaymentMethodResource::class;

    protected static ?string $pageTitle = 'Tambah Metode Pembayaran';
    protected static ?string $title = 'Tambah Metode Pembayaran';
    protected static ?string $slug = 'create-payment-method';
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Metode Pembayaran berhasil ditambahkan';
    }
    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }
    protected function getCreatedNotificationColor(): ?string
    {
        return 'success';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Metode Pembayaran berhasil ditambahkan';
    }

    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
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

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambahkan')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
    }

}
