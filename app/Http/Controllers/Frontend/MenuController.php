<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // Start building the query
        $query = Menu::query()->with('categories');

        // Filter by categories if any selected
        if ($request->has('categories') && is_array($request->categories)) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->whereIn('categories.id', $request->categories);
            });
        }

        // Apply search filter
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Apply price sorting
        if ($request->has('sort_price') && in_array($request->sort_price, ['asc', 'desc'])) {
            $query->orderBy('price', $request->sort_price);
        } else {
            // Default sorting if none selected
            $query->latest();
        }

        // Get paginated results - 6 items per page
        $menus = $query->paginate(6)->withQueryString();
        
        // Get all categories for the filter dropdown
        $categories = Category::all();

        // Get count of all menus for the alert
        $totalMenus = Menu::count();

        return view('menus.index', compact('menus', 'categories', 'totalMenus'));
    }

    public function show(Menu $menu)
    {
        // Get related products (products from the same categories, excluding the current one)
        $relatedMenus = Menu::whereHas('categories', function($query) use ($menu) {
            $query->whereIn('categories.id', $menu->categories->pluck('id'));
        })
        ->where('id', '!=', $menu->id)
        ->inRandomOrder()
        ->paginate(4); // Show 8 related products per page

        // If not enough related products, get random products
        if ($relatedMenus->count() < 1) {
            $relatedMenus = Menu::where('id', '!=', $menu->id)
                ->inRandomOrder()
                ->paginate(4);
        }

        return view('menus.show', compact('menu', 'relatedMenus'));
    }
}
