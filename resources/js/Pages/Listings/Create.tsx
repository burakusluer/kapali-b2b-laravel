import { Head, Link, useForm } from "@inertiajs/react";
import React from "react";

interface Product {
    id: number;
    name: string;
}

interface Props {
    products: Product[];
}

export default function Create({ products }: Props) {
    const { data, setData, post, processing, errors } = useForm({
        product_id: "",
        quantity: "",
        unit_price: "",
        available_from: "",
        available_until: "",
        description: "",
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();

        post(route("listings.store"));
    };

    return (
        <>
            <Head title="Yeni İlan" />

            <div>
                <h1>Yeni İlan Oluştur</h1>

                <form onSubmit={submit}>
                    <div>
                        <label>Ürün</label>

                        <select
                            value={data.product_id}
                            onChange={(e) =>
                                setData("product_id", e.target.value)
                            }
                        >
                            <option value="">Ürün seçin</option>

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
                        İlan Oluştur
                    </button>

                    <Link href={route("listings.index")}>
                        İptal
                    </Link>
                </form>
            </div>
        </>
    );
}
