<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions\CreateAction;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\CancelAction;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected function handleRecordCreation(array $data): Model
    {
        $role = \App\Models\Roles::find($data['role_id']);

        $data['password'] = Hash::make($data['password']);
        unset($data['password_confirmation']);

        $user = static::getModel()::create($data);
        if ($role) {
            $user->assignRole($role->name);
        }

        return $user;
    }
    protected static string $resource = UserResource::class;
    protected static ?string $title = 'Tambah Pengguna';
    protected static ?string $pageTitle = 'Tambah Pengguna';
    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Kerja Bagus!';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Pengguna berhasil ditambahkan';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah Pengguna')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
