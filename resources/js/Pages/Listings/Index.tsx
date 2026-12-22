import { Head, Link, router } from "@inertiajs/react";
import React from "react";

interface Product {
    id: number;
    name: string;
}

interface Company {
    id: number;
    name: string;
}

interface Listing {
    id: number;
    quantity: string;
    unit_price: string;
    available_from: string | null;
    available_until: string | null;
    description: string | null;
    status: string;
    product: Product;
    company: Company;
}

interface Props {
    listings: Listing[];
}

export default function Index({ listings }: Props) {
    const deleteListing = (id: number) => {
        if (!confirm("Bu ilanı silmek istediğinize emin misiniz?")) {
            return;
        }

        router.delete(route("listings.destroy", id));
    };

    return (
        <>
            <Head title="İlanlar" />

            <div>
                <div>
                    <h1>İlanlar</h1>

                    <Link href={route("listings.create")}>
                        Yeni İlan Oluştur
                    </Link>
                </div>

                {listings.length === 0 ? (
                    <p>Henüz ilan bulunmuyor.</p>
                ) : (
                    <div>
                        {listings.map((listing) => (
                            <div key={listing.id}>
                                <h2>{listing.product.name}</h2>

                                <p>
                                    Firma: {listing.company.name}
                                </p>

                                <p>
                                    Miktar: {listing.quantity}
                                </p>

                                <p>
                                    Birim Fiyat: {listing.unit_price} TL
                                </p>

                                {listing.description && (
                                    <p>{listing.description}</p>
                                )}

                                <Link
                                    href={route(
                                        "listings.edit",
                                        listing.id
                                    )}
                                >
                                    Düzenle
                                </Link>

                                <button
                                    type="button"
                                    onClick={() =>
                                        deleteListing(listing.id)
                                    }
                                >
                                    Sil
                                </button>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}
