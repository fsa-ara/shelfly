<x-app :title="__('inventory/user/product.title.verify_product')">
    <div @class(['px-4', 'sm:flex sm:flex-col sm:items-center'])>
        <div @class(['sm:w-2/3', 'lg:w-1/2'])>
            <div @class(['mb-2 mt-16', 'sm:mt-4', 'lg:mt-0'])>
                <x-typography.heading level="1"
                                      :content="__('inventory/user/product.heading.verify_product')" />
            </div>
            <div @class(['mb-16 text-center'])>
                <p @class(['pointer-fine:hidden', 'sm:pointer-coarse:hidden'])>{{ __('inventory/user/product.description.subheading.verify_product.mobile') }}</p>
                <p @class(['max-sm:pointer-coarse:hidden'])>{{ __('inventory/user/product.description.subheading.verify_product.default') }}</p>
            </div>
            <div @class([
                'mb-16 mx-auto overflow-hidden rounded-2xl w-fit',
                'max-sm:pointer-coarse:hidden',
            ])>
                <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ route('user.product.verify') }}&margin=24&bgcolor=fff&color=314158"
                     alt=""
                     @class(['block dark:hidden']) />
                <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ route('user.product.verify') }}&margin=24&bgcolor=000&color=CAD5E2"
                     alt=""
                     @class(['hidden dark:block']) />
            </div>
            <div @class(['sm:mx-auto sm:w-2/3'])>
                <div @class(['mb-8'])>
                    <x-form id="product-verify-form"
                            action="{{ route('user.product.verify.barcode') }}"
                            method="post">
                        <div @class(['flex gap-4 mb-4'])>
                            <div @class(['flex-1'])>
                                <x-form.input id="product-barcode-field"
                                              name="barcode"
                                              type="text"
                                              value="{{ old('barcode') }}"
                                              required
                                              :label="__('inventory/user/product.input.label.barcode')"
                                              :isInvalid="$errors->has('barcode')" />
                            </div>
                            <div @class(['h-12', 'pointer-fine:hidden', 'sm:pointer-coarse:hidden'])>
                                <button id="scanner-trigger"
                                        type="button"
                                        aria-label="{{ __('components/scanner.label.active') }}"
                                        @class([
                                            'focus:outline-sky-500',
                                            'bg-slate-500 dark:bg-slate-700',
                                            'text-white',
                                            'aspect-square cursor-pointer flex h-full items-center justify-center rounded-lg',
                                            'focus:outline-1',
                                        ])>
                                    <div @class(['h-6'])>
                                        <x-icon component="icon.barcode-scanner" />
                                    </div>
                                </button>
                            </div>
                        </div>
                        <div @class(['min-h-8'])>
                            @foreach ($errors->keys() as $key)
                                <x-form.error :type="$key" />
                            @endforeach
                        </div>
                    </x-form>
                    <x-scanner :routeForm="route('user.product.verify.barcode')" />
                </div>
            </div>
            <div @class(['sm:mx-auto sm:w-2/3'])>
                <x-button.primary form="product-verify-form"
                                  type="submit"
                                  :text="__('inventory/user/product.button.submit.verify')" />
            </div>
            <div @class(['flex justify-center mt-8', 'max-sm:mb-16'])>
                <a href="{{ route('user.products') }}"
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
    </div>
</x-app>
