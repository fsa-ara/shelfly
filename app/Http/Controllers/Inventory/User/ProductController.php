<?php

namespace App\Http\Controllers\Inventory\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\FilterRequest;
use App\Http\Requests\Inventory\User\ProductVerifyRequest;
use App\Models\Inventory\Category;
use App\Models\Inventory\Inventory;
use App\Models\Inventory\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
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

        return redirect()->route('user.product.add')->withInput([
            'barcode' => $credentials['barcode']
        ]);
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
        $brands = Product::query()->whereHas('inventories', fn($query) => $query->where('user_id', Auth::id()))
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

        $timeThreshold = 5;

        $expirationDate = [
            'today' => __('inventory/user/product.filters.options.expiration_date.today'),
            'soon' => trans_choice('inventory/user/product.filters.options.expiration_date.soon', $timeThreshold, ['time' => $timeThreshold]),
            'expired' => __('inventory/user/product.filters.options.expiration_date.expired'),
        ];

        $storageArea = Inventory::query()->where('user_id', Auth::id())
            ->whereNotNull('storage_area')
            ->distinct()
            ->orderBy('storage_area')
            ->pluck('storage_area', 'storage_area');

        return [
            'brands' => $brands->all(),
            'categories' => $this->getCategoryTranslation($categories),
            'expiration_date' => $expirationDate,
            'storage_area' => $storageArea->all(),
        ];
    }

    private function getPagination(array $filters, int $count): LengthAwarePaginator
    {
        $inventories = Inventory::query()
            ->with('product.category')
            ->where('user_id', Auth::id());

        $inventories->whereHas('product', function ($query) use ($filters) {
            $query->when(
                $filters['brands'] ?? [],
                fn($query, $brands) => $query->whereIn('brand', $brands)
            );

            $query->when(
                $filters['categories'] ?? [],
                fn($query, $categories) => $query->whereIn('category_id', $categories)
            );
        });

        $inventories->when(
            $filters['storage_area'] ?? [],
            fn($query, $storageAreas) => $query->whereIn('storage_area', $storageAreas)
        )->when(
            $filters['expiration_date'] ?? [],
            function ($query, $expirationDate) {
                $timeThreshold = 5;

                foreach ($expirationDate as $filter) {
                    switch ($filter) {
                        case 'today':
                            $query->whereToday('expiration_date');
                            break;

                        case 'soon':
                            $query->whereBetween('expiration_date', [today(), today()->addDays($timeThreshold)]);
                            break;

                        case 'expired':
                            $query->whereBeforeToday('expiration_date');
                            break;
                    }
                }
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

    public function getExpirationDateFormat(Inventory $inventory): string
    {
        $userLocale = Auth::user()->profile->locale;

        return $userLocale !== 'en_US'
            ? $inventory->expiration_date->format('d / m / Y')
            : $inventory->expiration_date->format('Y / m / d');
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
