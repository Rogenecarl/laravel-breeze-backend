<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use App\Services\CategoryService;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProviderResource;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{

    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }


    /**
     * Category index Get all the categories with providers count
     */

     public function getProvidersByCategory(Categories $category)
    {
        // HOW IT WORKS:
        // 1. A request comes in for `/api/categories/dentists/providers`.
        // 2. Laravel sees the `dentists` slug in the URL.
        // 3. Because of Route-Model Binding, it finds the 'Dentists' category in your database.
        // 4. It injects the complete `Category` model into the `$category` variable.
        //    This `$category` object now has properties like `$category->id` (e.g., 3) and `$category->slug` ('dentists').

        // 5. Now, you pass the ID from the model to your service, which expects an integer.
        $providers = $this->categoryService->getProvidersByCategory($category->id);

        // 6. The rest of the code creates a consistent API response.
        $resource = ProviderResource::collection($providers);

        return response()->json([
            'data' => $resource,
            'message' => $providers->isEmpty()
                ? 'No providers found in this category.'
                : 'Providers retrieved successfully',
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    // app/Http/Controllers/CategoryController.php

    public function index()
    {
        $categories = $this->categoryService->getAllCategories();

        $resource = CategoryResource::collection($categories);

        return response()->json([
            'data' => $resource, // <-- Send the resource directly
            'message' => $categories->isEmpty()
                ? 'No categories found.'
                : 'Categories retrieved successfully',
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Categories::create($request->validated());

        return response()->json([
            'category' => new CategoryResource($category),
            'message' => 'Category created successfully',
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Categories $category)
    {
        return response()->json([
            'category' => new CategoryResource($category),
            'message' => 'Category retrieved successfully',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Categories $category)
    {

        $category->update($request->validated());

        return response()->json([
            'category' => new CategoryResource($category),
            'message' => 'Category updated successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categories $category)
    {
        $category->delete();

        return response()->json([
            "message" => "Category deleted successfully"
        ]);
    }
}
