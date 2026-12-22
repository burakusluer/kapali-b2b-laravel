import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import UserLayout from '@/Layouts/UserLayout';

interface Category {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    category: Category;
}

interface Props {
    products: Product[];
}

export default function Create({ products }: Props): React.ReactElement {
    const { data, setData, post, processing, errors } = useForm({
        product_id: '',
        quantity: '',
        unit_price: '',
        expires_at: '',
        description: '',
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();

        post(route('demands.store'));
    };

    return (
        <UserLayout title="Yeni Talep">
            <Head title="Yeni Talep" />

            <div className="page-action">
                <div>
                    <h2>Yeni Talep</h2>

                    <p className="muted">
                        Satın almak istediğiniz ürün için talep oluşturun.
                    </p>
                </div>

                <Link
                    href={route('demands.index')}
                    className="btn"
                >
                    ← Taleplere Dön
                </Link>
            </div>

            <div className="panel">
                <form onSubmit={submit}>
                    <div className="form-group">
                        <label htmlFor="product_id">
                            Ürün
                        </label>

                        <select
                            id="product_id"
                            className="input"
                            value={data.product_id}
                            onChange={(e) =>
                                setData('product_id', e.target.value)
                            }
                        >
                            <option value="">
                                Ürün seçin
                            </option>

                            {products.map((product) => (
                                <option
                                    key={product.id}
                                    value={product.id}
                                >
                                    {product.name} -{' '}
                                    {product.category.name}
                                </option>
                            ))}
                        </select>

                        {errors.product_id && (
                            <div className="form-error">
                                {errors.product_id}
                            </div>
                        )}
                    </div>

                    <div className="form-group">
                        <label htmlFor="quantity">
                            Miktar
                        </label>

                        <input
                            id="quantity"
                            type="number"
                            min="0"
                            step="0.01"
                            className="input"
                            value={data.quantity}
                            onChange={(e) =>
                                setData('quantity', e.target.value)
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
                                setData('unit_price', e.target.value)
                            }
                        />

                        {errors.unit_price && (
                            <div className="form-error">
                                {errors.unit_price}
                            </div>
                        )}
                    </div>

                    <div className="form-group">
                        <label htmlFor="expires_at">
                            Son Teklif Tarihi
                        </label>

                        <input
                            id="expires_at"
                            type="datetime-local"
                            className="input"
                            value={data.expires_at}
                            onChange={(e) =>
                                setData('expires_at', e.target.value)
                            }
                        />

                        {errors.expires_at && (
                            <div className="form-error">
                                {errors.expires_at}
                            </div>
                        )}
                    </div>

                    <div className="form-group">
                        <label htmlFor="description">
                            Açıklama
                        </label>

                        <textarea
                            id="description"
                            className="input"
                            rows={5}
                            value={data.description}
                            onChange={(e) =>
                                setData('description', e.target.value)
                            }
                        />

                        {errors.description && (
                            <div className="form-error">
                                {errors.description}
                            </div>
                        )}
                    </div>

                    <button
                        type="submit"
                        className="btn btn-primary"
                        disabled={processing}
                    >
                        {processing
                            ? 'Oluşturuluyor...'
                            : 'Talep Oluştur'}
                    </button>
                </form>
            </div>
        </UserLayout>
    );
}
