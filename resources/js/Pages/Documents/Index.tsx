import UserLayout from "@/Layouts/UserLayout";
import { router } from "@inertiajs/react";
import React, { FormEvent, useState } from "react";

interface Document {
    id: number;
    type: string;
    original_name: string;
    status: string;
    rejection_reason: string | null;
    created_at: string;
}

interface Props {
    documents: Document[];
}

export default function Index({ documents }: Props) {
    const [type, setType] = useState("");
    const [file, setFile] = useState<File | null>(null);

    const submit = (e: FormEvent) => {
        e.preventDefault();

        if (!file) {
            return;
        }

        router.post(
            route("documents.store"),
            {
                type,
                file,
            },
            {
                forceFormData: true,
            }
        );
    };

    return (
        <UserLayout title="Firma Evrakları">
            <div className="panel p-4">
                <h3>Evrak Yükle</h3>

                <form onSubmit={submit}>
                    <div>
                        <label>Evrak Türü</label>

                        <select
                            value={type}
                            onChange={(e) => setType(e.target.value)}
                        >
                            <option value="">Seçiniz</option>
                            <option value="vergi_levhasi">
                                Vergi Levhası
                            </option>
                            <option value="faaliyet_belgesi">
                                Faaliyet Belgesi
                            </option>
                            <option value="yetki_belgesi">
                                Yetki Belgesi
                            </option>
                            <option value="diger">Diğer</option>
                        </select>
                    </div>

                    <div>
                        <label>Dosya</label>

                        <input
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png"
                            onChange={(e) =>
                                setFile(e.target.files?.[0] ?? null)
                            }
                        />
                    </div>

                    <button className={'mt-3'}  type="submit">
                        Evrak Yükle
                    </button>
                </form>
            </div>

            <div className="panel p-4">
                <h3>Yüklenen Evraklar</h3>

                <table>
                    <thead>
                    <tr>
                        <th>Tür</th>
                        <th>Dosya</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                    </tr>
                    </thead>

                    <tbody>
                    {documents.map((document) => (
                        <tr key={document.id}>
                            <td>{document.type}</td>

                            <td>{document.original_name}</td>

                            <td>{document.status}</td>

                            <td>
                                {new Date(
                                    document.created_at
                                ).toLocaleDateString("tr-TR")}
                            </td>
                        </tr>
                    ))}
                    </tbody>
                </table>
            </div>
        </UserLayout>
    );
}
