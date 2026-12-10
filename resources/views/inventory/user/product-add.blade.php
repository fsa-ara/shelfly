<x-app :title="__('inventory/user/product.title.add_product')">
    <div @class(['px-4', 'sm:flex sm:flex-col sm:items-center'])>
        <div @class(['sm:w-1/2', 'lg:w-1/2'])>
            <div @class(['mb-2 mt-16', 'sm:mt-4', 'lg:mt-0'])>
                <x-typography.heading level="1"
                                      :content="__('inventory/user/product.title.add_product')" />
            </div>
            <div @class(['flex flex-col gap-2 mb-16 text-center'])>
                <p>{{ __('inventory/user/product.description.subheading.add_product.main') }}</p>
                <p @class(['text-amber-600 dark:text-amber-400', 'text-xs'])>{{ __('inventory/user/product.description.subheading.add_product.warning') }}</p>
            </div>
            <div @class([
                'bg-slate-200 dark:bg-slate-800',
                'aspect-square mx-auto rounded-4xl size-48',
            ])>
                @if (!$product->image)
                    <div @class(['p-12'])>
                        <x-icon component="icon.photo-camera"
                                viewBox="0 0 24 24" />
                    </div>
                @else
                    <img src="{{ glideImage($product->image, 256) }}"
                         @class(['object-contain p-4 size-full'])>
                @endif
            </div>
            <div @class(['flex flex-col mb-16 mt-8'])>
                <span @class(['font-bold mb-2 text-center'])>{{ $product->brand }}</span>
                <span @class(['text-center'])>{{ $product->name }}</span>
                <div @class(['flex flex-wrap justify-center gap-4 mt-8'])>
                    <span @class([
                        'bg-white dark:bg-black',
                        'flex flex-1 gap-4 items-center max-w-fit pl-4 pr-6 py-2 rounded-full',
                        'hidden' => !$product->unit_count,
                    ])>
                        <div @class(['aspect-square h-8 p-1'])>
                            <x-icon viewBox="0 0 24 24"
                                    component="icon.package" />
                        </div>
                        {{ $product->unit_count }}
                    </span>
                    <span @class([
                        'bg-white dark:bg-black',
                        'flex flex-1 gap-4 items-center max-w-fit pl-4 pr-6 py-2 rounded-full',
                        'hidden' => !$product->weight,
                    ])>
                        <div @class(['aspect-square h-8 p-1'])>
                            <x-icon viewBox="0 0 24 24"
                                    component="icon.balance" />
                        </div>
                        {{ $product->weight }}
                    </span>
                </div>
            </div>
            <div>
                <x-form id="product-add-form"
                        action="{{ route('user.product.create', ['uuid' => $product->uuid]) }}"
                        method="post">
                    <div @class(['flex flex-col gap-4 mb-4'])>
                        <div @class(['flex gap-4'])>
                            <div @class(['flex-1'])>
                                <x-form.input id="product-quantity-field"
                                              name="quantity"
                                              type="number"
                                              value="1"
                                              min="1"
                                              required
                                              :label="__('inventory/user/product.input.label.quantity')"
                                              :isInvalid="$errors->has('quantity')" />
                            </div>
                            <div @class(['flex-2'])>
                                <x-form.input id="product-expiration-date-field"
                                              name="expiration_date"
                                              type="date"
                                              value=""
                                              min="{{ today()->format('Y-m-d') }}"
                                              :label="__('inventory/user/product.input.label.expiration_date')"
                                              :isInvalid="$errors->has('expiration_date')" />
                            </div>
                        </div>
                        <div>
                            <x-form.select id="product-storage-area-select"
                                           name="storage_area"
                                           :label="__('inventory/user/product.input.label.storage_area')"
                                           :isInvalid="$errors->has('storage_area')">
                                <option value="">-</option>
                                @foreach ($storageAreas as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div @class(['min-h-8'])>
                            @foreach ($errors->keys() as $key)
                                <x-form.error :type="$key" />
                            @endforeach
                        </div>
                    </div>
                </x-form>
            </div>
        </div>
        <div>
            <x-button.primary form="product-add-form"
                              type="submit"
                              :text="__('inventory/user/product.button.submit.add_product')" />
        </div>
        <div @class(['flex justify-center mb-16 mt-8'])>
            <a href="{{ route('user.product.verify') }}"
               @class([
                   'border-slate-700 dark:border-slate-300',
                   'focus:outline-sky-500',
                   'hover:bg-slate-700 dark:hover:bg-slate-300',
                   'hover:text-slate-300 dark:hover:text-slate-700',
                   'aspect-square border flex h-12 items-center justify-center rounded-full',
                   'focus:outline-1 focus:outline-offset-2',
               ])>
                <div @class(['h-6'])>
                    <x-icon component="icon.arrow-back" />
                </div>
            </a>
        </div>
    </div>
</x-app>
