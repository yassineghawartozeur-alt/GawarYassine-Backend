<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    private function blogAndTestimonialsData(): array
    {
        return [
            'posts' => Post::latest()->get(),
            'testimonials' => Testimonial::latest()->get(),
        ];
    }

    public function index()
    {
        return view('front.index', $this->blogAndTestimonialsData());
    }

    public function about()
    {
        return view('front.about', $this->blogAndTestimonialsData());
    }

    public function services()
    {
        return view('front.services', $this->blogAndTestimonialsData());
    }

    public function blog()
    {
        return view('front.blog', $this->blogAndTestimonialsData());
    }

    public function shop()
    {
        return view('front.shop');
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function cart(Request $request)
    {
        $cart = session()->get('cart', []);

        if ($request->filled('item') && $request->filled('price')) {
            $name = $request->query('item');
            $price = (float) $request->query('price');
            $img = $request->query('img', 'product-1.png');

            if (!in_array($img, ['product-1.png', 'product-2.png', 'product-3.png'], true)) {
                $img = 'product-1.png';
            }

            if (isset($cart[$name])) {
                $cart[$name]['qty'] += 1;
            } else {
                $cart[$name] = [
                    'name' => $name,
                    'price' => $price,
                    'img' => $img,
                    'qty' => 1,
                ];
            }

            session()->put('cart', $cart);
        }

        return view('front.cart', compact('cart'));
    }
}