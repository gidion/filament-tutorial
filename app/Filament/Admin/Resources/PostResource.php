<?php

namespace App\Filament\Admin\Resources;

use Filament\Forms;
use App\Models\Post;
use Filament\Tables;
use App\Models\Category;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Filament\Forms\Components\Tabs;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Navigation\NavigationGroup;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ColorPicker;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\MarkdownEditor;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\PostResource\Pages;
use App\Filament\Admin\Resources\PostResource\RelationManagers;
use App\Filament\Admin\Resources\PostResource\RelationManagers\AuthorsRelationManager;
use App\Filament\Admin\Resources\PostResource\RelationManagers\CommentsRelationManager;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Blog';

    protected static ?int $navigationSort = 1;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Create New Post')->Tabs([
                    Tab::make('Info')
                        ->icon('heroicon-m-inbox')
                        ->iconPosition(IconPosition::After)
                        ->schema([
                            \LaraZeus\Popover\Form\PopoverForm::make('title')
                            ->label('Author')
                            ->trigger('hover')
                            ->placement('bottom') 
                            ->popOverMaxWidth('none')
                            ->content(function($record) use($form)
                                {
                                    return new HtmlString(
                                  '<div class="row" style="width: 300px; margin: 1%;">' .	
                                            '<div class="col-12">'.
                                                '<b>Author Name: </b>'. $form->getRecord()->authors->first()->name . 
                                            '</div> <br>'.
                                            '<div class="col-12">'.
                                                '<b>Author email: </b> '. $form->getRecord()->authors->first()->email
                                            .'</div>'
                                        . '</div>');
                                    
                                }
                            )
                                    ,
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
                    ]),
                    Tab::make('Content')
                        ->schema([
                        MarkdownEditor::make('content')->required()->columnSpanFull(),//->columnSpan('full'),
                    ]),
                    Tab::make('Image')
                        ->schema([
                        FileUpload::make('thumbnail')
                            ->disk('public')
                            ->directory('thumbnails'),
                    ]),
                ])->columnSpanFull()->activeTab(1)->persistTabInQueryString(),
                /*
                Section::make('Create Post')
                    ->description('Create a post here')
                    //->aside()
                    ->schema([                                                                                                         //2
                          
                ])->columnSpan(2)->columns(2),
                */
                Group::make()->schema([
                    /*
                    Section::make('Image')
                        ->collapsible(true)
                        ->schema([
                            //file upload
                            FileUpload::make('thumbnail')
                                ->disk('public')
                                ->directory('thumbnails'),
                            
                        
                    ])->columnSpan(1),
                    */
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
                    ->toggleable()
                    ->badge()
                    ->color(function (string $state): string {
                        return match ($state) {
                            'Livewire' => 'danger',
                            'Laravel'=> 'success',
                            default => '',
                        };
                    }),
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
                /*
                            //label
                Filter::make('Published Posts')->query(
                    function (Builder $query) { 
                        return $query->where('published', true);
                    }
                ),
                */
                //for boolean based filtering and such
                TernaryFilter::make('published'),
                SelectFilter::make('category_id')
                    //->options(Category::all()
                    //    ->pluck('name','id')  
                    //)
                    ->relationship('category', 'name')
                    ->multiple()
                    ->preload()
                    ->label('Categories')
                ,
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
            CommentsRelationManager::class,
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
