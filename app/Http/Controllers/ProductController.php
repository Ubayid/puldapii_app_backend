<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function appendImageUrl(Product $p): Product
    {
        $p->image_url = $p->image
            ? asset('storage/' . ltrim($p->image, '/'))
            : null;

        return $p;
    }

    private function prepareAdvantages(Request $request): void
    {
        $advantages = $request->input('advantages');

        // Kalau dari form dikirim sebagai teks:
        // Ringkas, Mudah, Cocok hadiah
        if (is_string($advantages)) {
            $request->merge([
                'advantages' => collect(explode(',', $advantages))
                    ->map(fn ($item) => trim($item))
                    ->filter()
                    ->values()
                    ->all(),
            ]);
        }

        // Kalau dari form dikirim sebagai array:
        // advantages[]
        if (is_array($advantages)) {
            $request->merge([
                'advantages' => collect($advantages)
                    ->map(fn ($item) => trim((string) $item))
                    ->filter()
                    ->values()
                    ->all(),
            ]);
        }
    }

    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'badge' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:150'],

            'stock' => ['nullable', 'integer', 'min:0'],
            'stock_status' => ['nullable', 'in:tersedia,habis,pre_order'],

            'condition' => ['nullable', 'string', 'max:100'],
            'shipping_area' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'string', 'max:255'],

            'advantages' => ['nullable', 'array'],
            'advantages.*' => ['nullable', 'string', 'max:100'],

            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'service_hours' => ['nullable', 'string', 'max:255'],

            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $products = Product::query()
            ->latest()
            ->paginate($perPage);

        $products->getCollection()->transform(
            fn ($p) => $this->appendImageUrl($p)
        );

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $this->prepareAdvantages($request);

        $data = $request->validate($this->validationRules());

        $data['stock'] = $data['stock'] ?? 0;
        $data['stock_status'] = $data['stock_status'] ?? 'tersedia';
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product = Product::create($data);

        return redirect()
            ->route('admin.products.show', $product->id)
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $this->appendImageUrl($product);

        return view('admin.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->appendImageUrl($product);

        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $this->prepareAdvantages($request);

        $data = $request->validate(array_merge(
            $this->validationRules(),
            [
                'remove_image' => ['nullable', 'boolean'],
            ]
        ));

        $data['stock'] = $data['stock'] ?? 0;
        $data['stock_status'] = $data['stock_status'] ?? 'tersedia';
        $data['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        } elseif (!$request->boolean('remove_image')) {
            unset($data['image']);
        }

        unset($data['remove_image']);

        $product->update($data);

        return redirect()
            ->route('admin.products.show', $product->id)
            ->with('success', 'Produk berhasil diupdate.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}