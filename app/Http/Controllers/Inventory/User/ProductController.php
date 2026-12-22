<?php

namespace App\Http\Controllers\Inventory\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\FilterRequest;
use App\Http\Requests\Inventory\User\ProductRequest;
use App\Http\Requests\Inventory\User\ProductVerifyRequest;
use App\Models\Inventory\Category;
use App\Models\Inventory\Inventory;
use App\Models\Inventory\Product;
use App\Models\Inventory\StorageArea;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(FilterRequest $request): View|RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return $this->searchBy('name');
        }

        $filters = $request->validated();

        $inventories = $this->getPagination($filters, 30);

        $inventoriesFilter = $this->getFilters();

        if ($inventories->currentPage() > $inventories->lastPage()) {
            return redirect()->route('user.products', [
                ...$request->query(),
                'inventoriesFilter' => $inventoriesFilter,
                'page' => $inventories->lastPage()
            ]);
        }

        return view('inventory.user.products', [
            'inventories' => $inventories,
            'inventoriesFilter' => $inventoriesFilter,
        ]);
    }

    public function verify(): View
    {
        return view('inventory.user.product-verify');
    }

    public function verifyBarcode(ProductVerifyRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        session()->put('barcode', $credentials['barcode']);

        return redirect()->route('user.product.add');
    }

    public function add(): View|RedirectResponse
    {
        $barcode = session()->get('barcode');

        $product = Product::query()->where('barcode', $barcode)->first();

        if (!$barcode || !$product) {
            return redirect()->route('user.product.verify')->with([
                'status' => [
                    'error' => 'inventory/user/product.status.error.unlisted',
                ],
            ]);
        }

        $storageAreas = StorageArea::query()->where('user_id', Auth::id())
            ->orderBy('name')
            ->pluck('name', 'id');

        $product->setAttribute(
            'weight',
            $product->measure_value !== null && $product->measure_unit !== null
                ? $product->measure_value . ' ' . $product->measure_unit
                : null
        );

        return view('inventory.user.product-add', [
            'product' => $product,
            'storageAreas' => $storageAreas,
        ]);
    }

    public function create(ProductRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $product = Product::query()->where('uuid', request('uuid'))->firstOrFail();

        $inventory = Inventory::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('storage_area_id', $credentials['storage_area_id'])
            ->where('expiration_date', $credentials['expiration_date'])
            ->first();

        $quantity = $credentials['quantity'] * $product->unit_count;

        if ($inventory === null) {
            $quantity = $quantity;
        } else {
            $quantity = $quantity + $inventory->quantity;
        }

        DB::transaction(function () use ($credentials, $product, $quantity) {
            Inventory::query()
                ->updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'storage_area_id' => $credentials['storage_area_id'],
                        'user_id' => Auth::id(),
                        'expiration_date' => $credentials['expiration_date'],
                    ],
                    [
                        'quantity' => $quantity,
                    ],
                );
        });

        session()->forget('barcode');

        return redirect()->route('user.products')->with([
            'status' => [
                'success' => __(
                    'inventory/user/product.status.success.product_added',
                    ['name' => $product->name],
                ),
            ],
        ]);
    }

    public function edit(string $uuid): View
    {
        return view('inventory.user.product-edit', [
            'uuid' => $uuid,
        ]);
    }

    public function update() //: View|RedirectResponse
    {
        // update le produit ou fusionne (quantity) avec le même produit qui à le même storage ET la même date d'expiration
    }

    public function allDelete(): RedirectResponse
    {
        Inventory::query()
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->route('user.products')->with([
            'status' => [
                'success' => 'inventory/user/product.status.success.products_deleted',
            ],
        ]);
    }

    private function searchBy(string $option): JsonResponse
    {
        $products = Product::query()->whereHas('inventories', function ($query) {
            $userId = Auth::id();

            $query->where('user_id', $userId);
        })->get(['uuid', $option]);

        $products = $products->map(function ($product) {
            return [
                'url' => route('user.product.edit', ['uuid' => $product->uuid]),
                'label' => $product->name,
            ];
        });

        return response()->json([
            'route-add' => route('user.product.add'),
            'data' => $products,
        ]);
    }

    private function getFilters(): array
    {
        $brands = Product::query()
            ->whereHas('inventories', fn($query) => $query->where('user_id', Auth::id()))
            ->whereNotNull('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand', 'brand');

        $categories = Category::query()
            ->whereHas('products', function ($products) {
                $products->whereHas('inventories', fn($query) => $query->where('user_id', Auth::id()));
            })
            ->with('translations')
            ->get();

        $categories = [
            'uncategorized' => __('inventory/user/product.filters.options.categories.uncategorized')
        ] + $this->getCategoryTranslation($categories);

        $storageAreas = StorageArea::query()
            ->whereHas('inventories', fn($query) => $query->where('user_id', Auth::id()))
            ->orderBy('name')
            ->pluck('name', 'id');

        $storageAreas = [
            'unassigned' => __('inventory/user/product.filters.options.storage_areas.unassigned')
        ] + $storageAreas->all();

        $timeThreshold = 5;

        $expirationDate = [
            'undated' => __('inventory/user/product.filters.options.expiration_date.undated'),
            'today' => __('inventory/user/product.filters.options.expiration_date.today'),
            'soon' => trans_choice('inventory/user/product.filters.options.expiration_date.soon', $timeThreshold, ['time' => $timeThreshold]),
            'expired' => __('inventory/user/product.filters.options.expiration_date.expired'),
        ];

        return [
            'brands' => $brands->all(),
            'categories' => $categories,
            'storage_areas' => $storageAreas,
            'expiration_date' => $expirationDate,
        ];
    }

    private function getPagination(array $filters, int $count): LengthAwarePaginator
    {
        $inventories = Inventory::query()
            ->with('product.category', 'storageArea')
            ->where('user_id', Auth::id());

        $inventories->whereHas('product', function ($query) use ($filters) {
            $query->when(
                $filters['brands'] ?? [],
                fn($query, $brands) => $query->whereIn('brand', $brands)
            );

            $query->when(
                $filters['categories'] ?? [],
                fn($query, $categories) => $query->where(function ($query) use ($categories) {
                    $categorized = array_filter(
                        $categories,
                        fn($value) => $value !== 'uncategorized'
                    );

                    if ($categorized) {
                        $query->whereIn('category_id', $categorized);
                    }

                    if (in_array('uncategorized', $categories)) {
                        $query->orWhereNull('category_id');
                    }
                })
            );
        });

        $inventories->when(
            $filters['storage_areas'] ?? [],
            fn($query, $storageAreas) => $query->where(function ($query) use ($storageAreas) {
                $assignedStorageAreas = array_filter(
                    $storageAreas,
                    fn($value) => $value !== 'unassigned'
                );

                if ($assignedStorageAreas) {
                    $query->whereIn('storage_area_id', $assignedStorageAreas);
                }

                if (in_array('unassigned', $storageAreas)) {
                    $query->orWhereNull('storage_area_id');
                }
            })
        );

        $inventories->when(
            $filters['expiration_date'] ?? [],
            function ($query, $expirationDate) {
                $timeThreshold = 5;

                $query->where(
                    function ($query) use ($expirationDate, $timeThreshold) {
                        foreach ($expirationDate as $filter) {
                            switch ($filter) {
                                case 'undated':
                                    $query->orWhereNull('expiration_date');
                                    break;

                                case 'today':
                                    $query->orWhereToday('expiration_date');
                                    break;

                                case 'soon':
                                    $query->orWhereBetween('expiration_date', [today(), today()->addDays($timeThreshold)]);
                                    break;

                                case 'expired':
                                    $query->orWhereBeforeToday('expiration_date');
                                    break;
                            }
                        }
                    }
                );
            }
        );

        return $inventories->paginate($count)
            ->through(function ($inventory) {
                $inventory->is_out = $this->isStockOut($inventory);
                $inventory->is_running_low = $this->isStockRunningLow($inventory);
                $inventory->expiration_date_format = $this->getExpirationDateFormat($inventory);
                $inventory->is_expired = $this->isExpirationDateExpired($inventory);
                $inventory->is_expiring_soon = $this->isExpirationDateExpiringSoon($inventory);

                return $inventory;
            })
            ->withQueryString();
    }

    public function isStockOut(Inventory $inventory): bool
    {
        return $inventory->quantity === 0;
    }

    public function isStockRunningLow(Inventory $inventory): bool
    {
        $stockRunningLowThreshold = 1;

        return $inventory->quantity > 0 && $inventory->quantity <= $stockRunningLowThreshold;
    }

    public function getExpirationDateFormat(Inventory $inventory): string|null
    {
        $userLocale = Auth::user()->profile->locale;

        if (!$inventory?->expiration_date) {
            return null;
        }

        return $userLocale !== 'en_US'
            ? $inventory?->expiration_date->format('d / m / Y')
            : $inventory?->expiration_date->format('Y / m / d');
    }

    public function isExpirationDateExpired(Inventory $inventory): bool
    {
        return $inventory->expiration_date?->isBefore(today()) ?? false;
    }

    public function isExpirationDateExpiringSoon(Inventory $inventory): bool
    {
        $timeThreshold = 5;

        return $inventory->expiration_date?->betweenIncluded(today(), today()->addDays($timeThreshold)) ?? false;
    }

    private function getCategoryTranslation(Collection $categories): array
    {
        $userLocale = Auth::user()->profile->locale;

        $translations = $categories->mapWithKeys(function ($category) use ($userLocale) {
            $categoryTranslation = $category->translations->firstWhere('locale', $userLocale)?->name;
            $defaultTranslation = $category->translations->firstWhere('locale', 'en_US')?->name;

            return [
                $category->id => $categoryTranslation ?? $defaultTranslation,
            ];
        });

        $data = $translations->all();

        asort($data, SORT_NATURAL | SORT_FLAG_CASE);

        return $data;
    }
}
