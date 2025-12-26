<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrationResource\Pages;
use App\Filament\Resources\RegistrationResource\RelationManagers;
use App\Models\Registration;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RegistrationResource extends Resource
{
    protected static ?string $model = Registration::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    
    protected static ?string $navigationLabel = 'Pendaftaran Siswa';
    
    protected static ?string $pluralLabel = 'Pendaftaran Siswa';

    protected static ?string $navigationGroup = 'Kelola Siswa';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('📋 Data Calon Siswa')
                    ->schema([
                        Forms\Components\TextInput::make('nama_lengkap')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Lengkap'),
                        Forms\Components\TextInput::make('tempat_lahir')
                            ->maxLength(255)
                            ->label('Tempat Lahir'),
                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir'),
                        Forms\Components\Select::make('jenis_kelamin')
                            ->options([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan',
                            ])
                            ->label('Jenis Kelamin'),
                        Forms\Components\TextInput::make('agama')
                            ->maxLength(255)
                            ->label('Agama'),
                        Forms\Components\TextInput::make('nik')
                            ->maxLength(16)
                            ->label('NIK'),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->label('Email'),
                        Forms\Components\TextInput::make('no_hp')
                            ->tel()
                            ->required()
                            ->maxLength(255)
                            ->label('No. HP Siswa'),
                        Forms\Components\Textarea::make('alamat')
                            ->required()
                            ->maxLength(65535)
                            ->label('Alamat Lengkap')
                            ->columnSpanFull(),
                    ])->columns(2),
                
                Forms\Components\Section::make('👨‍👩‍👧‍👦 Data Orang Tua/Wali')
                    ->schema([
                        Forms\Components\TextInput::make('nama_ayah')
                            ->maxLength(255)
                            ->label('Nama Ayah'),
                        Forms\Components\TextInput::make('pekerjaan_ayah')
                            ->maxLength(255)
                            ->label('Pekerjaan Ayah'),
                        Forms\Components\TextInput::make('nama_ibu')
                            ->maxLength(255)
                            ->label('Nama Ibu'),
                        Forms\Components\TextInput::make('pekerjaan_ibu')
                            ->maxLength(255)
                            ->label('Pekerjaan Ibu'),
                        Forms\Components\TextInput::make('no_hp_ortu')
                            ->tel()
                            ->maxLength(255)
                            ->label('No. HP Orang Tua'),
                    ])->columns(2),
                
                Forms\Components\Section::make('🎓 Jenjang & Pendidikan Sebelumnya')
                    ->schema([
                        Forms\Components\Select::make('jenjang')
                            ->required()
                            ->options([
                                'SD' => 'SD (Sekolah Dasar)',
                                'SMP' => 'SMP (Sekolah Menengah Pertama)',
                                'SMA' => 'SMA (Sekolah Menengah Atas)',
                            ])
                            ->label('Jenjang yang Dituju'),
                        Forms\Components\TextInput::make('kelas_tujuan')
                            ->maxLength(255)
                            ->label('Kelas Tujuan'),
                        Forms\Components\TextInput::make('asal_sekolah')
                            ->maxLength(255)
                            ->label('Asal Sekolah')
                            ->columnSpanFull(),
                    ])->columns(2),
                
                Forms\Components\Section::make('📎 Dokumen Pendaftaran')
                    ->schema([
                        Forms\Components\FileUpload::make('foto_siswa')
                            ->image()
                            ->maxSize(2048)
                            ->directory('registrations/foto')
                            ->visibility('public')
                            ->label('Foto Siswa 3x4')
                            ->disabled(),
                        Forms\Components\FileUpload::make('akta_kelahiran')
                            ->maxSize(2048)
                            ->directory('registrations/akta')
                            ->visibility('public')
                            ->label('Akta Kelahiran')
                            ->disabled(),
                        Forms\Components\FileUpload::make('kartu_keluarga')
                            ->maxSize(2048)
                            ->directory('registrations/kk')
                            ->visibility('public')
                            ->label('Kartu Keluarga (KK)')
                            ->disabled(),
                        Forms\Components\FileUpload::make('ijazah_terakhir')
                            ->maxSize(2048)
                            ->directory('registrations/ijazah')
                            ->visibility('public')
                            ->label('Ijazah/Rapor Terakhir')
                            ->disabled(),
                    ])->columns(2),
                
                Forms\Components\Section::make('📝 Catatan & Status')
                    ->schema([
                        Forms\Components\Textarea::make('catatan_tambahan')
                            ->maxLength(65535)
                            ->label('Catatan Tambahan dari Siswa')
                            ->columnSpanFull()
                            ->disabled(),
                        Forms\Components\Select::make('status')
                            ->required()
                            ->options([
                                'pending' => 'Pending (Menunggu Review)',
                                'approved' => 'Approved (Diterima)',
                                'rejected' => 'Rejected (Ditolak)',
                            ])
                            ->default('pending')
                            ->label('Status Pendaftaran'),
                        Forms\Components\Textarea::make('catatan_admin')
                            ->maxLength(65535)
                            ->label('Catatan Admin')
                            ->placeholder('Tuliskan komentar atau alasan keputusan admin')
                            ->columnSpanFull(),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Lengkap'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->label('Email'),
                Tables\Columns\TextColumn::make('no_hp')
                    ->searchable()
                    ->label('No. HP'),
                Tables\Columns\TextColumn::make('jenjang')
                    ->sortable()
                    ->label('Jenjang'),
                Tables\Columns\TextColumn::make('kelas_tujuan')
                    ->label('Kelas'),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->label('Status'),
                Tables\Columns\IconColumn::make('foto_siswa')
                    ->boolean()
                    ->label('📷 Foto')
                    ->tooltip('Ada foto siswa'),
                Tables\Columns\IconColumn::make('akta_kelahiran')
                    ->boolean()
                    ->label('📄 Akta')
                    ->tooltip('Ada akta kelahiran'),
                Tables\Columns\IconColumn::make('kartu_keluarga')
                    ->boolean()
                    ->label('🪪 KK')
                    ->tooltip('Ada kartu keluarga'),
                Tables\Columns\IconColumn::make('ijazah_terakhir')
                    ->boolean()
                    ->label('🎓 Ijazah')
                    ->tooltip('Ada ijazah/rapor'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->label('Tanggal Daftar'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
                Tables\Filters\SelectFilter::make('jenjang')
                    ->options([
                        'SD' => 'SD',
                        'SMP' => 'SMP',
                        'SMA' => 'SMA',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Lihat Detail & Berkas'),
                Tables\Actions\EditAction::make()
                    ->label('Edit'),
                Tables\Actions\Action::make('download_files')
                    ->label('📥 Download Berkas')
                    ->icon('heroicon-o-download')
                    ->url(fn (Registration $record) => route('admin.registration.download-files', $record))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListRegistrations::route('/'),
            'create' => Pages\CreateRegistration::route('/create'),
            'edit' => Pages\EditRegistration::route('/{record}/edit'),
        ];
    }    
}
