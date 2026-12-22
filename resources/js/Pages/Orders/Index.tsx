import React from 'react';
import UserLayout from '@/Layouts/UserLayout';
import { Link,router } from '@inertiajs/react';

interface Company {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
}

interface Demand {
    id: number;
    product: Product;
}

interface Offer {
    id: number;
    demand: Demand;
}

interface Reservation {
    id: number;
    offer: Offer;
}

interface Order {
    id: number;
    buyer_company_id: number;
    seller_company_id: number;
    quantity: number;
    unit_price: number;
    total_amount: number;
    status: string;
    completed_at: string | null;
    cancelled_at: string | null;
    buyer_company: Company;
    seller_company: Company;
    reservation: Reservation;
}

interface Props {
    orders: Order[];
}

export default function Index({ orders }: Props): React.ReactElement {

    const completeOrder = (id: number) => {
        if (!confirm('Bu siparişi tamamlamak istediğinize emin misiniz?')) {
            return;
        }

        router.patch(route('orders.complete', id));
    };

    const cancelOrder = (id: number) => {
        if (!confirm('Bu siparişi iptal etmek istediğinize emin misiniz?')) {
            return;
        }

        router.patch(route('orders.cancel', id));
    };

    const statusLabels: Record<string, string> = {
        active: 'Aktif',
        completed: 'Tamamlandı',
        cancelled: 'İptal Edildi',
    };
    const activeCount = orders.filter(
        order => order.status === 'active'
    ).length;

    const completedCount = orders.filter(
        order => order.status === 'completed'
    ).length;

    const cancelledCount = orders.filter(
        order => order.status === 'cancelled'
    ).length;

    return (
        <UserLayout title="Siparişler">

            <div className="stats-grid compact">

                <div className="stat-card">
                    <span>Aktif</span>
                    <strong>{activeCount}</strong>
                </div>

                <div className="stat-card">
                    <span>İptal Edilen</span>
                    <strong>{cancelledCount}</strong>
                </div>

                <div className="stat-card">
                    <span>Tamamlanan</span>
                    <strong>{completedCount}</strong>
                </div>

            </div>

            <div className="panel">

                <table>

                    <thead>
                    <tr>
                        <th>Sipariş</th>
                        <th>Alıcı</th>
                        <th>Satıcı</th>
                        <th>Tutar</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>

                    {orders.map((order) => (

                        <tr key={order.id}>

                            <td>
                                <strong>
                                    #ORD-{order.id}
                                </strong>

                                <br />

                                <span className="muted">
                                    {order.reservation.offer.demand.product.name}
                                </span>
                            </td>

                            <td>
                                {order.buyer_company.name}
                            </td>

                            <td>
                                {order.seller_company.name}
                            </td>

                            <td>
                                {Number(order.total_amount).toLocaleString(
                                    'tr-TR',
                                    {
                                        style: 'currency',
                                        currency: 'TRY',
                                    }
                                )}
                            </td>

                            <td>
                                <span
                                    className={`status status-${order.status}`}
                                >
                                    {statusLabels[order.status] ?? order.status}
                                </span>
                            </td>

                            {/*<td>*/}
                            {/*    <button className="btn btn-secondary btn-sm">*/}
                            {/*        Detay*/}
                            {/*    </button>*/}
                            {/*</td>*/}
                            <td>
                                {order.status === 'active' && (
                                    <div className="flex gap-2">
                                        <button
                                            className="btn btn-primary btn-sm"
                                            onClick={() => completeOrder(order.id)}
                                        >
                                            Tamamla
                                        </button>

                                        <button
                                            className="btn btn-secondary btn-sm"
                                            onClick={() => cancelOrder(order.id)}
                                        >
                                            İptal
                                        </button>
                                    </div>
                                )}
                            </td>
                        </tr>

                    ))}

                    {orders.length === 0 && (
                        <tr>
                            <td colSpan={6}>
                                <span className="muted">
                                    Henüz sipariş bulunmuyor.
                                </span>
                            </td>
                        </tr>
                    )}

                    </tbody>

                </table>

            </div>

        </UserLayout>
    );
}
