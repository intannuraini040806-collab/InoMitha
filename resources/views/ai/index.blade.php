@extends('layouts.app')

@section('title', 'AI Business Assistant | InoMitha')
@section('page-title', 'AI Business Assistant')
@section('page-subtitle', 'Analisis dan rekomendasi bisnis berbasis Artificial Intelligence')

@push('styles')
<style>
    .im-ai-snapshot {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .im-ai-workspace {
        display: grid;
        grid-template-columns: 1fr 1.35fr;
        gap: 24px;
        margin-bottom: 24px;
        align-items: start;
    }

    .im-ai-insight-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }

    .im-ai-options {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 20px;
    }

    .im-ai-option {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 18px;
        border: 1.5px solid var(--im-border);
        border-radius: 14px;
        background: var(--im-surface-alt);
        cursor: pointer;
        transition: var(--im-transition);
    }

    .im-ai-option:hover {
        border-color: var(--im-primary);
        background: var(--im-surface);
    }

    .im-ai-option input[type="radio"] {
        width: 20px;
        height: 20px;
        margin-top: 3px;
        accent-color: var(--im-primary);
        flex-shrink: 0;
    }

    .im-ai-option-title {
        font-size: 1.0625rem;
        font-weight: 800;
        color: var(--im-text);
        display: block;
        margin-bottom: 4px;
    }

    .im-ai-option-desc {
        font-size: 0.9375rem;
        color: var(--im-text-muted);
        line-height: 1.5;
    }

    .im-ai-result-box {
        padding: 20px;
        border-radius: 14px;
        border: 1px solid var(--im-border);
        background: var(--im-surface-alt);
        font-size: 1rem;
        line-height: 1.75;
        color: var(--im-text);
        white-space: pre-wrap;
    }

    .im-ai-spinner {
        display: none;
        width: 18px;
        height: 18px;
        border: 2.5px solid rgba(255, 255, 255, 0.35);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: imAiSpin 0.75s linear infinite;
    }

    .loading .im-ai-spinner {
        display: inline-block;
    }

    @keyframes imAiSpin {
        to { transform: rotate(360deg); }
    }

    .im-history-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 18px;
        border: 1px solid var(--im-border);
        border-radius: 14px;
        background: var(--im-surface-alt);
        flex-wrap: wrap;
    }

    .im-history-item.active-history {
        border-color: var(--im-primary);
        background: var(--im-primary-light);
    }

    @media (max-width: 1200px) {
        .im-ai-snapshot {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1020px) {
        .im-ai-workspace,
        .im-ai-insight-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 680px) {
        .im-ai-snapshot {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

@php
    $selectedRecommendation = $selectedRecommendation ?? null;
    $isHistoryView = $selectedRecommendation !== null;
    $aiResult = $isHistoryView ? $selectedRecommendation->result : session('ai_result');
    $aiType = $isHistoryView ? $selectedRecommendation->type : session('ai_type');
    $aiResultDate = $isHistoryView ? $selectedRecommendation->created_at : null;

    $aiTypeLabel = match ($aiType) {
        'sales_analysis' => 'Analisis Penjualan',
        'promotion' => 'Ide Promosi',
        'inventory' => 'Rekomendasi Stok',
        default => 'Analisis AI',
    };
@endphp

    <section class="im-hero">
        <div class="im-hero-content">
            <div class="im-hero-badge">
                <x-icon name="sparkles" size="16" />
                <span>InoMitha Intelligence &middot; Gemini AI</span>
            </div>
            <h1 class="im-hero-title">AI Business Assistant</h1>
            <p class="im-hero-desc">
                Ubah data bisnis IntanMitha Collection menjadi insight strategis. Dapatkan analisis
                penjualan, ide promosi, dan rekomendasi pengelolaan persediaan berbasis AI.
            </p>
        </div>

        <div class="im-hero-summary">
            <span class="im-hero-summary-label">Status Engine</span>
            <span class="im-hero-summary-value" style="font-size: 1.35rem;">Gemini AI Aktif</span>
            <span class="im-hero-summary-note">Siap menganalisis data bisnis</span>
        </div>
    </section>

    {{-- BUSINESS SNAPSHOT --}}
    <div class="im-section-head">
        <div>
            <h2 class="im-section-title">Business Snapshot</h2>
            <p class="im-section-sub">Ringkasan kondisi bisnis yang digunakan sebagai dasar analisis AI</p>
        </div>
    </div>

    <div class="im-ai-snapshot">
        <article class="im-stat-card">
            <div class="im-stat-top">
                <span class="im-stat-label">Total Penjualan</span>
                <div class="im-stat-icon"><x-icon name="wallet" size="20" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">Rp {{ number_format((float) $totalSales, 0, ',', '.') }}</div>
        </article>

        <article class="im-stat-card is-teal">
            <div class="im-stat-top">
                <span class="im-stat-label">Transaksi Selesai</span>
                <div class="im-stat-icon"><x-icon name="receipt" size="20" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Rata-rata Transaksi</span>
                <div class="im-stat-icon"><x-icon name="trending-up" size="20" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">Rp {{ number_format((float) $averageTransaction, 0, ',', '.') }}</div>
        </article>

        <article class="im-stat-card is-gold">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Menipis</span>
                <div class="im-stat-icon"><x-icon name="alert-triangle" size="20" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">{{ number_format($lowStockCount, 0, ',', '.') }}</div>
        </article>

        <article class="im-stat-card is-danger">
            <div class="im-stat-top">
                <span class="im-stat-label">Stok Habis</span>
                <div class="im-stat-icon"><x-icon name="alert-circle" size="20" /></div>
            </div>
            <div class="im-stat-value" style="font-size: 1.35rem;">{{ number_format($outOfStockCount, 0, ',', '.') }}</div>
        </article>
    </div>

    {{-- WORKSPACE --}}
    <div class="im-ai-workspace">
        {{-- PILIH ANALISIS --}}
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="bot" size="20" />
                        <span>Pilih Jenis Analisis</span>
                    </h3>
                    <p class="im-card-sub">Setiap pilihan menghasilkan rekomendasi dengan fokus berbeda</p>
                </div>
            </div>
            <div class="im-card-body">
                <form action="{{ route('ai.analyze') }}" method="POST" id="aiAnalysisForm">
                    @csrf

                    <div class="im-ai-options">
                        <label class="im-ai-option">
                            <input
                                type="radio"
                                name="analysis_type"
                                value="sales_analysis"
                                {{ old('analysis_type', $aiType ?? 'sales_analysis') === 'sales_analysis' ? 'checked' : '' }}
                            >
                            <span>
                                <span class="im-ai-option-title">Analisis Penjualan</span>
                                <span class="im-ai-option-desc">
                                    Evaluasi performa transaksi, tren penjualan, produk terlaris, dan kondisi bisnis.
                                </span>
                            </span>
                        </label>

                        <label class="im-ai-option">
                            <input
                                type="radio"
                                name="analysis_type"
                                value="promotion"
                                {{ old('analysis_type', $aiType) === 'promotion' ? 'checked' : '' }}
                            >
                            <span>
                                <span class="im-ai-option-title">Ide Promosi</span>
                                <span class="im-ai-option-desc">
                                    Rekomendasi strategi promosi kreatif berdasarkan performa produk dan pelanggan.
                                </span>
                            </span>
                        </label>

                        <label class="im-ai-option">
                            <input
                                type="radio"
                                name="analysis_type"
                                value="inventory"
                                {{ old('analysis_type', $aiType) === 'inventory' ? 'checked' : '' }}
                            >
                            <span>
                                <span class="im-ai-option-title">Rekomendasi Stok</span>
                                <span class="im-ai-option-desc">
                                    Prioritas pengisian ulang stok untuk produk yang menipis atau habis.
                                </span>
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="im-btn im-btn-primary" id="generateButton" style="width: 100%; min-height: 50px;">
                        <x-icon name="sparkles" size="18" />
                        <span class="im-ai-spinner"></span>
                        <span id="generateButtonText">Analisis dengan AI</span>
                    </button>

                    <p class="im-help-text" style="margin-top: 12px; text-align: center;">
                        Gemini hanya menerima ringkasan data bisnis. Data pribadi pelanggan tidak dikirim.
                    </p>
                </form>
            </div>
        </section>

        {{-- HASIL ANALISIS --}}
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="sparkles" size="20" />
                        <span>Hasil Analisis AI</span>
                    </h3>
                    <p class="im-card-sub">Insight dan rekomendasi berdasarkan data bisnis InoMitha</p>
                </div>
                @if ($aiResult)
                    <span class="im-badge im-badge-success">
                        {{ $isHistoryView ? 'Riwayat Analisis' : 'Analisis Selesai' }}
                    </span>
                @else
                    <span class="im-badge im-badge-neutral">Menunggu Analisis</span>
                @endif
            </div>

            <div class="im-card-body">
                @if ($aiResult)
                    <div style="margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <span class="im-badge im-badge-primary">{{ $aiTypeLabel }}</span>
                        <span class="im-help-text">
                            @if ($isHistoryView && $aiResultDate)
                                Dibuat pada {{ $aiResultDate->format('d M Y, H:i') }} WIB
                            @else
                                Dihasilkan oleh Gemini AI
                            @endif
                        </span>
                    </div>

                    <div class="im-ai-result-box">{{ $aiResult }}</div>

                    @if ($isHistoryView)
                        <div style="margin-top: 16px; display: flex; justify-content: flex-end;">
                            <a href="{{ route('ai.index') }}" class="im-btn im-btn-secondary im-btn-sm">
                                Buat Analisis Baru
                            </a>
                        </div>
                    @endif
                @else
                    <div class="im-empty">
                        <div class="im-empty-icon"><x-icon name="sparkles" size="26" /></div>
                        <h4>Siap Menganalisis Data Bisnis</h4>
                        <p>
                            Pilih salah satu jenis analisis di sebelah kiri lalu tekan tombol
                            <strong>Analisis dengan AI</strong> untuk mendapatkan rekomendasi.
                        </p>
                    </div>
                @endif
            </div>
        </section>
    </div>

    {{-- DATA INSIGHT --}}
    <div class="im-ai-insight-grid">
        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="award" size="20" />
                        <span>Produk Terlaris</span>
                    </h3>
                    <p class="im-card-sub">5 produk dengan penjualan tertinggi</p>
                </div>
            </div>
            @if ($bestSellingProducts->isNotEmpty())
                <div class="im-table-wrap">
                    <table class="im-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Produk</th>
                                <th>Terjual</th>
                                <th>Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bestSellingProducts as $index => $item)
                                <tr>
                                    <td class="im-tabular"><strong>#{{ $index + 1 }}</strong></td>
                                    <td>
                                        <div style="font-weight: 700;">{{ $item->product?->name ?? 'Produk Tidak Tersedia' }}</div>
                                        <div style="font-size: 0.875rem; color: var(--im-text-muted);">{{ $item->product?->category?->name ?? '-' }}</div>
                                    </td>
                                    <td class="im-tabular">{{ number_format($item->total_quantity, 0, ',', '.') }} item</td>
                                    <td class="im-tabular"><strong>Rp {{ number_format((float) $item->total_revenue, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="package" size="26" /></div>
                    <h4>Belum Ada Data Penjualan</h4>
                </div>
            @endif
        </section>

        <section class="im-card" style="margin-bottom: 0;">
            <div class="im-card-header">
                <div>
                    <h3 class="im-card-title">
                        <x-icon name="alert-triangle" size="20" />
                        <span>Prioritas Persediaan</span>
                    </h3>
                    <p class="im-card-sub">Produk aktif dengan stok menipis atau habis</p>
                </div>
            </div>
            @if ($stockAttentionProducts->isNotEmpty())
                <div class="im-table-wrap">
                    <table class="im-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Stok</th>
                                <th>Minimum</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stockAttentionProducts as $product)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700;">{{ $product->name }}</div>
                                        <div style="font-size: 0.875rem; color: var(--im-text-muted);">{{ $product->category?->name ?? '-' }}</div>
                                    </td>
                                    <td class="im-tabular"><strong>{{ $product->stock }}</strong></td>
                                    <td class="im-tabular">{{ $product->minimum_stock }}</td>
                                    <td>
                                        @if ($product->stock == 0)
                                            <span class="im-badge im-badge-danger">Habis</span>
                                        @else
                                            <span class="im-badge im-badge-warning">Menipis</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="check-circle-2" size="26" /></div>
                    <h4>Persediaan Aman</h4>
                </div>
            @endif
        </section>
    </div>

    {{-- RIWAYAT REKOMENDASI AI --}}
    <section class="im-card">
        <div class="im-card-header">
            <div>
                <h3 class="im-card-title">
                    <x-icon name="history" size="20" />
                    <span>Riwayat Rekomendasi AI</span>
                </h3>
                <p class="im-card-sub">5 analisis terbaru yang dibuat melalui akun ini</p>
            </div>
        </div>
        <div class="im-card-body">
            @if ($recommendationHistory->isNotEmpty())
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach ($recommendationHistory as $history)
                        @php
                            $historyTypeLabel = match ($history->type) {
                                'sales_analysis' => 'Analisis Penjualan',
                                'promotion' => 'Ide Promosi',
                                'inventory' => 'Rekomendasi Stok',
                                default => 'Analisis AI',
                            };
                        @endphp
                        <div class="im-history-item {{ $isHistoryView && $selectedRecommendation->id === $history->id ? 'active-history' : '' }}">
                            <div>
                                <div style="font-weight: 800; color: var(--im-text);">{{ $historyTypeLabel }}</div>
                                <div style="font-size: 0.875rem; color: var(--im-text-muted);" class="im-tabular">
                                    {{ $history->created_at->format('d M Y, H:i') }} WIB
                                    @if ($history->period_start && $history->period_end)
                                        &middot; Tren {{ $history->period_start->format('M Y') }} - {{ $history->period_end->format('M Y') }}
                                    @endif
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span class="im-badge im-badge-primary">Gemini AI</span>
                                <a href="{{ route('ai.show', $history) }}" class="im-btn im-btn-secondary im-btn-sm">
                                    <x-icon name="eye" size="16" />
                                    <span>Lihat Hasil</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="im-empty">
                    <div class="im-empty-icon"><x-icon name="sparkles" size="26" /></div>
                    <h4>Belum Ada Riwayat AI</h4>
                    <p>Hasil analisis yang Anda buat akan tersimpan otomatis di sini.</p>
                </div>
            @endif
        </div>
    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('aiAnalysisForm');
    const button = document.getElementById('generateButton');
    const buttonText = document.getElementById('generateButtonText');

    if (!form || !button || !buttonText) return;

    form.addEventListener('submit', function () {
        button.disabled = true;
        button.classList.add('loading');
        buttonText.textContent = 'Gemini sedang menganalisis...';
    });
});
</script>
@endpush
