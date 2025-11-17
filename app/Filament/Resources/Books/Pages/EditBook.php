<?php

namespace App\Filament\Resources\Books\Pages;

use App\Filament\Resources\Books\BookResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use App\Models\Book;
use Filament\Forms\Form;

use App\Models\BookAuthor;

class EditBook extends EditRecord
{
    protected static string $resource = BookResource::class;
    protected static ?string $title = 'Perbaharui Buku';

    protected function authorizeAccess(): void
    {
        abort_unless(static::getResource()::canEdit($this->getRecord()), 403);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $authors = $this->record->book_authors()->get();
        $groupedAuthors = [];
        foreach ($authors as $author) {
            $groupedAuthors[$author->role_writer_id]['role_writer_id'] = $author->role_writer_id;
            $groupedAuthors[$author->role_writer_id]['user_writer_id'][] = $author->user_writer_id;
        }

        $data['book_authors'] = array_values($groupedAuthors);

        return $data;
    }
    protected function afterSave(): void
    {
        $data = $this->form->getState();
        $record = $this->getRecord();

        if (!isset($data['book_authors']) || !is_array($data['book_authors'])) {
            return;
        }
        BookAuthor::where('book_id', $record->id)->delete();

        foreach ($data['book_authors'] as $author) {
            if (!empty($author['role_writer_id']) && !empty($author['user_writer_id'])) {
                $userWriterIds = (array) $author['user_writer_id'];
                foreach ($userWriterIds as $writerId) {
                    BookAuthor::create([
                        'book_id' => $record->id,
                        'user_writer_id' => $writerId,
                        'role_writer_id' => $author['role_writer_id'],
                    ]);
                }
            }
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterDelete(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Kerja Bagus!';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Buku berhasil diperbaharui';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::PencilSquare)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
