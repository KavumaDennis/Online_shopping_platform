<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Models\GiftCard;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class AdminController extends Controller
{
    public function dashboard()
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        
        $stats = [
            'total_sales' => Order::where('status', 'delivered')->sum('total_amount'),
            'monthly_sales' => Order::where('status', 'delivered')
                                   ->where('created_at', '>=', $startOfMonth)
                                   ->sum('total_amount'),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'pending_tickets' => \App\Models\SupportTicket::where('status', 'open')->count(),
            'pending_returns' => \App\Models\ReturnInquiry::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        
        $topProducts = Product::withCount(['orderItems as sales_count' => function($query) {
            $query->select(\Illuminate\Support\Facades\DB::raw('sum(quantity)'));
        }])->orderByDesc('sales_count')->take(5)->get();

        return view('admin.dashboard.dashboard', compact('stats', 'recentOrders', 'topProducts'));
    }

    public function products()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image_url'] = $path;
        }
        unset($validated['image']);

        $product->create($validated);
        return redirect()->route('admin.products')->with('success', 'Product created successfully');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image_url'] = $path;
        }
        unset($validated['image']);

        $product->update($validated);
        return redirect()->route('admin.products')->with('success', 'Product updated successfully');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Product deleted successfully');
    }

    public function categories()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);
        return redirect()->route('admin.categories')->with('success', 'Category created successfully');
    }

    public function editCategory(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string'
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);
        return redirect()->route('admin.categories')->with('success', 'Category updated successfully');
    }

    public function deleteCategory(Category $category)
    {
        if ($category->products()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete category with associated products.');
        }
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Category deleted successfully');
    }

    public function orders()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|string']);
        
        $oldStatus = $order->status;
        $newStatus = $request->status;
        
        if ($oldStatus !== $newStatus) {
            $order->update(['status' => $newStatus]);

            $comments = [
                'pending' => 'Order is awaiting confirmation.',
                'processing' => 'Your order is being prepared and packed in our warehouse.',
                'shipped' => 'Great news! Your order has been handed over to our delivery partner and is on its way.',
                'delivered' => 'Package successfully delivered. We hope you enjoy your purchase!',
                'cancelled' => 'Unfortunately, this order has been cancelled and returned to the seller.',
                'failed' => 'Despite our attempt(s), our delivery agent was unable to deliver the item/order. Therefore, we have cancelled the item/order and returned it to the seller.'
            ];

            $comment = $comments[strtolower($newStatus)] ?? "Order status updated to {$newStatus}.";

            $order->statusHistories()->create([
                'status' => ucfirst($newStatus),
                'comment' => $comment
            ]);
        }

        return redirect()->back()->with('success', 'Order status updated and history recorded!');
    }

    public function showOrder(Order $order)
    {
        $order->load(['user', 'items.product', 'statusHistories' => function($query) {
            $query->latest();
        }]);
        return view('admin.orders.show', compact('order'));
    }

    public function tickets()
    {
        $tickets = \App\Models\SupportTicket::with('user')->latest()->paginate(15);
        return view('admin.tickets.index', compact('tickets'));
    }

    public function updateTicketStatus(Request $request, \App\Models\SupportTicket $ticket)
    {
        $request->validate(['status' => 'required|in:open,closed']);
        $ticket->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Ticket status updated successfully');
    }

    public function returns()
    {
        $returns = \App\Models\ReturnInquiry::with(['user', 'order', 'product'])->latest()->paginate(15);
        return view('admin.returns.index', compact('returns'));
    }

    public function updateReturnStatus(Request $request, \App\Models\ReturnInquiry $return)
    {
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $return->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Return inquiry status updated successfully');
    }

    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function toggleFeatured(Product $product)
    {
        $product->update(['is_featured' => !$product->is_featured]);
        return redirect()->back()->with('success', 'Product featured status toggled');
    }

    public function giftCards()
    {
        $giftCards = GiftCard::with('redeemer')->latest()->paginate(15);
        return view('admin.gift-cards.index', compact('giftCards'));
    }

    public function generateGiftCards(Request $request)
    {
        $request->validate([
            'count' => 'required|integer|min:1|max:100',
            'amount' => 'required|numeric|min:100',
        ]);

        for ($i = 0; $i < $request->count; $i++) {
            GiftCard::create([
                'code' => strtoupper(Str::random(16)),
                'amount' => $request->amount,
            ]);
        }

        return redirect()->back()->with('success', "{$request->count} gift card(s) generated successfully!");
    }
}
