@extends('layouts.app')
@section('title', 'Yeni Talep')
@section('page-title', 'Yeni Talep Oluştur')

@section('content')
<div class="form-layout">
    <div class="panel">
        <div class="panel-head"><div><h3>Talep Bilgileri</h3><p>İhtiyacını satıcılara ilet.</p></div></div>
        <form action="#" method="POST">
            <div class="form-grid">
                <label>Ürün
                    <select class="input"><option>Çeyrek Altın</option><option>Gram Altın</option><option>22 Ayar Bilezik</option><option>Diğer</option></select>
                </label>
                <label>Miktar
                    <div class="input-row"><input class="input" value="100"><select class="input"><option>Adet</option><option>Gram</option></select></div>
                </label>
            </div>
            <label>Talep açıklaması
                <textarea class="input textarea" placeholder="Satıcının bilmesi gereken detayları yaz..."></textarea>
            </label>
            <div class="notice"><strong>Gizlilik:</strong> Talebin satıcılara gösterilirken firma bilgilerin gizli tutulacaktır.</div>
            <div class="form-footer"><a href="{{ route('demands.index') }}" class="btn btn-secondary">Vazgeç</a><button class="btn btn-primary">Talebi Yayınla</button></div>
        </form>
    </div>
</div>
@endsection