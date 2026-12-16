@extends('front.layout.layout')

@section('title', 'Panier')

@section('content')
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Panier</h1>
                        <p class="mb-4">Sélectionnez vos articles et ajustez les quantités - Meubles Tozeur.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="{{ asset('furni/images/couch.png') }}" class="img-fluid" alt="Panier Meubles Tozeur">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="mb-4 d-flex flex-wrap gap-2">
                <a href="{{ route('front.cart', ['item' => 'Fauteuil Bois', 'price' => 420, 'img' => 'product-1.png']) }}" class="btn btn-sm btn-outline-dark">+ Fauteuil Bois (420 TND)</a>
                <a href="{{ route('front.cart', ['item' => 'Siège Moderne', 'price' => 580, 'img' => 'product-2.png']) }}" class="btn btn-sm btn-outline-dark">+ Siège Moderne (580 TND)</a>
                <a href="{{ route('front.cart', ['item' => 'Chaise Salon', 'price' => 350, 'img' => 'product-3.png']) }}" class="btn btn-sm btn-outline-dark">+ Chaise Salon (350 TND)</a>
            </div>

            <div class="row mb-5">
                <div class="col-md-12">
                    <div class="site-blocks-table">
                        <table class="table table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th class="product-thumbnail">Image</th>
                                    <th class="product-name">Produit</th>
                                    <th class="product-price">Prix unitaire</th>
                                    <th class="product-quantity">Quantité</th>
                                    <th class="product-total">Total</th>
                                    <th class="product-remove">Retirer</th>
                                </tr>
                            </thead>
                            <tbody id="cart-items-body">
                                @php $initialSubtotal = 0; @endphp
                                @forelse($cart ?? [] as $item)
                                    @php
                                        $lineTotal = $item['price'] * $item['qty'];
                                        $initialSubtotal += $lineTotal;
                                    @endphp
                                    <tr data-unit-price="{{ $item['price'] }}">
                                        <td>
                                            <img src="{{ asset('furni/images/' . $item['img']) }}" alt="{{ $item['name'] }}" class="img-fluid" style="max-width: 80px;">
                                        </td>
                                        <td>
                                            <h2 class="h6 text-black mb-0">{{ $item['name'] }}</h2>
                                        </td>
                                        <td>{{ $item['price'] }} TND</td>
                                        <td>
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                                <button type="button" class="btn btn-outline-dark btn-sm qty-minus">-</button>
                                                <input type="number" class="form-control form-control-sm text-center qty-input" value="{{ $item['qty'] }}" min="1" style="width: 65px;">
                                                <button type="button" class="btn btn-outline-dark btn-sm qty-plus">+</button>
                                            </div>
                                        </td>
                                        <td class="row-total fw-bold">{{ $lineTotal }} TND</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-row">X</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-4">Aucun article sélectionné pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row justify-content-between align-items-start">
                <div class="col-md-6 mb-4">
                    <a href="{{ route('front.shop') }}" class="btn btn-outline-black btn-sm">Continuer mes achats</a>
                </div>

                <div class="col-md-5">
                    <div class="p-4 border rounded bg-white">
                        <h3 class="h5 text-black text-uppercase mb-3">Total Panier</h3>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total</span>
                            <strong id="cart-subtotal">{{ $initialSubtotal }} TND</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total</span>
                            <strong id="cart-total">{{ $initialSubtotal }} TND</strong>
                        </div>
                        <a href="{{ route('front.contact') }}" class="btn btn-black btn-lg py-2 w-100">Confirmer la demande</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function recalculateCart() {
                let subtotal = 0;

                document.querySelectorAll('#cart-items-body tr[data-unit-price]').forEach(function (row) {
                    const unitPrice = parseFloat(row.dataset.unitPrice) || 0;
                    const input = row.querySelector('.qty-input');
                    let qty = parseInt(input.value, 10);

                    if (isNaN(qty) || qty < 1) {
                        qty = 1;
                        input.value = 1;
                    }

                    const rowTotal = unitPrice * qty;
                    row.querySelector('.row-total').textContent = rowTotal + ' TND';
                    subtotal += rowTotal;
                });

                document.getElementById('cart-subtotal').textContent = subtotal + ' TND';
                document.getElementById('cart-total').textContent = subtotal + ' TND';
            }

            document.querySelectorAll('#cart-items-body .qty-plus').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = btn.closest('td').querySelector('.qty-input');
                    input.value = (parseInt(input.value, 10) || 1) + 1;
                    recalculateCart();
                });
            });

            document.querySelectorAll('#cart-items-body .qty-minus').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = btn.closest('td').querySelector('.qty-input');
                    const current = parseInt(input.value, 10) || 1;
                    input.value = current > 1 ? current - 1 : 1;
                    recalculateCart();
                });
            });

            document.querySelectorAll('#cart-items-body .qty-input').forEach(function (input) {
                input.addEventListener('change', recalculateCart);
            });

            document.querySelectorAll('#cart-items-body .remove-row').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    btn.closest('tr').remove();
                    recalculateCart();
                });
            });
        });
    </script>
@endsection