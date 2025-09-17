<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Client;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount    = User::count();
        $productsCount = Product::count();
        $clientsCount  = Client::count();

        $chartSeries = [
            'Usuarios'  => $usersCount,
            'Productos' => $productsCount,
            'Clientes'  => $clientsCount,
        ];

        return view('dashboard.index', [
            'usersCount'     => $usersCount,
            'productsCount'  => $productsCount,
            'clientsCount'   => $clientsCount,
            'latestProducts' => Product::latest('id')->take(5)->get(),
            'latestClients'  => Client::latest('id')->take(5)->get(),
            'latestUsers'    => User::latest('id')->take(5)->get(),
            'chartSeries'    => $chartSeries,
        ]);
    }
}