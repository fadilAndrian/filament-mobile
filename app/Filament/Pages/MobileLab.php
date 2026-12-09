<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class MobileLab extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDevicePhoneMobile;

    protected static string|UnitEnum|null $navigationGroup = 'Playground';

    protected static ?string $navigationLabel = 'Mobile Lab';

    protected static ?string $title = 'Mobile Responsive Lab';

    protected string $view = 'filament.pages.mobile-lab';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testToast')
                ->label('Test Toast')
                ->icon(Heroicon::OutlinedBellAlert)
                ->color('success')
                ->action(function (): void {
                    Notification::make()
                        ->title('Mobile Toast Test')
                        ->body('Cek posisi dan ukuran toast notification di layar mobile.')
                        ->success()
                        ->send();
                }),
            Action::make('testDbNotification')
                ->label('Send Bell Notification')
                ->icon(Heroicon::OutlinedInboxArrowDown)
                ->color('warning')
                ->action(function (): void {
                    $user = Auth::user();
                    if ($user) {
                        Notification::make()
                            ->title('Order Baru #ORD-MOBILE')
                            ->body('Dikirim dari Mobile Responsive Lab untuk menguji drawer notifikasi.')
                            ->info()
                            ->sendToDatabase($user);
                    }

                    Notification::make()
                        ->title('Database notification dikirim')
                        ->body('Klik ikon lonceng di pojok kanan atas untuk melihat drawer.')
                        ->info()
                        ->send();
                }),
            Action::make('testSlideOver')
                ->label('Open Slide-Over')
                ->icon(Heroicon::OutlinedArrowsRightLeft)
                ->color('primary')
                ->slideOver()
                ->schema([
                    TextInput::make('title')
                        ->label('Judul Catatan')
                        ->required(),
                    Select::make('device')
                        ->label('Device yang dites')
                        ->options([
                            'iphone_se' => 'iPhone SE (375px)',
                            'iphone_15' => 'iPhone 15 / 16 (390px)',
                            'android' => 'Android Standard (360px - 412px)',
                            'tablet' => 'iPad / Tablet (768px)',
                        ])
                        ->default('iphone_15'),
                    Textarea::make('notes')
                        ->label('Temuan UI/UX')
                        ->rows(4),
                ])
                ->action(function (array $data): void {
                    Notification::make()
                        ->title('Slide-Over Form Submitted')
                        ->body("Device: {$data['device']} — {$data['title']}")
                        ->success()
                        ->send();
                }),
            Action::make('testConfirm')
                ->label('Confirm Dialog')
                ->icon(Heroicon::OutlinedShieldCheck)
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Test Modal Confirmation di Mobile')
                ->modalDescription('Pastikan tombol Confirm dan Cancel tersusun rapi dan nyaman di-tap dengan jempol.')
                ->action(function (): void {
                    Notification::make()
                        ->title('Confirmed!')
                        ->success()
                        ->send();
                }),
        ];
    }
}
