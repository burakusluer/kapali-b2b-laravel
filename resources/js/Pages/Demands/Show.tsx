import { Head, useForm, usePage } from '@inertiajs/react';
import UserLayout from '@/Layouts/UserLayout';
import React from 'react';

interface Product {
    id: number;
    name: string;
}

interface Company {
    id: number;
    name: string;
}

interface Offer {
    id: number;
    quantity: string;
    unit_price: string;
    status: string;
    created_at: string;
}

interface Demand {
    id: number;
    company_id: number;
    product: Product;
    company: Company;
    quantity: string;
    unit_price: string | null;
    expires_at: string | null;
    description: string | null;
    status: string;
    created_at: string;
    offers: Offer[];
}

interface Props {
    demand: Demand;
    authCompanyId: number | null;
    canOffer: boolean;
}

export default function Show({
                                 demand,
                                 authCompanyId,
                                 canOffer,
                             }: Props) {
    const { flash } = usePage().props as {
        flash?: {
            success?: string;
        };
    };

    const { data, setData, post, processing, errors } = useForm({
        quantity: '',
        unit_price: '',
    });

    const submitOffer = (event: React.FormEvent) => {
        event.preventDefault();

        post(route('offers.store', {
            demand: demand.id,
        }));
    };

    const formatDate = (date: string | null) => {
        if (!date) {
            return 'Belirtilmemiş';
        }

        return new Date(date).toLocaleString('tr-TR');
    };

    const formatPrice = (price: string | null) => {
        if (!price) {
            return 'Belirtilmemiş';
        }

        return `${Number(price).toLocaleString('tr-TR')} ₺`;
    };

    const statusLabels: Record<string, string> = {
        open: 'Açık',
        accepted: 'Kabul edildi',
        rejected: 'Reddedildi',
        expired: 'Süresi doldu',
        cancelled: 'İptal edildi',
    };

    return (
        <>
            <Head title={`Talep #TR-${demand.id}`} />

            <UserLayout title={`Talep #TR-${demand.id}`}>

                {flash?.success && (
                    <div className="alert alert-success">
                        {flash.success}
                    </div>
                )}

                <div className="page-actions">
                    <div>
                        <p className="muted">
                            {formatDate(demand.created_at)} tarihinde oluşturuldu
                        </p>
                    </div>
                </div>

                <div className="two-col">

                    {/* TALEP DETAYI */}
                    <div className="panel">
                        <div className="panel-head">
                            <div>
                                <h3>Talep Detayı</h3>
                            </div>
                        </div>

                        <div className="detail-list">

                            <div>
                                <span>Ürün</span>
                                <strong>
                                    {demand.product.name}
                                </strong>
                            </div>

                            <div>
                                <span>Miktar</span>
                                <strong>
                                    {parseInt(demand.quantity)} adet
                                </strong>
                            </div>

                            <div>
                                <span>Talep fiyatı</span>
                                <strong>
                                    {formatPrice(demand.unit_price)}
                                </strong>
                            </div>

                            <div>
                                <span>Son teklif tarihi</span>
                                <strong>
                                    {formatDate(demand.expires_at)}
                                </strong>
                            </div>

                            <div>
                                <span>Firma</span>

                                <strong className="blurred">
                                    Talep sahibi firma
                                </strong>
                            </div>

                            <div>
                                <span>Durum</span>

                                <strong>
                                    {statusLabels[demand.status] ??
                                        demand.status}
                                </strong>
                            </div>

                        </div>

                        <div className="description">
                            <span>Açıklama</span>

                            <p>
                                {demand.description ||
                                    'Açıklama bulunmuyor.'}
                            </p>
                        </div>
                    </div>


                    {/* GELEN TEKLİFLER */}
                    <div className="panel">

                        <div className="panel-head">
                            <div>
                                <h3>Gelen Teklifler</h3>

                                <p>
                                    {demand.offers.length} teklif verildi
                                </p>
                            </div>
                        </div>

                        {demand.offers.length === 0 ? (

                            <p className="muted">
                                Henüz teklif verilmedi.
                            </p>

                        ) : (

                            demand.offers.map((offer) => (

                                <div
                                    key={offer.id}
                                    className="offer-card"
                                >
                                    <div>

                                        <strong>
                                            ANONİM FİRMA
                                        </strong>

                                        <div className="muted">
                                            {offer.quantity} adet ·{' '}
                                            {Number(
                                                offer.unit_price
                                            ).toLocaleString('tr-TR')}{' '}
                                            ₺
                                        </div>

                                    </div>

                                    <span
                                        className={`status status-${offer.status}`}
                                    >
                                        {statusLabels[offer.status] ??
                                            offer.status}
                                    </span>

                                </div>

                            ))

                        )}

                    </div>

                </div>


                {/* TEKLİF FORMU */}
                {canOffer && (

                    <div className="panel">

                        <div className="panel-head">
                            <div>
                                <h3>Teklif Ver</h3>

                                <p className="muted">
                                    Bu talep için teklifinizi iletin.
                                </p>
                            </div>
                        </div>

                        <form onSubmit={submitOffer}>

                            <div className="form-group">

                                <label htmlFor="quantity">
                                    Teklif Miktarı
                                </label>

                                <input
                                    id="quantity"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    className="input"
                                    value={data.quantity}
                                    onChange={(e) =>
                                        setData(
                                            'quantity',
                                            e.target.value
                                        )
                                    }
                                />

                                {errors.quantity && (
                                    <div className="form-error">
                                        {errors.quantity}
                                    </div>
                                )}

                            </div>


                            <div className="form-group">

                                <label htmlFor="unit_price">
                                    Birim Fiyat
                                </label>

                                <input
                                    id="unit_price"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    className="input"
                                    value={data.unit_price}
                                    onChange={(e) =>
                                        setData(
                                            'unit_price',
                                            e.target.value
                                        )
                                    }
                                />

                                {errors.unit_price && (
                                    <div className="form-error">
                                        {errors.unit_price}
                                    </div>
                                )}

                            </div>


                            <button
                                type="submit"
                                className="btn btn-primary"
                                disabled={processing}
                            >
                                {processing
                                    ? 'Gönderiliyor...'
                                    : 'Teklif Ver'}
                            </button>

                        </form>

                    </div>

                )}

            </UserLayout>
        </>
    );
}
