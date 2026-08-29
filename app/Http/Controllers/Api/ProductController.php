<?php
namespace App\Http\Controllers\Api;use App\Http\Controllers\Controller;use App\Models\Product;use Illuminate\Http\Request;
class ProductController extends Controller{public function index(Request $r){return Product::with(['brand','category'])->active()->latest()->paginate(24);}public function show(Product $product){abort_unless($product->is_active,404);return $product->load(['brand','category']);}}
