import React from "react";
import UserLayout from "@/Layouts/UserLayout";
import {Head,Link} from "@inertiajs/react";

interface ProductCategory {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    category: ProductCategory;
}

interface Demand {
    id: number;
    quantity: string;
    unit_price: number;
    expires_at: string;
    description: string | null;
    status: string;
    product: Product;
}

interface Props {
    demands: Demand[];
}

export default function Index({ demands }: Props): React.ReactElement {
    return (
        <UserLayout title="Talepler">
            <div className="page-action">
                <div>
                    <p className="muted">
                        Alım taleplerini yönet ve gelen teklifleri incele
                    </p>
                </div>

                <Link
                    href={route('demands.create')}
                    className="btn btn-primary"
                >
                    + Yeni Talep
                </Link>
            </div>

            <div className="filters">
                <input
                    className="input"
                    placeholder="Talep no veya ürün ara..."
                />

                <select className="input">
                    <option value="">Tüm durumlar</option>
                    <option value="open">Açık</option>
                    <option value="pending">Teklif bekliyor</option>
                    <option value="closed">Kapalı</option>
                </select>
            </div>

            <div className="panel">
                <table>
                    <thead>
                    <tr>
                        <th>Talep</th>
                        <th>Ürün</th>
                        <th>Miktar</th>
                        <th>Teklif</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    {demands.map((demand) => (
                        <tr key={demand.id}>
                            <td>
                                <strong>
                                    #TR-{demand.id}
                                </strong>
                                <br />

                                <span className="muted">
                                        {new Date(
                                            demand.expires_at
                                        ).toLocaleDateString('tr-TR')}
                                    </span>
                            </td>

                            <td>
                                <strong>
                                    {demand.product.name}
                                </strong>
                                <br />

                                <span className="muted">
                                        {demand.product.category.name}
                                    </span>
                            </td>

                            <td>
                                { parseInt(demand.quantity)}
                            </td>

                            <td>
                                {demand.unit_price
                                    ? demand.unit_price.toLocaleString(
                                        'tr-TR',
                                        {
                                            style: 'currency',
                                            currency: 'TRY',
                                        }
                                    )
                                    : '-'}
                            </td>

                            <td>
                                    <span
                                        className={`status status-${demand.status}`}
                                    >
                                        {demand.status}
                                    </span>
                            </td>

                            <td>
                                <Link
                                    href={route(
                                        'demands.show',
                                        demand.id
                                    )}
                                    className="btn"
                                >
                                    Görüntüle
                                </Link>
                            </td>
                        </tr>
                    ))}
                    </tbody>
                </table>
            </div>
        </UserLayout>
    );
}
