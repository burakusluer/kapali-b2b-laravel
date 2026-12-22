import { router,usePage  } from "@inertiajs/react";
import React, { FormEvent, useState } from "react";

interface Company {
    id: number;
    name: string;
    status: string;
}

interface Document {
    id: number;
    type: string;
    original_name: string;
    status: string;
    created_at: string;
}

interface Props {
    company: Company;
    documents: Document[];
}

export default function Show({ company, documents }: Props) {
    const { flash } = usePage().props as {
        flash?: {
            success?: string;
        };
    };
    const [type, setType] = useState("");
    const [file, setFile] = useState<File | null>(null);

    const submit = (e: FormEvent) => {
        e.preventDefault();

        if (!file || !type) {
            return;
        }

        router.post(
            route("application.document.upload", {
                token: window.location.pathname.split("/").pop(),
            }),
            {
                type,
                file,
            },
            {
                forceFormData: true,
                onSuccess: () => {
                    // İşlem başarılı olduğunda formu temizle
                    setType("");
                    setFile(null);

                    // File input elementinin görselini de sıfırlamak için
                    const fileInput = document.getElementById('file') as HTMLInputElement;
                    if (fileInput) fileInput.value = '';
                },
            }
        );
    };

    return (
        <div>
            <h1>Firma Başvurusu</h1>

            <h2>{company.name}</h2>

            <p>
                Başvurunuz alınmıştır. Firma onayı için gerekli
                evrakları yükleyiniz.
            </p>
            {flash?.success && (
                <div className="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {flash.success}
                </div>
            )}
            <form
                onSubmit={submit}
                className="mt-6 rounded-xl border border-gray-200 bg-gray-50 p-5"
            >
                <div className="grid gap-5 sm:grid-cols-2">

                    {/* Evrak Türü */}
                    <div>
                        <label
                            htmlFor="type"
                            className="block text-sm font-medium text-gray-700"
                        >
                            Evrak Türü
                        </label>

                        <select
                            id="type"
                            value={type}
                            onChange={(e) => setType(e.target.value)}
                            className="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Evrak türü seçin</option>
                            <option value="vergi_levhasi">
                                Vergi Levhası
                            </option>
                            <option value="faaliyet_belgesi">
                                Faaliyet Belgesi
                            </option>
                            <option value="yetki_belgesi">
                                Yetki Belgesi
                            </option>
                            <option value="diger">
                                Diğer
                            </option>
                        </select>
                    </div>

                    {/* Dosya */}
                    <div>
                        <label
                            htmlFor="file"
                            className="block text-sm font-medium text-gray-700"
                        >
                            Evrak Dosyası
                        </label>

                        <input
                            id="file"
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png"
                            onChange={(e) =>
                                setFile(e.target.files?.[0] ?? null)
                            }
                            className="mt-1 block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-medium"
                        />

                        <p className="mt-1 text-xs text-gray-500">
                            PDF, JPG veya PNG. Maksimum 5 MB.
                        </p>
                    </div>
                </div>

                <div className="mt-5 flex justify-end">
                    <button
                        type="submit"
                        disabled={!type || !file}
                        className="rounded-lg bg-gray-500 px-5 py-2.5 text-sm font-medium text-black hover:bg-amber-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Evrak Yükle
                    </button>
                </div>
            </form>

            <hr />

            <h2>Yüklenen Evraklar</h2>

            {documents.map((document) => (
                <div key={document.id}>
                    <strong>{document.type}</strong>
                    {" - "}
                    {document.original_name}
                    {" - "}
                    {document.status}
                </div>
            ))}
        </div>
    );
}
