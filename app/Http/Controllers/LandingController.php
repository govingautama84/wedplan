<?php

namespace App\Http\Controllers;

use App\Models\PaketWo;
use App\Models\Tenant;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $tenants = Tenant::verifiedActive()
            ->withCount(['paketWo' => fn ($q) => $q->withoutGlobalScopes()->where('status_tersedia', true)])
            ->orderBy('nama_perusahaan')
            ->get();

        $featuredPackages = PaketWo::withoutGlobalScopes()
            ->with(['tenant', 'kategori'])
            ->where('status_tersedia', true)
            ->whereHas('tenant', fn ($q) => $q->verifiedActive())
            ->orderBy('harga')
            ->take(6)
            ->get();

        return view('landing', compact('tenants', 'featuredPackages'));
    }

    public function showWo(string $slug)
    {
        $tenant = Tenant::verifiedActive()
            ->where('slug', $slug)
            ->firstOrFail();

        $packages = PaketWo::withoutGlobalScopes()
            ->with('kategori')
            ->where('tenant_id', $tenant->id)
            ->where('status_tersedia', true)
            ->orderBy('harga')
            ->get();

        return view('wo-public-detail', compact('tenant', 'packages'));
    }
}
