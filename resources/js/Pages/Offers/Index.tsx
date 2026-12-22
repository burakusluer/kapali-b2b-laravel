import React from 'react';
import UserLayout from '@/Layouts/UserLayout';
import {Link, router, usePage} from '@inertiajs/react';

interface Product {
    id: number;
    name: string;
}

interface Demand {
    id: number;
    company_id: number;
    product: Product;
    expires_at: string;
}

interface Offer {
    id: number;
    quantity: number;
    unit_price: number;
    status: string;
    expires_at: string;
    company_id: number;
    demand: Demand;
}

interface Props {
    offers: Offer[];
}

export default function Index({ offers }: Props): React.ReactElement {
    const companyId=usePage().props.company_id;
    const openOffers = offers.filter(
        offer => offer.status === 'open'
    );

    const acceptedOffers = offers.filter(
        offer => offer.status === 'accepted'
    );

    const rejectedOffers = offers.filter(
        offer => offer.status === 'rejected'
    );

    const handleAccept = (offerId: number) => {
        if (!confirm('Bu teklifi kabul etmek istediğinize emin misiniz?')) {
            return;
        }

        router.patch(
            route('offers.accept', offerId)
        );
    };

    const handleReject = (offerId: number) => {
        if (!confirm('Bu teklifi reddetmek istediğinize emin misiniz?')) {
            return;
        }

        router.patch(
            route('offers.reject', offerId)
        );
    };

    const formatPrice = (price: number) => {
        return Number(price).toLocaleString('tr-TR', {
            style: 'currency',
            currency: 'TRY',
        });
    };

    const formatDate = (date: string) => {
        return new Date(date).toLocaleDateString('tr-TR');
    };

    const statusLabel = (status: string) => {
        switch (status) {
            case 'open':
                return 'Açık';

            case 'accepted':
                return 'Kabul Edildi';

            case 'rejected':
                return 'Reddedildi';

            case 'expired':
                return 'Süresi Doldu';

            default:
                return status;
        }
    };

    return (
        <UserLayout title="Teklifler">

            <div className="page-actions">
                <p className="muted">
                    Aldığın ve verdiğin teklifleri takip et.
                </p>
            </div>

            <div className="stats-grid compact">

                <div className="stat-card">
                    <span>Açık</span>
                    <strong>{openOffers.length}</strong>
                </div>

                <div className="stat-card">
                    <span>Kabul Edilen</span>
                    <strong>{acceptedOffers.length}</strong>
                </div>

                <div className="stat-card">
                    <span>Reddedilen</span>
                    <strong>{rejectedOffers.length}</strong>
                </div>

            </div>

            <div className="panel">

                <table>

                    <thead>
                    <tr>
                        <th>Talep</th>
                        <th>Firma</th>
                        <th>Teklif</th>
                        <th>Geçerlilik</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>

                    {offers.map((offer) => {
                        const isAuthUserForOffer=offer.demand.company_id==companyId
                        /*
                         * Offer.company_id:
                         * Teklifi veren firma
                         *
                         * Demand.company_id:
                         * Talebin sahibi firma
                         *
                         * Dolayısıyla eşit değilse bu teklif
                         * bizim firmamıza gelmiş demektir.
                         */
                        const isIncoming =
                            offer.company_id !== offer.demand.company_id;

                        const canRespond =
                            isIncoming &&
                            offer.status === 'open';

                        return (
                            <tr key={offer.id}>

                                <td>
                                    <strong>
                                        #TR-{offer.demand.id}
                                    </strong>

                                    <br />

                                    <span className="muted">
                                        {offer.demand.product.name}
                                    </span>
                                </td>

                                <td className="blurred">
                                    Anonim Firma
                                </td>

                                <td>
                                    {Number(offer.quantity).toLocaleString(
                                        'tr-TR'
                                    )}{' '}
                                    ×{' '}
                                    {formatPrice(
                                        Number(offer.unit_price)
                                    )}
                                </td>

                                <td>
                                    {formatDate(offer.expires_at)}
                                </td>

                                <td>
                                    <span
                                        className={`status status-${offer.status}`}
                                    >
                                        {statusLabel(offer.status)}
                                    </span>
                                </td>

                                <td>
                                    {isAuthUserForOffer &&    <div className="table-actions">

                                        <Link
                                            href={route(
                                                'demands.show',
                                                offer.demand.id
                                            )}
                                            className="btn btn-secondary btn-sm"
                                        >
                                            Detay
                                        </Link>

                                        {canRespond && (
                                            <>
                                                <button
                                                    type="button"
                                                    className="btn btn-primary btn-sm"
                                                    onClick={() =>
                                                        handleAccept(
                                                            offer.id
                                                        )
                                                    }
                                                >
                                                    Kabul Et
                                                </button>

                                                <button
                                                    type="button"
                                                    className="btn btn-secondary btn-sm"
                                                    onClick={() =>
                                                        handleReject(
                                                            offer.id
                                                        )
                                                    }
                                                >
                                                    Reddet
                                                </button>
                                            </>
                                        )}

                                    </div>}


                                </td>

                            </tr>
                        );
                    })}

                    {offers.length === 0 && (
                        <tr>
                            <td colSpan={6}>
                                <span className="muted">
                                    Henüz teklif bulunmuyor.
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
