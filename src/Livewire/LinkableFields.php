<?php

namespace Novius\LaravelLinkable\Livewire;

use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\View\View;
use LaravelLang\Locales\Facades\Locales;
use Livewire\Component;
use Novius\LaravelLinkable\Facades\Linkable as LinkableFacade;

/**
 * @property-read Schema $form
 */
class LinkableFields extends Component implements HasSchemas
{
    use InteractsWithForms;

    /**
     * @var array<int, string>
     */
    public array $linkableClasses = [];

    public ?string $locale = null;

    public ?string $initState = null;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->data['locale'] = $this->locale;

        if ($this->initState !== null) {
            $infos = explode(':', $this->initState);

            if (count($infos) >= 2) {
                $this->data['group'] = $infos[0];
                $this->data['item'] = $infos[1];

                if (count($infos) >= 3) {
                    $this->data['locale'] = $infos[2];
                }
            }
        }

        $this->form->fill($this->data);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FusedGroup::make([
                    Select::make('group')
                        ->label('')
                        ->placeholder(trans('laravel-linkable::linkable.placeholder_group'))
                        ->options(LinkableFacade::groups($this->linkableClasses))
                        ->reactive(),

                    Select::make('locale')
                        ->label('')
                        ->placeholder(trans('laravel-linkable::linkable.placeholder_locale'))
                        ->hidden(Locales::installed()->count() < 2 || config('laravel-linkable.disable_localization'))
                        ->options(Locales::installed()->pluck('localized', 'code')->toArray())
                        ->reactive(),

                    Select::make('item')
                        ->label('')
                        ->placeholder(trans('laravel-linkable::linkable.placeholder_item'))
                        ->searchable()
                        ->getSearchResultsUsing(function (Get $get, string $search) {
                            $group = $get('group');
                            $locale = $get('locale');

                            if ($group === null) {
                                return [];
                            }

                            if ($group === 'route') {
                                return LinkableFacade::links(['route'])
                                    ->filter(fn ($item) => Str::contains($item['label'], $search))
                                    ->mapWithKeys(fn ($item) => [
                                        $item['type'].':'.$item['id'] => $item['label'],
                                    ])
                                    ->toArray();
                            }

                            if (! $this->isLinkableGroup($group)) {
                                return [];
                            }

                            $model = new $group;

                            if (! $model instanceof Model || ! method_exists($model, 'linkableConfig')) {
                                return [];
                            }
                            $config = $model->linkableConfig();

                            if ($config === null) {
                                return [];
                            }

                            $query = $config->optionsQuery ? $config->optionsQuery->call($model, $model::query()) : $model::query();

                            if ($locale !== null && LinkableFacade::getModelLocaleColumn($model) !== null) {
                                $query->withLocale($locale);
                            }
                            $query->where(function (Builder $query) use ($search, $config) {
                                foreach ($config->optionSearch as $column) {
                                    $query->orWhere($column, 'like', "%{$search}%");
                                }
                            });

                            return $query->get()
                                ->mapWithKeys(function (Model $item) use ($config) {
                                    $label = is_callable($config->optionLabel) ? call_user_func($config->optionLabel, $item) : $item->{$config->optionLabel};

                                    return [$item->{$item->getKeyName()} => $label];
                                })
                                ->toArray();
                        })
                        ->getOptionLabelUsing(function (Get $get, $value) {
                            $group = $get('group');

                            if ($group === null) {
                                return null;
                            }

                            if ($group === 'route') {
                                return LinkableFacade::links(['route'])
                                    ->firstWhere('id', $value)['label'] ?? null;
                            }

                            if (! $this->isLinkableGroup($group)) {
                                return null;
                            }

                            $model = new $group;

                            if (! $model instanceof Model || ! method_exists($model, 'linkableConfig')) {
                                return null;
                            }
                            $config = $model->linkableConfig();

                            if ($config === null) {
                                return null;
                            }

                            $model = $model::query()->find($value);

                            if ($model === null) {
                                return null;
                            }

                            return is_callable($config->optionLabel) ? call_user_func($config->optionLabel, $model) : $model->{$config->optionLabel};
                        })
                        ->afterStateUpdated(function (Get $get, $state) {
                            $item = implode(':', array_filter([$get('group'), $state, $get('locale')]));
                            $this->dispatch('linkable-selected', item: $item);
                        })
                        ->reactive(),
                ]),
            ])
            ->statePath('data');
    }

    /**
     * Whether a group sent by the form is a linkable model offered by the field: the class is instantiated next.
     */
    protected function isLinkableGroup(string $group): bool
    {
        return LinkableFacade::models()->contains($group)
            && (empty($this->linkableClasses) || in_array($group, $this->linkableClasses, true));
    }

    public function render(): View
    {
        return view('laravel-linkable::linkable-fields');
    }
}
