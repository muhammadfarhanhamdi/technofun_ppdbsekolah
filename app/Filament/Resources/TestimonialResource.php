<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Filament\Resources\TestimonialResource\RelationManagers;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    
    protected static ?string $navigationLabel = 'Testimoni';
    
    protected static ?string $pluralLabel = 'Testimoni';

    protected static ?string $navigationGroup = 'Konten Website';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Testimoni')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama'),
                        Forms\Components\Select::make('role')
                            ->required()
                            ->options([
                                'Siswa' => 'Siswa',
                                'Orang Tua' => 'Orang Tua',
                                'Guru' => 'Guru',
                                'Alumni' => 'Alumni',
                            ])
                            ->label('Role/Status'),
                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->maxSize(2048)
                            ->directory('testimonials')
                            ->visibility('public')
                            ->label('Foto'),
                        Forms\Components\Textarea::make('message')
                            ->required()
                            ->maxLength(65535)
                            ->label('Testimoni')
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('rating')
                            ->required()
                            ->options([
                                5 => '⭐⭐⭐⭐⭐ Sangat Memuaskan',
                                4 => '⭐⭐⭐⭐ Memuaskan',
                                3 => '⭐⭐⭐ Cukup',
                                2 => '⭐⭐ Kurang',
                                1 => '⭐ Sangat Kurang',
                            ])
                            ->default(5)
                            ->label('Rating'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktifkan?')
                            ->default(true)
                            ->helperText('Testimoni akan ditampilkan di frontend jika aktif'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama'),
                Tables\Columns\TextColumn::make('role')
                    ->label('Role'),
                Tables\Columns\TextColumn::make('message')
                    ->limit(50)
                    ->label('Testimoni'),
                Tables\Columns\TextColumn::make('rating')
                    ->formatStateUsing(fn ($state) => str_repeat('⭐', $state))
                    ->label('Rating'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'Siswa' => 'Siswa',
                        'Orang Tua' => 'Orang Tua',
                        'Guru' => 'Guru',
                        'Alumni' => 'Alumni',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }    
}
