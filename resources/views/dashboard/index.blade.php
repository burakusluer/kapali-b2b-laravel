@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Hoş geldin, Ömer')

@section('content')
    <div class="hero">
        <div>
            <span class="hero-kicker">BUGÜN</span>
            <h2>İşlemlerini tek yerden yönet.</h2>
            <p>Talepleri takip et, teklifleri karşılaştır ve ticari işlemlerini yönet.</p>
        </div>
        <a href="{{ route('demands.create') }}" class="btn btn-primary">+ Yeni Talep Oluştur</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span>Açık Talepler</span><strong>12</strong><small>3 yeni talep</small></div>
        <div class="stat-card"><span>Bekleyen Teklifler</span><strong>8</strong><small>Son 24 saatte 4</small></div>
        <div class="stat-card"><span>Devam Eden Siparişler</span><strong>5</strong><small>Toplam 1.240.000 ₺</small></div>
        <div class="stat-card"><span>Tamamlanan</span><strong>28</strong><small>Bu ay</small></div>
    </div>

    <div class="two-col">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Son Talepler</h3>
                    <p>Son oluşturduğun talepler</p>
                </div>
                <a href="{{ route('demands.index') }}" class="link">Tümünü gör →</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Talep</th>
                            <th>Miktar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>#TR-1042</strong><br><span class="muted">Çeyrek Altın</span></td>
                            <td>100 adet</td>
                            <td><x-status type="success" text="Açık" /></td>
                            <td>Bugün</td>
                        </tr>
                        <tr>
                            <td><strong>#TR-1041</strong><br><span class="muted">Gram Altın</span></td>
                            <td>250 gr</td>
                            <td><x-status type="warning" text="Teklif bekliyor" /></td>
                            <td>Dün</td>
                        </tr>
                        <tr>
                            <td><strong>#TR-1038</strong><br><span class="muted">22 Ayar Bilezik</span></td>
                            <td>20 adet</td>
                            <td><x-status type="neutral" text="Kapalı" /></td>
                            <td>05 Ağu</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Hızlı İşlemler</h3>
                    <p>Sık kullandığın işlemler</p>
                </div>
            </div>
            <div class="quick-actions">
                <a href="{{ route('demands.create') }}"><span>＋</span>
                    <div><strong>Yeni talep</strong><small>Ürün ve miktar belirt</small></div>
                </a>
                <a href="{{ route('offers.index') }}"><span>₺</span>
                    <div><strong>Teklifleri incele</strong><small>Bekleyen teklifleri gör</small></div>
                </a>
                <a href="{{ route('orders.index') }}"><span>↗</span>
                    <div><strong>Siparişleri takip et</strong><small>Aktif işlemleri görüntüle</small></div>
                </a>
            </div>
        </div>
    </div>
@endsection