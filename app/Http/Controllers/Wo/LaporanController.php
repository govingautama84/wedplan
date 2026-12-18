<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\Klien;
use App\Models\PaketWo;
use App\Support\TenantContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $payload = $this->buildReportData($request);
        return view('wo.laporan.index', $payload);
    }

    public function exportPdf(Request $request)
    {
        $payload = $this->buildReportData($request);
        $pdf = Pdf::loadView('wo.laporan.pdf', $payload)->setPaper('a4', 'landscape');
        $filename = 'laporan-' . $payload['jenis'] . '-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    private function buildReportData(Request $request): array
    {
        $tenantId = TenantContext::id();
        $tenant = auth()->user()->tenant;
        $jenis = $request->query('jenis', 'pemesanan');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $status = $request->query('status');

        $rows = collect();
        $totalNominal = 0;

        switch ($jenis) {
            case 'klien':
                $q = Klien::withCount('pemesanan');
                if ($startDate) {
                    $q->whereDate('created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $q->whereDate('created_at', '<=', $endDate);
                }
                if ($status !== null && $status !== '') {
                    $q->where('is_active', $status === '1');
                }
                $rows = $q->latest()->get();
                break;

            case 'paket':
                $q = PaketWo::with('kategori')->withCount('pemesanan');
                if ($status !== null && $status !== '') {
                    $q->where('status_tersedia', $status === '1');
                }
                $rows = $q->orderBy('harga')->get();
                break;

            case 'pembayaran':
                $q = DB::table('vw_rekap_pembayaran')->where('tenant_id', $tenantId);
                if ($startDate) {
                    $q->whereDate('tanggal_bayar', '>=', $startDate);
                }
                if ($endDate) {
                    $q->whereDate('tanggal_bayar', '<=', $endDate);
                }
                if ($status) {
                    $q->where('status_pembayaran', $status);
                }
                $rows = $q->orderByDesc('created_at')->get();
                $totalNominal = (float) $rows->sum('jumlah');
                break;

            case 'pendapatan':
                $q = DB::table('vw_rekap_pendapatan_tenant')->where('tenant_id', $tenantId);
                if ($startDate) {
                    $q->where('periode_bulan', '>=', substr($startDate, 0, 7));
                }
                if ($endDate) {
                    $q->where('periode_bulan', '<=', substr($endDate, 0, 7));
                }
                $rows = $q->orderByDesc('periode_bulan')->get();
                $totalNominal = (float) $rows->sum('total_pendapatan');
                break;

            case 'pengeluaran':
                $q = DB::table('vw_rekap_pengeluaran')->where('tenant_id', $tenantId);
                if ($startDate) {
                    $q->whereDate('tanggal_pengeluaran', '>=', $startDate);
                }
                if ($endDate) {
                    $q->whereDate('tanggal_pengeluaran', '<=', $endDate);
                }
                $rows = $q->orderByDesc('tanggal_pengeluaran')->get();
                $totalNominal = (float) $rows->sum('jumlah');
                break;

            case 'anggaran':
                $q = DB::table('vw_rekap_acara')->where('tenant_id', $tenantId);
                if ($startDate) {
                    $q->whereDate('tanggal_acara', '>=', $startDate);
                }
                if ($endDate) {
                    $q->whereDate('tanggal_acara', '<=', $endDate);
                }
                if ($status) {
                    $q->where('status_acara', $status);
                }
                $rows = $q->orderBy('tanggal_acara')->get();
                $totalNominal = (float) $rows->sum('pagu_anggaran');
                break;

            case 'pemesanan':
            default:
                $jenis = 'pemesanan';
                $q = DB::table('vw_rekap_pemesanan')->where('tenant_id', $tenantId);
                if ($startDate) {
                    $q->whereDate('tanggal_acara', '>=', $startDate);
                }
                if ($endDate) {
                    $q->whereDate('tanggal_acara', '<=', $endDate);
                }
                if ($status) {
                    $q->where('status_pemesanan', $status);
                }
                $rows = $q->orderByDesc('created_at')->get();
                $totalNominal = (float) $rows->sum('total_harga');
                break;
        }

        return compact('tenant', 'jenis', 'startDate', 'endDate', 'status', 'rows', 'totalNominal');
    }
}
