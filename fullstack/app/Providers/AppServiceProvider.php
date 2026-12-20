<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Register any application services. */
    public function register(): void
    {
        $this->app->singleton(\App\Contracts\WhatsAppGatewayInterface::class, function ($app) {
            return $app->make(\App\Services\WhatsAppManager::class);
        });

        $this->app->singleton(\App\Services\LeadDiscovery\LeadDiscoveryManager::class, function ($app) {
            return new \App\Services\LeadDiscovery\LeadDiscoveryManager();
        });
    }

    /** Bootstrap any application services. */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::policy(\App\Models\ProspectResearch::class, \App\Policies\ProspectResearchPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\ResearchTemplate::class, \App\Policies\ResearchTemplatePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\SolutionProposal::class, \App\Policies\SolutionProposalPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\ProspectInteraction::class, \App\Policies\ProspectInteractionPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\ProductPipelineItem::class, \App\Policies\PipelinePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\ProductPipelineStage::class, \App\Policies\PipelinePolicy::class);
        \App\Models\SolutionProposal::resolveRelationUsing('assignedSales', fn ($model) => $model->belongsTo(\App\Models\User::class, 'staf_sales_id'));

        // Registrasi Observer Atribusi & Konversi Iklan (AD-02, AD-08)
        \App\Models\Lead::observe(\App\Observers\LeadObserver::class);

        // Force HTTPS URL generator when behind Cloudflare / HTTPS tunnel (skip plain HTTP localhost)
        $isLocalHost = !app()->runningInConsole()
            && in_array(request()->getHost(), ['localhost', '127.0.0.1', '[::1]'], true)
            && request()->header('X-Forwarded-Proto') !== 'https';

        if ((str_starts_with((string) config('app.url'), 'https://') && !$isLocalHost) || request()->header('X-Forwarded-Proto') === 'https') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // If accessed from outside (e.g. cloudflared tunnel or local network IP),
        // fallback to compiled production assets so browser does not load insecure http://[::1]:5173
        if (!in_array(request()->getHost(), ['localhost', '127.0.0.1', '[::1]'])) {
            \Illuminate\Support\Facades\Vite::useHotFile(storage_path('vite.hot.disabled'));
        }
        // Standarisasi paginasi berbasis Tailwind CSS
        \Illuminate\Pagination\Paginator::useTailwind();
    }
}
