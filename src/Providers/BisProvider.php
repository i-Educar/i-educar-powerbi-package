<?php

namespace iEducar\Packages\Bis\Providers;

use App\Support\Tenancy\PackageTenant;
use iEducar\Packages\Bis\Http\Middleware\EnsureBiMenu;
use iEducar\Packages\Bis\Support\Identidade;
use iEducar\Packages\Bis\Support\MenuFluxo;
use iEducar\Packages\Bis\View\Components\BiPrintWrapper;
use iEducar\Packages\Bis\View\Components\BiPowered;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class BisProvider extends ServiceProvider
{
    public const PACKAGE = 'serventec/i-educar-bis-package';

    public function register(): void
    {
        $this->mergeConfigFrom(
            path: __DIR__ . '/../../config/bis.php',
            key: 'bis'
        );

        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'bis');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            if (PackageTenant::allows(self::PACKAGE)) {
                $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
            }
        }

        if (! PackageTenant::allows(self::PACKAGE)) {
            return;
        }

        // Alias de middleware para manter compatibilidade com o padrão do i-Educar
        $this->app['router']->aliasMiddleware('ieducar.bi.menu', EnsureBiMenu::class);

        // Componentes Blade do BI
        Blade::component('bi-powered', BiPowered::class);
        Blade::component('bi-print-wrapper', BiPrintWrapper::class);

        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');

        View::composer('bis::*', function ($view): void {
            $view->with('identidade', Identidade::tokens());
            $view->with('menuGrupos', MenuFluxo::grupos());
            $view->with('homeModulo', url('/bis'));
            $view->with('nomeModulo', Identidade::NOME);
            $view->with('descricaoModulo', Identidade::DESCRICAO);

            if (class_exists(\iEducar\Packages\BuritiLagunaAmbiente\Support\TemaBuriti::class)) {
                $view->with([
                    'temaBuritiAtivo' => \iEducar\Packages\BuritiLagunaAmbiente\Support\TemaBuriti::ativo(),
                    'temaBuritiBodyClass' => \iEducar\Packages\BuritiLagunaAmbiente\Support\TemaBuriti::bodyClass(),
                    'temaBuritiAssets' => \iEducar\Packages\BuritiLagunaAmbiente\Support\TemaBuriti::assetUrls(),
                ]);
            }
        });

        $this->publishes([
            __DIR__ . '/../../resources/assets/css/bi-print.css' => public_path('css/bi-print.css'),
            __DIR__ . '/../../resources/assets/css/bi-dashboard.css' => public_path('css/bi-dashboard.css'),
        ], 'bis-assets');
    }
}
