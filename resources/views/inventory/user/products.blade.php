<x-app :title="__('inventory/user/product.title.products')">
    <div @class(['mb-2 mt-16', 'sm:mt-4', 'lg:mt-0'])>
        <x-typography.heading level="1"
                              :content="__('inventory/user/product.heading.products')" />
    </div>
    <div @class(['mb-16 text-center'])>
        <p>{{ __('inventory/user/product.description.subheading.products') }}</p>
    </div>
    <nav @class([
        'bg-slate-100/25 dark:bg-slate-900/25',
        'backdrop-blur-lg flex h-12 mb-8 min-w-max -mx-4 px-8 py-2 sticky top-0 z-10',
    ])>
        <ul @class(['flex gap-8'])>
            <li @class(['flex'])>
                <ul @class(['flex gap-2'])>
                    <li>
                        <button type="button"
                                command="show-modal"
                                commandfor="searchbar-dialog"
                                @class([
                                    'focus:outline-sky-500',
                                    'hover:bg-black dark:hover:bg-white',
                                    'hover:text-white dark:hover:text-black',
                                    'aspect-square cursor-pointer flex h-full items-center justify-center rounded-lg',
                                    'focus:outline-1',
                                ])>
                            <div @class(['h-6'])>
                                <x-icon viewBox="0 0 24 24"
                                        component="icon.search" />
                            </div>
                        </button>
                    </li>
                    <li>
                        <button type="button"
                                aria-label="{{ __('components/filter.label.open') }}"
                                aria-controls="filter"
                                aria-expanded="false"
                                @class([
                                    'focus:outline-sky-500',
                                    'hover:bg-black dark:hover:bg-white',
                                    'hover:text-white dark:hover:text-black',
                                    'aspect-square cursor-pointer flex h-full items-center justify-center rounded-lg',
                                    'focus:outline-1',
                                ])>
                            <div @class(['h-6'])>
                                <x-icon viewBox="0 0 24 24"
                                        component="icon.tune" />
                            </div>
                        </button>
                    </li>
                </ul>
            </li>
            <li>
                <a href="{{ route('user.product.verify') }}"
                   @class([
                       'focus:outline-sky-500',
                       'hover:bg-sky-400 dark:hover:bg-sky-600',
                       'hover:text-white',
                       'aspect-square flex h-full items-center justify-center rounded-lg',
                       'focus:outline-1',
                   ])>
                    <div @class(['h-6'])>
                        <x-icon component="icon.add" />
                    </div>
                </a>
            </li>
            @if ($inventories->isNotEmpty())
                <li>
                    <button type="button"
                            command="show-modal"
                            commandfor="products-delete-dialog"
                            @class([
                                'focus:outline-sky-500',
                                'hover:bg-red-400 dark:hover:bg-red-600',
                                'hover:text-white',
                                'aspect-square cursor-pointer flex h-full items-center justify-center rounded-lg',
                                'focus:outline-1',
                            ])>
                        <div @class(['h-6'])>
                            <x-icon viewBox="0 0 24 24"
                                    component="icon.delete" />
                        </div>
                    </button>
                </li>
            @endif
        </ul>
    </nav>
    <x-layout.product.list>
        @if ($inventories->isEmpty())
            <div @class(['col-span-full flex h-32 items-center justify-center'])>
                <p @class(['text-center'])>{{ __('inventory/user/product.description.empty_products') }}</p>
            </div>
        @else
            @foreach ($inventories as $inventory)
                <div @class([
                    'shadow-slate-300 dark:shadow-black',
                    'rounded-2xl',
                    'hover:scale-[1.0125] hover:shadow-md',
                ])>
                    <x-card.product>
                        <a href="{{ route('user.product.edit', ['uuid' => $inventory->product->uuid]) }}"
                           @class(['flex flex-col gap-1 outline-none p-1'])>
                            <div @class(['flex gap-4 pr-2'])>
                                <div @class([
                                    'bg-slate-200 dark:bg-slate-800',
                                    'aspect-square h-24 p-1 rounded-xl',
                                ])>
                                    @if (!$inventory->product->image)
                                        <div @class(['p-6'])>
                                            <x-icon component="icon.photo-camera"
                                                    viewBox="0 0 24 24" />
                                        </div>
                                    @else
                                        <img src="{{ glideImage($inventory->product->image, 128) }}"
                                             alt=""
                                             @class(['object-contain p-2 size-full'])>
                                    @endif
                                </div>
                                <div @class(['flex flex-col gap-4 w-full'])>
                                    <div @class(['flex flex-col justify-between h-24'])>
                                        <div>
                                            <span @class(['font-bold'])>{{ $inventory->product->brand }}</span>
                                            <span @class(['line-clamp-1'])>{{ $inventory->product->name }}</span>
                                        </div>
                                        <div @class(['flex gap-2 items-center'])>
                                            <div @class(['aspect-square h-4'])>
                                                <x-icon viewBox="0 0 24 24"
                                                        component="icon.shelves" />
                                            </div>
                                            <span @class(['line-clamp-1 text-xs'])>{{ $inventory->storageArea?->name ? $inventory->storageArea?->name : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div @class([
                                'bg-slate-100 dark:bg-slate-900',
                                'divide-slate-400 dark:divide-slate-600',
                                'divide-x-1 flex h-8 p-2 rounded-xl w-full',
                            ])>
                                <div @class([
                                    'text-amber-500' => $inventory->is_running_low,
                                    'text-red-500' => $inventory->is_out,
                                    'flex gap-2 items-center pr-2 w-24',
                                ])>
                                    <div @class(['aspect-square h-full'])>
                                        <x-icon viewBox="0 0 24 24"
                                                component="icon.inventory" />
                                    </div>
                                    <span @class(['text-xs'])>{{ $inventory->quantity }}</span>
                                </div>
                                <div @class([
                                    'text-amber-500' => $inventory->is_expiring_soon,
                                    'text-red-500' => $inventory->is_expired,
                                    'flex gap-2 items-center pl-2',
                                ])>
                                    <div @class(['aspect-square h-full'])>
                                        <x-icon component="icon.calendar-clock" />
                                    </div>
                                    <span @class(['text-xs'])>{{ $inventory->expiration_date_format ? $inventory->expiration_date_format : '-' }}</span>
                                </div>
                            </div>
                        </a>
                    </x-card.product>
                </div>
            @endforeach
        @endif
        <x-modal.searchbar id="searchbar-dialog"
                           data-search-route="{{ route('user.products') }}"
                           :placeholder="__('inventory/user/product.searchbar.placeholder')" />
        <x-modal.dialog id="products-delete-dialog">
            <div @class(['flex flex-col my-8'])>
                <div>
                    <x-typography.heading level="1"
                                          :content="__('inventory/user/product.modal.products.heading')" />
                </div>
                <div @class(['my-4'])>
                    <div @class(['text-center'])>
                        <p>{{ __('inventory/user/product.modal.products.question') }}</p>
                    </div>
                    <div @class(['text-red-700 dark:text-red-300', 'text-center'])>
                        <p>{{ __('inventory/user/product.modal.products.warning') }}</p>
                    </div>
                    <ul @class(['list-disc mt-8 pl-4'])>
                        @foreach (__('inventory/user/product.modal.products.informations') as $information)
                            <li>{{ $information }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div>
                <x-form id="products-delete-form"
                        action="{{ route('user.products.delete') }}"
                        method="post" />
                <div @class(['flex gap-4'])>
                    <x-button.danger form="products-delete-form"
                                     type="submit"
                                     :text="__('inventory/user/product.button.submit.products.delete')" />
                    <x-button.secondary type="button"
                                        autofocus
                                        command="close"
                                        commandfor="products-delete-dialog"
                                        :text="__('inventory/user/product.modal.products.button.close')" />
                </div>
            </div>
        </x-modal.dialog>
    </x-layout.product.list>
    {{ $inventories->links('components.nav.pagination') }}
    <x-filter>
        <form id="filter-form"
              action="{{ route('user.products') }}"
              method="get">
            <div @class(['flex flex-col'])>
                @foreach (trans('inventory/user/product.filters.names') as $filter => $name)
                    <fieldset>
                        <legend @class([
                            'bg-white dark:bg-black',
                            'flex font-semibold h-12 items-center sticky top-0 w-full z-10',
                        ])>{{ $name }}</legend>
                        <div @class(['flex flex-col gap-4 p-4'])>
                            @foreach ($inventoriesFilter as $key => $value)
                                @if ($key === $filter)
                                    @foreach ($value as $id => $name)
                                        <x-form.input id="{{ $filter . '-' . $id }}-checkbox"
                                                      name="{{ $filter }}[]"
                                                      type="checkbox"
                                                      value="{{ $id }}"
                                                      :label="$name"
                                                      :checked="in_array($id, request($key, []))" />
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>
        </form>
    </x-filter>
</x-app>
