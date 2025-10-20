<?php

namespace App\Filament\Resources\Books\Pages;

use App\Filament\Resources\Books\BookResource;
use App\Models\BookAuthor;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;


class CreateBook extends CreateRecord
{
    protected static string $resource = BookResource::class;
    protected static ?string $title = 'Tambah Buku';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function authorizeAccess(): void
    {
        abort_unless(static::getResource()::canCreate(), 403);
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
        return 'Kampus/Instansi berhasil ditambahkan';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function afterCreate(): void
    {
        $data = $this->form->getState();
        $record = $this->getRecord();

        if (!isset($data['book_authors']) || !is_array($data['book_authors'])) {
            return;
        }

        foreach ($data['book_authors'] as $author) {
            if (!empty($author['role_writter_id']) && !empty($author['user_writter_id'])) {
                $userWritterIds = (array) $author['user_writter_id'];
                foreach ($userWritterIds as $writterId) {
                    BookAuthor::create([
                        'book_id' => $record->id,
                        'user_writter_id' => $writterId,
                        'role_writter_id' => $author['role_writter_id'],
                    ]);
                }
            }
        }
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
