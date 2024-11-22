<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PostResource\RelationManagers\AuthorsRelationManager;
use Filament\Forms;
use App\Models\Post;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Group;
use Filament\Tables;
use App\Models\Category;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Checkbox;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ColorPicker;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Forms\Components\MarkdownEditor;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\PostResource\Pages;
use App\Filament\Admin\Resources\PostResource\RelationManagers;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Create Post')
                    ->description('Create a post here')
                    //->aside()
                    ->schema([
                        //use methods for validation above rules
                        TextInput::make('title')->rules('')->required(),
                        TextInput::make('slug')->required()
                            ->minLength(4)
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                            

                        Select::make('category_id')
                            ->relationship('category','name')
                            ->searchable()
                            ->label('Category')
                            ->required(),
                        ColorPicker::make('color')->required(),   
                                                                                                            //2
                        MarkdownEditor::make('content')->required()->columnSpanFull(),//->columnSpan('full'),  
                ])->columnSpan(2)->columns(2),

                Group::make()->schema([
                    Section::make('Image')
                        ->collapsible(true)
                        ->schema([
                            //file upload
                            FileUpload::make('thumbnail')
                                ->disk('public')
                                ->directory('thumbnails'),
                            
                        
                    ])->columnSpan(1),
                    Section::make('Meta')->schema([
                        TagsInput::make('tags')->required(),
                        Checkbox::make('published'),
                    ]),
                    /*
                    Section::make('Authors')->schema([
                                //relationship name
                         CheckboxList::make('authors')->relationship('authors','name')
                    ]),
                    */
                ]),
                
            ])->columns(3);
                /*->columns([
                'default' => 1,
                'md' => 2,
                'lg' => 3,
                'xl'=> 4,
                ])
            */
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('thumbnail')
                    ->toggleable(),
                ColorColumn::make('color')
                    ->toggleable(),
                TextColumn::make('title')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('slug')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                //uses Post->category()
                TextColumn::make('category.name')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('tags')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                BooleanColumn::make('published')
                    ->toggleable(),
                TextColumn::make('updated_at')->label('Last updated at')
                    ->dateTime()    
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            AuthorsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
