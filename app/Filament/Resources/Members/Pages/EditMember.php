<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;


class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;
    protected static ?string $title = 'Edit Pelanggan';
    protected static ?string $pageTitle = 'Edit Pelanggan';

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::Check)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterUpdate(): string
    {
        return $this->getResource()::getUrl('index');
    }


}
