<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRestaurantRequest;
use App\Http\Requests\Admin\UpdateRestaurantRequest;
use App\Models\Branch;
use App\Models\Language;
use App\Models\Restaurant;
use App\Models\User;
use App\Notifications\RestaurantOwnerAccountCreated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    /**
     * Full page shell for the restaurants management screen.
     * The table itself is fetched separately via the table() endpoint.
     */
    public function index(): View
    {
        $languages = Language::orderBy('name')->get();

        return view('admin.restaurants.index', compact('languages'));
    }

    /**
     * Renders ONLY the table partial (no layout). Called via AJAX on
     * initial load, on search/filter/pagination, and after any CRUD action.
     */
    public function table(Request $request): View
    {
        $query = Restaurant::query()
            ->with(['owner', 'branches'])
            ->withCount('branches');

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('owner', function ($ownerQuery) use ($search) {
                        $ownerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $restaurants = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.restaurants.partials.table', compact('restaurants'));
    }

    /**
     * Renders ONLY the edit modal partial (no layout), pre-filled with the
     * restaurant's current data, for injection into the DOM via AJAX.
     */
    public function editModal(Restaurant $restaurant): View
    {
        $restaurant->load(['owner', 'branches', 'languages']);
        $languages = Language::orderBy('name')->get();
        $selectedLanguageIds = $restaurant->languages->pluck('id')->all();
        $defaultLanguageId = optional($restaurant->defaultLanguage())->id;

        return view('admin.restaurants.partials.edit_modal', compact(
            'restaurant',
            'languages',
            'selectedLanguageIds',
            'defaultLanguageId'
        ));
    }

    public function store(StoreRestaurantRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($data, $request) {
                // 1. Create the owner user account with a random, unusable
                //    password. The owner sets their real password via the
                //    emailed reset link.
                $owner = User::create([
                    'name'     => $data['owner_name'],
                    'email'    => $data['owner_email'],
                    'phone'    => $data['owner_phone'] ?? null,
                    'locale'   => $data['default_locale'],
                    'password' => Hash::make(Str::random(32)),
                ]);

                // 2. Create the restaurant.
                $restaurant = Restaurant::create([
                    'owner_id'        => $owner->id,
                    'name'            => $data['name'],
                    'slug'            => $data['slug'] ?: $this->uniqueSlug($data['name']),
                    'primary_color'   => $data['primary_color'] ?? null,
                    'secondary_color' => $data['secondary_color'] ?? null,
                    'currency'        => strtoupper($data['currency']),
                    'default_locale'  => $data['default_locale'],
                    'status'          => $data['status'],
                ]);

                if ($request->hasFile('logo')) {
                    $restaurant->logo_path = $request->file('logo')->store('restaurants/logos', 'public');
                    $restaurant->save();
                }

                // 3. Languages.
                $this->syncLanguages($restaurant, $data['languages'], (int) $data['default_language']);

                // 4. Branches.
                $this->createBranches($restaurant, $data['branches']);

                // 5. Email the owner a link to set their password.
                $token = Password::broker()->createToken($owner);
                $resetUrl = url(route('password.reset', ['token' => $token, 'email' => $owner->email], false));
                $owner->notify(new RestaurantOwnerAccountCreated($restaurant->name, $resetUrl));
            });
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Could not create the restaurant. Please try again.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Restaurant created successfully. The owner has been emailed a link to set their password.',
        ]);
    }

    public function update(UpdateRestaurantRequest $request, Restaurant $restaurant): JsonResponse
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($data, $request, $restaurant) {
                // 1. Update owner details.
                $restaurant->owner()->update([
                    'name'  => $data['owner_name'],
                    'email' => $data['owner_email'],
                    'phone' => $data['owner_phone'] ?? null,
                ]);

                // 2. Update restaurant fields.
                $restaurant->fill([
                    'name'            => $data['name'],
                    'slug'            => $data['slug'] ?: $restaurant->slug,
                    'primary_color'   => $data['primary_color'] ?? null,
                    'secondary_color' => $data['secondary_color'] ?? null,
                    'currency'        => strtoupper($data['currency']),
                    'default_locale'  => $data['default_locale'],
                    'status'          => $data['status'],
                ]);

                if ($request->hasFile('logo')) {
                    if ($restaurant->logo_path) {
                        Storage::disk('public')->delete($restaurant->logo_path);
                    }
                    $restaurant->logo_path = $request->file('logo')->store('restaurants/logos', 'public');
                }

                $restaurant->save();

                // 3. Languages.
                $this->syncLanguages($restaurant, $data['languages'], (int) $data['default_language']);

                // 4. Branches: update existing, create new, soft-delete removed.
                $this->syncBranches($restaurant, $data['branches'], $data['deleted_branches'] ?? []);
            });
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Could not update the restaurant. Please try again.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Restaurant updated successfully.',
        ]);
    }

    public function destroy(Restaurant $restaurant): JsonResponse
    {
        try {
            DB::transaction(function () use ($restaurant) {
                $restaurant->branches()->delete(); // soft delete
                $restaurant->delete(); // soft delete
            });
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Could not delete the restaurant. Please try again.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Restaurant deleted successfully.',
        ]);
    }

    public function updateStatus(Request $request, Restaurant $restaurant): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'in:active,suspended'],
        ]);

        $restaurant->update(['status' => $request->input('status')]);

        return response()->json([
            'success' => true,
            'message' => "Restaurant marked as {$restaurant->status}.",
            'status'  => $restaurant->status,
        ]);
    }

    /**
     * Replace the restaurant's languages with the given set and mark exactly
     * one of them as the default.
     */
    private function syncLanguages(Restaurant $restaurant, array $languageIds, int $defaultLanguageId): void
    {
        $restaurant->restaurantLanguages()->delete();

        $rows = collect($languageIds)->map(fn ($languageId) => [
            'restaurant_id' => $restaurant->id,
            'language_id'   => (int) $languageId,
            'is_default'    => (int) $languageId === $defaultLanguageId,
            'created_at'    => now(),
            'updated_at'    => now(),
        ])->all();

        DB::table('restaurant_languages')->insert($rows);
    }

    private function createBranches(Restaurant $restaurant, array $branches): void
    {
        foreach ($branches as $branch) {
            $restaurant->branches()->create([
                'name'            => $branch['name'],
                'slug'            => $this->uniqueBranchSlug($restaurant, $branch['name']),
                'address'         => $branch['address'] ?? null,
                'city'            => $branch['city'] ?? null,
                'state'           => $branch['state'] ?? null,
                'country'         => $branch['country'] ?? null,
                'phone'           => $branch['phone'] ?? null,
                'whatsapp_number' => $branch['whatsapp_number'],
                'email'           => $branch['email'] ?? null,
                'qr_token'        => Str::random(40),
                'status'          => $branch['status'] ?? 'active',
            ]);
        }
    }

    private function syncBranches(Restaurant $restaurant, array $branches, array $deletedBranchIds): void
    {
        if (! empty($deletedBranchIds)) {
            Branch::whereIn('id', $deletedBranchIds)
                ->where('restaurant_id', $restaurant->id)
                ->delete(); // soft delete
        }

        foreach ($branches as $branch) {
            if (! empty($branch['id'])) {
                Branch::where('id', $branch['id'])
                    ->where('restaurant_id', $restaurant->id)
                    ->update([
                        'name'            => $branch['name'],
                        'address'         => $branch['address'] ?? null,
                        'city'            => $branch['city'] ?? null,
                        'state'           => $branch['state'] ?? null,
                        'country'         => $branch['country'] ?? null,
                        'phone'           => $branch['phone'] ?? null,
                        'whatsapp_number' => $branch['whatsapp_number'],
                        'email'           => $branch['email'] ?? null,
                        'status'          => $branch['status'] ?? 'active',
                    ]);

                continue;
            }

            $restaurant->branches()->create([
                'name'            => $branch['name'],
                'slug'            => $this->uniqueBranchSlug($restaurant, $branch['name']),
                'address'         => $branch['address'] ?? null,
                'city'            => $branch['city'] ?? null,
                'state'           => $branch['state'] ?? null,
                'country'         => $branch['country'] ?? null,
                'phone'           => $branch['phone'] ?? null,
                'whatsapp_number' => $branch['whatsapp_number'],
                'email'           => $branch['email'] ?? null,
                'qr_token'        => Str::random(40),
                'status'          => $branch['status'] ?? 'active',
            ]);
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (Restaurant::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function uniqueBranchSlug(Restaurant $restaurant, string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (Branch::withTrashed()->where('restaurant_id', $restaurant->id)->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
