import UserLayout from "@/Layouts/UserLayout";
import { Head, router } from "@inertiajs/react";
import React from "react";
import "../../../css/company.css"
interface User {
    name: string;
    email: string;
}
interface Document {
    id: number;
    type: string;
    original_name: string;
    status: string;
    rejection_reason: string | null;
    reviewed_at: string | null;
    file_path: string;
}
interface Company {
    id: number;
    name: string;
    tax_number: string;
    tax_office: string;
    phone: string;
    email: string;
    address: string;
    status: string;
    created_at: string;
    user: User | null;
    documents: Document[];
}

interface Props {
    company: Company;
}

export default function Company({ company }: Props) {
    const approve = () => {
        router.patch(route("admin.companies.approve", company.id));
    };

    const reject = () => {
        router.patch(route("admin.companies.reject", company.id));
    };

    return (
        <>
            <Head title={`Firma İncelemesi - ${company.name}`} />

            <UserLayout title="Firma İncelemesi">
                <div className="page-actions">
                    <div>
                        <p className="muted">
                            Firma başvurusunu incele ve başvuru durumunu
                            değerlendir.
                        </p>
                    </div>

                    <button
                        className="btn btn-secondary"
                        onClick={() =>
                            router.get(route("admin.companies"))
                        }
                    >
                        ← Listeye Dön
                    </button>
                </div>

                <div className="panel">
                    <div className="panel-header">
                        <div>
                            <h2>{company.name}</h2>
                            <span className="muted">
                                Başvuru #{company.id}
                            </span>
                        </div>

                        <span className={`status status-${company.status}`}>
                            {company.status}
                        </span>
                    </div>

                    <div className="detail-grid">
                        <div className="detail-item">
                            <span className="detail-label">
                                Yetkili
                            </span>
                            <strong>
                                {company.user?.name ?? "-"}
                            </strong>
                        </div>

                        <div className="detail-item">
                            <span className="detail-label">
                                E-posta
                            </span>
                            <strong>{company.email}</strong>
                        </div>

                        <div className="detail-item">
                            <span className="detail-label">
                                Telefon
                            </span>
                            <strong>{company.phone}</strong>
                        </div>

                        <div className="detail-item">
                            <span className="detail-label">
                                Vergi Numarası
                            </span>
                            <strong>{company.tax_number}</strong>
                        </div>

                        <div className="detail-item">
                            <span className="detail-label">
                                Vergi Dairesi
                            </span>
                            <strong>{company.tax_office}</strong>
                        </div>

                        <div className="detail-item">
                            <span className="detail-label">
                                Başvuru Tarihi
                            </span>
                            <strong>
                                {new Date(
                                    company.created_at
                                ).toLocaleDateString("tr-TR")}
                            </strong>
                        </div>

                        <div className="detail-item detail-full">
                            <span className="detail-label">
                                Firma Adresi
                            </span>
                            <strong>{company.address}</strong>
                        </div>
                    </div>
                </div>

                {company.status === "pending" && (
                    <div className="panel">
                        <div className="page-actions">
                            <div>
                                <strong>Başvuru Kararı</strong>
                                <p className="muted">
                                    Firma bilgilerini kontrol ettikten sonra
                                    başvuruyu onaylayabilir veya reddedebilirsin.
                                </p>
                            </div>

                            <div className="actions">
                                <button
                                    className="btn btn-danger"
                                    onClick={reject}
                                >
                                    Reddet
                                </button>

                                <button
                                    className="btn btn-primary"
                                    onClick={approve}
                                >
                                    Onayla
                                </button>
                            </div>
                        </div>
                    </div>
                )}
                <div className="panel">
                    <div className="panel-header">
                        <div>
                            <h2>Firma Evrakları</h2>
                            <span className="muted">
                Yüklenen firma belgeleri
            </span>
                        </div>
                    </div>

                    {company.documents.length === 0 ? (
                        <p className="muted">
                            Henüz evrak yüklenmemiş.
                        </p>
                    ) : (
                        <table>
                            <thead>
                            <tr>
                                <th>Evrak</th>
                                <th>Dosya</th>
                                <th>Durum</th>
                                <th></th>
                            </tr>
                            </thead>

                            <tbody>
                            {company.documents.map((document) => (
                                <tr key={document.id}>
                                    <td>{document.type}</td>

                                    <td>{document.original_name}</td>

                                    <td>{document.status}</td>

                                    <td>
                                        <a
                                            href={route("admin.document.view", {
                                                company: company.id,
                                                document: document.id,
                                            })}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                                        >
                                            Görüntüle
                                        </a>
                                        {document.status === "pending" && (
                                            <>
                                                <button
                                                    className="btn btn-primary btn-sm"
                                                    onClick={() =>
                                                        router.patch(
                                                            route(
                                                                "admin.document.approve",
                                                                {
                                                                    company: company.id,
                                                                    document: document.id,
                                                                }
                                                            )
                                                        )
                                                    }
                                                >
                                                    Onayla
                                                </button>

                                                <button
                                                    className="btn btn-danger btn-sm"
                                                    onClick={() =>
                                                        router.patch(
                                                            route(
                                                                "admin.document.reject",
                                                                {
                                                                    company: company.id,
                                                                    document: document.id,
                                                                }
                                                            )
                                                        )
                                                    }
                                                >
                                                    Reddet
                                                </button>
                                            </>
                                        )}
                                        <button
                                            type="button"
                                            onClick={() =>
                                                router.patch(
                                                    route("admin.companies.suspend", company.id)
                                                )
                                            }
                                            className="rounded-md bg-yellow-500 px-4 py-2 text-sm font-medium text-white hover:bg-yellow-600"
                                        >
                                            Askıya Al
                                        </button>

                                        <button
                                            type="button"
                                            onClick={() =>
                                                router.patch(
                                                    route("admin.companies.ban", company.id)
                                                )
                                            }
                                            className="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
                                        >
                                            Kalıcı Yasakla
                                        </button>
                                    </td>

                                </tr>
                            ))}
                            </tbody>
                        </table>
                    )}
                </div>
            </UserLayout>
        </>
    );
}
