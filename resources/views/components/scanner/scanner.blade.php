<div id="scanner"
     data-opened
     @class([
         'bg-black',
         'fixed inset-0 invisible overflow-hidden pointer-fine:hidden size-full touch-manipulation select-none z-40',
         'data-[opened]:visible',
         'sm:pointer-coarse:hidden',
     ])>
    <div id="scanner-media"
         @class(['text-black/75', 'absolute inset-0 z-10'])>
        <video @class(['absolute object-cover size-full -z-10'])></video>
    </div>
    <div @class(['absolute flex flex-col inset-0 z-20'])>
        <div @class(['my-8 px-8'])>
            <p @class(['text-slate-300', 'text-center'])>{{ __('components/scanner.description.scanner') }}</p>
        </div>
        <div @class(['flex gap-8 h-12 justify-center px-8'])>
            <button id="edit-trigger"
                    type="button"
                    aria-label="{{ __('components/scanner.label.edit') }}"
                    @class([
                        'bg-sky-500',
                        'text-white',
                        'aspect-square cursor-pointer flex items-center h-full p-2 rounded-lg',
                    ])>
                <x-icon viewBox="0 0 24 24"
                        component="icon.edit" />
            </button>
            <button id="flash-trigger"
                    type="button"
                    aria-label="{{ __('components/scanner.label.flash') }}"
                    @class([
                        'bg-sky-500',
                        'text-white',
                        'aspect-square cursor-pointer flex items-center h-full p-2 rounded-lg',
                    ])>
                <x-icon viewBox="0 0 24 24"
                        component="icon.flash-on" />
            </button>
        </div>
        <div @class(['flex-1 p-8 mt-16'])>
            <div id="scanner-area"
                 @class(['aspect-16/9'])></div>
        </div>
    </div>
    <div id="scanner-result"
         @class([
             'bg-slate-200 dark:bg-slate-800',
             'absolute inset-0 mt-8 rounded-t-4xl translate-y-full z-20',
             'data-[opened]:translate-y-0',
             'transition-[translate] duration-250 ease-[cubic-bezier(0.5,_0,_0.25,_1)] delay-0',
         ])>
        <div @class(['flex h-12 items-center justify-center'])>
            <button type="button"
                    @class(['aspect-square h-full p-2'])>
                <x-icon component="icon.keyboard-arrow-down" />
            </button>
        </div>
        <div @class(['flex h-16 items-center justify-center mb-4 mt-8 px-8'])>
            <p @class(['font-bold'])>{{ __('components/scanner.description.result') }}</p>
        </div>
        <div @class(['size-full px-8'])>
            <div @class(['mb-8'])>
                <x-form id="product-scanner-result-form"
                        action="{{ $routeForm }}"
                        method="post">
                    <input id="product-scanner-result-barcode-field"
                           name="barcode"
                           type="text"
                           value=""
                           readonly
                           required
                           @class([
                               'bg-white dark:bg-black',
                               'font-bold h-16 rounded-2xl text-center text-xl tracking-[0.25rem] w-full',
                           ]) />
                </x-form>
            </div>
            <div>
                <x-button.primary form="product-scanner-result-form"
                                  type="submit"
                                  :text="__('inventory/user/product.button.submit.verify')" />
            </div>
        </div>
    </div>
</div>
