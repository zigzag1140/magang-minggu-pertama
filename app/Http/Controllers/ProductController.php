<?php

namespace App\Http\Controllers;

//import model product
use App\Models\Product; 

//import return type View
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index() : View
    {
        //get all products
        $products = Product::latest()->paginate(10);

        //render view with products
        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    /**
     * 
     * @param mixed $request
     * @return RedirectResponse
     */

    public function store(Request $request): RedirectResponse
    {
        //validate form
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:20048',
            'title' => 'required|min:5',
            'description' => 'required|min:10',
            'price' => 'required|numeric:',
            'stock' => 'required|numeric:'
        ]);
    

    $image = $request->file('image');
    $image -> storeAs('products', $image->hashName());

    Product::create ([
        'image' => $image->hashName(),
        'title' => $request->title,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock
        ]);
    
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    /**
     * 
     * @param mixed     $id
     * @return view
     */

    public function show(string $id) : View
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact("product"));
    }

    /**
     * 
     * @param mixed $id
     * @return view
     */
    public function edit(string $id) : View
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact("product"));
    }

    /**
     * 
     * @param mixed $request
     * @param mixed $id
     * @return view
     */
    public function update(request $request, $id) : RedirectResponse
    {
        $request->validate ([
            'image' => 'image|mines:jpg,jpeg,png|max:2048',
            'title' => 'required|min:5',
            'description' => 'required|min:10',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ]);

        $product = Product::findOrFail($id);
        
        if ($request->hasFile('image')) {
            Storage::delete('products/' .$product->image);
            $image = $request->file('image');
            $image->storeAs('products', $image->hashName());

            $product->update([
                'image' => $image->hashName(),
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock
            ]);
        }
        else {
            $product->update([
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock
            ]);
        }
    return redirect()->route('products.index')->with(['success' => 'Data Berhasil Diubah!']);
    }

    /**
    *destroy
    *
    *@param mixed $id
    *@return RedirectResponse
    */
    public function destroy($id) : RedirectResponse
    {
	    $product = Product::findOrFail($id);
	    Storage::delete('products/' .$product->image);
	    $product->delete();
	    return redirect()->route('products.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
