@extends('layouts.app')
@section('title', 'Teklifler')
@section('page-title', 'Teklifler')

@section('content')
<div class="page-actions"><p class="muted">Aldığın ve verdiğin teklifleri takip et.</p></div>
<div class="panel">
<table>
<thead><tr><th>Talep</th><th>Firma</th><th>Teklif</th><th>Geçerlilik</th><th>Durum</th><th></th></tr></thead>
<tbody>
<tr><td><strong>#TR-1042</strong><br><span class="muted">Çeyrek Altın</span></td><td class="blurred">Anonim Firma</td><td>100 adet × 8.150 ₺</td><td>23 saat</td><td><x-status type="warning" text="Bekliyor" /></td><td><button class="btn btn-secondary btn-sm">İncele</button></td></tr>
<tr><td><strong>#TR-1041</strong><br><span class="muted">Gram Altın</span></td><td>Gümüş Kuyum</td><td>250 gr × 4.380 ₺</td><td>6 saat</td><td><x-status type="success" text="Kabul edildi" /></td><td><button class="btn btn-secondary btn-sm">Detay</button></td></tr>
</tbody>
</table>
</div>
@endsection