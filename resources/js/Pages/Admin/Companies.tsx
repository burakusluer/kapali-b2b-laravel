import UserLayout from "@/Layouts/UserLayout";
import React from "react";
import {router} from "@inertiajs/react";

interface User {
    id: number;
    name: string;
}

interface Company {
    id: number;
    name: string;
    tax_number: string;
    address: string;
    status: string;
    created_at: string;
    user: User | null;
}

interface Props {
    companies: Company[];
}
export  default function Companies({companies}:Props){
    return(
        <UserLayout title={'Firma Onayları'}>
            <div className="page-actions"><p className="muted">Platforma katılmak isteyen firmaları incele ve
                onayla.</p></div>
            <div className="panel">
                <table>
                    <thead>
                    <tr>
                        <th>Firma</th>
                        <th>Yetkili</th>
                        <th>Vergi No</th>
                        <th>Başvuru</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    {companies.map((company) => (
                        <tr key={company.id}>
                            <td>
                                <strong>{company.name}</strong>
                                <br />
                                <span className="muted">
                    {company.address}
                </span>
                            </td>

                            <td>
                                {company.user?.name ?? "-"}
                            </td>

                            <td>
                                {company.tax_number}
                            </td>

                            <td>
                                {new Date(company.created_at).toLocaleDateString("tr-TR")}
                            </td>

                            <td>
                                {company.status}
                            </td>

                            <td>
                                <button
                                    className="btn btn-primary btn-sm"
                                    onClick={() =>
                                        router.get(route("admin.company", company.id))
                                    }
                                >
                                    İncele
                                </button>
                            </td>
                        </tr>
                    ))}
                    </tbody>
                </table>
            </div>
        </UserLayout>
    )
}
