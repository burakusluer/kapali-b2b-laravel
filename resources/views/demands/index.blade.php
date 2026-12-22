@extends('layouts.app')
@section('title', 'Talepler')
@section('page-title', 'Talepler')

@section('content')
<div class="page-actions">
    <div><p class="muted">Alım taleplerini yönet ve gelen teklifleri incele.</p></div>
    <a href="{{ route('demands.create') }}" class="btn btn-primary">+ Yeni Talep</a>
</div>

<div class="filters">
    <input class="input" placeholder="Talep no veya ürün ara...">
    <select class="input"><option>Tüm durumlar</option><option>Açık</option><option>Teklif bekliyor</option><option>Kapalı</option></select>
</div>

<div class="panel">
<table>
<thead><tr><th>Talep</th><th>Ürün</th><th>Miktar</th><th>Teklif</th><th>Durum</th><th></th></tr></thead>
<tbody>
<tr><td><strong>#TR-1042</strong><br><span class="muted">09 Ağustos 2026</span></td><td>Çeyrek Altın</td><td>100 adet</td><td><strong>4</strong> teklif</td><td><x-status type="success" text="Açık" /></td><td><a class="link" href="{{ route('demands.show', 1042) }}">Detay →</a></td></tr>
<tr><td><strong>#TR-1041</strong><br><span class="muted">08 Ağustos 2026</span></td><td>Gram Altın</td><td>250 gr</td><td><strong>2</strong> teklif</td><td><x-status type="warning" text="Teklif bekliyor" /></td><td><a class="link" href="{{ route('demands.show', 1041) }}">Detay →</a></td></tr>
<tr><td><strong>#TR-1038</strong><br><span class="muted">05 Ağustos 2026</span></td><td>22 Ayar Bilezik</td><td>20 adet</td><td>1 teklif</td><td><x-status type="neutral" text="Kapalı" /></td><td><a class="link" href="{{ route('demands.show', 1038) }}">Detay →</a></td></tr>
</tbody>
</table>
</div>
@endsection