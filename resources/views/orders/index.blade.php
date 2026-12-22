@extends('layouts.app')
@section('title', 'Siparişler')
@section('page-title', 'Siparişler')

@section('content')
<div class="stats-grid compact">
    <div class="stat-card"><span>Aktif</span><strong>5</strong></div>
    <div class="stat-card"><span>Ödeme Bekliyor</span><strong>2</strong></div>
    <div class="stat-card"><span>Tamamlanan</span><strong>28</strong></div>
</div>
<div class="panel">
<table>
<thead><tr><th>Sipariş</th><th>Alıcı</th><th>Satıcı</th><th>Tutar</th><th>Durum</th><th></th></tr></thead>
<tbody>
<tr><td><strong>#SIP-2051</strong><br><span class="muted">09 Ağustos</span></td><td>Altın Kuyumculuk</td><td>Gümüş Kuyum</td><td><strong>815.000 ₺</strong></td><td><x-status type="warning" text="Ödeme bekliyor" /></td><td><button class="btn btn-secondary btn-sm">Detay</button></td></tr>
<tr><td><strong>#SIP-2048</strong><br><span class="muted">08 Ağustos</span></td><td>Altın Kuyumculuk</td><td>Anonim Firma</td><td><strong>438.000 ₺</strong></td><td><x-status type="success" text="Devam ediyor" /></td><td><button class="btn btn-secondary btn-sm">Detay</button></td></tr>
</tbody>
</table>
</div>
@endsection