<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Blade; // <-- 1. Tambahkan ini
use App\Models\Inovasi;
use App\Models\DocumentType;
use App\Models\User;
use App\Models\Opd;
use App\Models\SupportingDocument;
use App\Policies\InovasiPolicy;
use App\Policies\DocumentTypePolicy;
use App\Policies\UserPolicy;
use App\Policies\OpdPolicy;
use App\Policies\SupportingDocumentPolicy;
use Illuminate\Pagination\Paginator; // <-- 1. Tambahkan ini
use Illuminate\Support\Facades\URL; // <-- Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    // protected $policies = [
    //     // Daftarkan policy Anda di sini
    //     Inovasi::class => InovasiPolicy::class,
    //     User::class => UserPolicy::class,
    //     Opd::class => OpdPolicy::class,
    //     DocumentType::class => DocumentTypePolicy::class, // <-- TAMBAHKAN INI
    //     SupportingDocument::class => SupportingDocumentPolicy::class, // <-- TAMBAHKAN INI

    // ];
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::component('layouts.public', 'public-layout');
        Paginator::useTailwind();

        // (BARU) Paksa HTTPS saat di Production
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
