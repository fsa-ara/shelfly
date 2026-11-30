@if (!auth()->user()->role->admin)
    <x-sidebar.nav.heading :content="__('components/sidebar.auth.section.inventory')" />
    <nav @class(['my-2'])>
        <ul>
            <li>
                <x-sidebar.nav.link :aria-label="__('components/sidebar.auth.link.products.label')"
                                    route="user.products"
                                    :text="__('components/sidebar.auth.link.products.text')"
                                    icon="icon.grocery" />
            </li>
        </ul>
    </nav>
@endif
