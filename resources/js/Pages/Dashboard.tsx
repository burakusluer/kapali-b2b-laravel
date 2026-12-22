import { Head,Link } from '@inertiajs/react';

import UserLayout from "@/Layouts/UserLayout.js";
import React from 'react';
interface Stats {
    open_demands: number;
    pending_offers: number;
    active_orders: number;
    completed_orders: number;
}

interface Props {
    stats: Stats;
}
export default function Dashboard({stats}:Props) {
    return (
        <UserLayout title={"Dashboard"}>
            <Head title="Dashboard"/>

            <div className="hero">
                <div>
                    <span className="hero-kicker">BUGÜN</span>
                    <h2>İşlemlerini tek yerden yönet.</h2>
                    <p>Talepleri takip et, teklifleri karşılaştır ve ticari işlemlerini yönet.</p>
                </div>
                {}
                <Link href={route('demands.create')} className="btn btn-primary">+ Yeni Talep Oluştur</Link>
            </div>

            <div className="stats-grid">
                <div className="stat-card">
                    <span>Açık Talepler</span>
                    <strong>{stats ? stats.open_demands : null}</strong>
                    <small>Aktif talepler</small>
                </div>

                <div className="stat-card">
                    <span>Bekleyen Teklifler</span>
                    <strong>{stats ? stats.pending_offers : null}</strong>
                    <small>Gelen teklifler</small>
                </div>

                <div className="stat-card">
                    <span>Devam Eden Siparişler</span>
                    <strong>{stats ? stats.active_orders : null}</strong>
                    <small>Aktif işlemler</small>
                </div>

                <div className="stat-card">
                    <span>Tamamlanan</span>
                    <strong>{stats ? stats.completed_orders : null}</strong>
                    <small>Bu ay</small>
                </div>
            </div>

            <div className="two-col">
                <div className="panel">
                    <div className="panel-head">
                        <div>
                            <h3>Son Talepler</h3>
                            <p>Son oluşturduğun talepler</p>
                        </div>
                        <Link href={route('demands.index')} className="link">Tümünü gör →</Link>
                    </div>
                    <div className="table-wrap">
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
                                <td><strong>#TR-1042</strong><br/><span className="muted">Çeyrek Altın</span></td>
                                <td>100 adet</td>
                                <td>
                                    {/*<x-status type="success" text="Açık"/>*/}
                                </td>
                                <td>Bugün</td>
                            </tr>
                            <tr>
                                <td><strong>#TR-1041</strong><br/><span className="muted">Gram Altın</span></td>
                                <td>250 gr</td>
                                <td>
                                    {/*<x-status type="warning" text="Teklif bekliyor"/>*/}
                                </td>
                                <td>Dün</td>
                            </tr>
                            <tr>
                                <td><strong>#TR-1038</strong><br/><span className="muted">22 Ayar Bilezik</span></td>
                                <td>20 adet</td>
                                <td>
                                    {/*<x-status type="neutral" text="Kapalı"/>*/}
                                </td>
                                <td>05 Ağu</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {/*<div className="panel">*/}
                {/*    <div className="panel-head">*/}
                {/*        <div>*/}
                {/*            <h3>Hızlı İşlemler</h3>*/}
                {/*            <p>Sık kullandığın işlemler</p>*/}
                {/*        </div>*/}
                {/*    </div>*/}
                {/*    <div className="quick-actions">*/}
                {/*        <a href="{{ route('demands."create') }}"><span>＋</span>*/}
                {/*            <div><strong>Yeni talep</strong><small>Ürün ve miktar belirt</small></div>*/}
                {/*        </a>*/}
                {/*        <a href="{{ route('offers.index') }}"><span>₺</span>*/}
                {/*            <div><strong>Teklifleri incele</strong><small>Bekleyen teklifleri gör</small></div>*/}
                {/*        </a>*/}
                {/*        <a href="{{ route('orders.index') }}"><span>↗</span>*/}
                {/*            <div><strong>Siparişleri takip et</strong><small>Aktif işlemleri görüntüle</small></div>*/}
                {/*        </a>*/}
                {/*    </div>*/}
                {/*</div>*/}
            </div>
        </UserLayout>
    );
}
