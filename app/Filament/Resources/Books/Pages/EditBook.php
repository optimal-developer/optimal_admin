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
            $groupedAuthors[$author->role_writter_id]['role_writter_id'] = $author->role_writter_id;
            $groupedAuthors[$author->role_writter_id]['user_writter_id'][] = $author->user_writter_id;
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
