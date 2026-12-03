<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Di sini biasanya kita mendaftarkan class ke Service Container Laravel.
     *
     * Di proyek ini tidak perlu didaftarkan manual, karena semua repository
     * dan service adalah class biasa. Laravel bisa membuatnya sendiri
     * (auto-wiring) saat melihat type hint di constructor, contohnya:
     *
     *   public function __construct(private TagihanService $tagihanService)
     *
     * Laravel akan membuat TagihanService, lalu melihat bahwa TagihanService
     * butuh TagihanRepository, PenghuniRepository, KamarRepository,
     * dan membuatkan semuanya juga. Itulah dependency injection otomatis.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
