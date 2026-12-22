import { Head, Link, useForm } from "@inertiajs/react";
import React from "react";

interface Product {
    id: number;
    name: string;
}

interface Listing {
    id: number;
    product_id: number;
    quantity: string;
    unit_price: string;
    available_from: string | null;
    available_until: string | null;
    description: string | null;
}

interface Props {
    listing: Listing;
    products: Product[];
}

export default function Edit({ listing, products }: Props) {
    const formatDateTime = (value: string | null) => {
        if (!value) return "";

        return value.slice(0, 16);
    };

    const { data, setData, patch, processing, errors } = useForm({
        product_id: String(listing.product_id),
        quantity: listing.quantity,
        unit_price: listing.unit_price,
        available_from: formatDateTime(listing.available_from),
        available_until: formatDateTime(listing.available_until),
        description: listing.description ?? "",
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();

        patch(route("listings.update", listing.id));
    };

    return (
        <>
            <Head title="İlan Düzenle" />

            <div>
                <h1>İlan Düzenle</h1>

                <form onSubmit={submit}>
                    <div>
                        <label>Ürün</label>

                        <select
                            value={data.product_id}
                            onChange={(e) =>
                                setData("product_id", e.target.value)
                            }
                        >
                            {products.map((product) => (
                                <option
                                    key={product.id}
                                    value={product.id}
                                >
                                    {product.name}
                                </option>
                            ))}
                        </select>

                        {errors.product_id && (
                            <p>{errors.product_id}</p>
                        )}
                    </div>

                    <div>
                        <label>Miktar</label>

                        <input
                            type="number"
                            step="0.000001"
                            value={data.quantity}
                            onChange={(e) =>
                                setData("quantity", e.target.value)
                            }
                        />

                        {errors.quantity && (
                            <p>{errors.quantity}</p>
                        )}
                    </div>

                    <div>
                        <label>Birim Fiyat</label>

                        <input
                            type="number"
                            step="0.01"
                            value={data.unit_price}
                            onChange={(e) =>
                                setData("unit_price", e.target.value)
                            }
                        />

                        {errors.unit_price && (
                            <p>{errors.unit_price}</p>
                        )}
                    </div>

                    <div>
                        <label>Başlangıç</label>

                        <input
                            type="datetime-local"
                            value={data.available_from}
                            onChange={(e) =>
                                setData(
                                    "available_from",
                                    e.target.value
                                )
                            }
                        />
                    </div>

                    <div>
                        <label>Bitiş</label>

                        <input
                            type="datetime-local"
                            value={data.available_until}
                            onChange={(e) =>
                                setData(
                                    "available_until",
                                    e.target.value
                                )
                            }
                        />

                        {errors.available_until && (
                            <p>{errors.available_until}</p>
                        )}
                    </div>

                    <div>
                        <label>Açıklama</label>

                        <textarea
                            value={data.description}
                            onChange={(e) =>
                                setData("description", e.target.value)
                            }
                        />
                    </div>

                    <button type="submit" disabled={processing}>
                        Güncelle
                    </button>

                    <Link href={route("listings.index")}>
                        İptal
                    </Link>
                </form>
            </div>
        </>
    );
}
