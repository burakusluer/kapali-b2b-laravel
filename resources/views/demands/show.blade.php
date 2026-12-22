@extends('layouts.app')
@section('title', 'Talep #TR-1042')
@section('page-title', 'Talep #TR-1042')

@section('content')
<div class="page-actions">
    <div><p class="muted">09 Ağustos 2026 tarihinde oluşturuldu</p></div>
    <x-status type="success" text="Açık" />
</div>

<div class="two-col">
    <div class="panel">
        <div class="panel-head"><div><h3>Talep Detayı</h3></div></div>
        <div class="detail-list">
            <div><span>Ürün</span><strong>Çeyrek Altın</strong></div>
            <div><span>Miktar</span><strong>100 adet</strong></div>
            <div><span>Son teklif tarihi</span><strong>10 Ağustos 2026 · 18:00</strong></div>
            <div><span>Firma</span><strong class="blurred">Talep sahibi firma</strong></div>
        </div>
        <div class="description"><span>Açıklama</span><p>100 adet çeyrek altın için uygun fiyatlı tekliflerinizi bekliyoruz.</p></div>
    </div>

    <div class="panel">
        <div class="panel-head"><div><h3>Gelen Teklifler</h3><p>4 firma teklif verdi</p></div></div>
        <div class="offer-card"><div><span class="anonymous">ANONİM FİRMA</span><strong>100 adet · 8.150 ₺</strong><small>Teklif 24 saat geçerli</small></div><button class="btn btn-primary btn-sm">İncele</button></div>
        <div class="offer-card"><div><span class="anonymous">ANONİM FİRMA</span><strong>80 adet · 8.120 ₺</strong><small>Kısmi karşılama</small></div><button class="btn btn-secondary btn-sm">İncele</button></div>
        <div class="offer-card"><div><span class="anonymous">ANONİM FİRMA</span><strong>100 adet · 8.190 ₺</strong><small>Teklif 12 saat geçerli</small></div><button class="btn btn-secondary btn-sm">İncele</button></div>
    </div>
</div>
@endsection