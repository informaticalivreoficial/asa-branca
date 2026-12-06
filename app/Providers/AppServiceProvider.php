<?php

namespace App\Providers;

use App\Models\Cardapio;
use App\Models\Configuracoes;
use App\Models\Menu;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Blade::aliasComponent('admin.components.message', 'message');
        Paginator::useBootstrap();

        /*
         * As consultas ficam dentro de um view composer (executado apenas quando a
         * view é renderizada). Antes eram feitas no boot(), o que quebrava comandos
         * de build como `php artisan config:cache` quando o banco ainda não existe.
         */
        View::composer(['web.*', 'admin.*', 'adminlte::*', 'errors.*'], function ($view) {
            try {
                $Links = Menu::whereNull('id_pai')
                    ->orderBy('created_at', 'DESC')
                    ->available()
                    ->get();

                $configuracoes = Configuracoes::find(1);

                $Cardapio = Cardapio::orderBy('created_at', 'DESC')
                    ->inRandomOrder()
                    ->available()
                    ->limit(6)
                    ->get();
            } catch (\Throwable $e) {
                $Links = collect();
                $configuracoes = null;
                $Cardapio = collect();
            }

            $view->with([
                'Links' => $Links,
                'configuracoes' => $configuracoes,
                'Cardapio' => $Cardapio,
            ]);
        });
    }
}
