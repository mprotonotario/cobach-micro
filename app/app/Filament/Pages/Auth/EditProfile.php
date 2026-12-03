<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use Closure;
use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class EditProfile extends BaseEditProfile
{
    private const DUPLICATE_EMAIL_MESSAGE = 'Este correo electrónico ya está en uso por otro usuario. Por favor, escribe uno diferente.';

    public static function getLabel(): string
    {
        return 'Mi Perfil';
    }

    public function getTitle(): string | Htmlable
    {
        return 'Mi Perfil y Seguridad';
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel(false)
            ->model($this->getUser())
            ->operation('edit')
            ->statePath('data');
    }

    protected function getNameFormComponent(): Component
    {
        return parent::getNameFormComponent()
            ->label('Nombre completo')
            ->prefixIcon(Heroicon::OutlinedUser)
            ->validationMessages([
                'required' => 'Por favor, escribe tu nombre completo.',
                'max' => 'El nombre completo no puede superar los 255 caracteres.',
            ]);
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Correo electrónico')
            ->prefixIcon(Heroicon::OutlinedEnvelope)
            ->trim()
            ->email()
            ->notRegex('/[<>]/')
            ->required()
            ->maxLength(255)
            ->dehydrateStateUsing(fn (?string $state): string => mb_strtolower(trim((string) $state)))
            ->rule(fn (): Closure => $this->uniqueEmailRule())
            ->validationMessages($this->emailValidationMessages())
            ->live(debounce: 400)
            ->afterStateUpdated(function (?string $state, Component $component): void {
                $this->validateEmailField($state, $component->getStatePath());
            });
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()
            ->label('Nueva contraseña')
            ->prefixIcon(Heroicon::OutlinedKey)
            ->helperText('Mínimo 8 caracteres. Escribe una nueva contraseña para habilitar la confirmación.')
            ->validationMessages([
                'min' => 'La nueva contraseña debe tener al menos :min caracteres.',
                'same' => 'Las contraseñas nuevas no coinciden. Verifica ambos campos.',
            ]);
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return parent::getPasswordConfirmationFormComponent()
            ->label('Confirmar nueva contraseña')
            ->prefixIcon(Heroicon::OutlinedShieldCheck)
            ->validationMessages([
                'required' => 'Por favor, confirma tu nueva contraseña.',
            ]);
    }

    protected function getCurrentPasswordFormComponent(): Component
    {
        return parent::getCurrentPasswordFormComponent()
            ->label('Contraseña actual')
            ->prefixIcon(Heroicon::OutlinedLockClosed)
            ->belowContent('Por seguridad, ingresa tu contraseña actual para confirmar el cambio.')
            ->validationMessages([
                'required' => 'Por seguridad, ingresa tu contraseña actual para guardar este cambio.',
                'current_password' => 'La contraseña actual que ingresaste no es correcta.',
            ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                View::make('filament.pages.auth.profile-banner')
                    ->columnSpanFull(),

                Grid::make([
                    'default' => 1,
                    'xl' => 2,
                ])
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Información Personal')
                            ->description('Consulta y actualiza tu nombre visible y correo electrónico de acceso.')
                            ->icon(Heroicon::OutlinedUserCircle)
                            ->schema([
                                $this->getNameFormComponent(),
                                $this->getEmailFormComponent(),
                            ]),

                        Section::make('Cambio de Contraseña')
                            ->description('Deja estos campos vacíos si deseas conservar tu contraseña actual.')
                            ->icon(Heroicon::OutlinedLockClosed)
                            ->schema([
                                $this->getPasswordFormComponent(),
                                $this->getPasswordConfirmationFormComponent(),
                                $this->getCurrentPasswordFormComponent(),
                                View::make('filament.pages.auth.password-tips'),
                            ]),
                    ]),
            ]);
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()
            ->label('Guardar cambios')
            ->icon(Heroicon::OutlinedCheckCircle);
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Volver al panel');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Perfil y seguridad actualizados correctamente';
    }

    protected function afterSave(): void
    {
        $this->data['currentPassword'] = null;
    }

    protected function onValidationError(ValidationException $exception): void
    {
        $emailErrors = $exception->errors()['data.email'] ?? [];

        if ($emailErrors !== []) {
            Notification::make()
                ->danger()
                ->title('Correo electrónico no disponible')
                ->body($emailErrors[0])
                ->send();
        }
    }

    private function validateEmailField(?string $state, string $statePath): void
    {
        $this->resetErrorBag($statePath);

        $normalized = mb_strtolower(trim((string) ($state ?? '')));

        $validator = Validator::make(
            ['email' => $normalized],
            ['email' => ['required', 'email', 'max:255', 'not_regex:/[<>]/', $this->uniqueEmailRule()]],
            array_combine(
                array_map(fn (string $key): string => "email.{$key}", array_keys($this->emailValidationMessages())),
                array_values($this->emailValidationMessages()),
            ),
        );

        if ($validator->fails()) {
            $this->addError($statePath, $validator->errors()->first('email'));
        }
    }

    private function uniqueEmailRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $normalized = mb_strtolower(trim((string) $value));

            if ($normalized === '') {
                return;
            }

            $exists = User::query()
                ->whereRaw('LOWER(email) = ?', [$normalized])
                ->whereKeyNot($this->getUser()->getKey())
                ->exists();

            if ($exists) {
                $fail(self::DUPLICATE_EMAIL_MESSAGE);
            }
        };
    }

    /**
     * @return array<string, string>
     */
    private function emailValidationMessages(): array
    {
        return [
            'required' => 'Por favor, ingresa tu correo electrónico.',
            'email' => 'El formato del correo electrónico no es válido (ejemplo: usuario@cobach.local).',
            'max' => 'El correo electrónico no puede exceder los 255 caracteres.',
            'not_regex' => 'El correo electrónico contiene caracteres no permitidos.',
            'unique' => self::DUPLICATE_EMAIL_MESSAGE,
        ];
    }
}
