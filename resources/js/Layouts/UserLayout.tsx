import React from "react"
import {Link, usePage} from "@inertiajs/react"
import "../../css/mvp.css"


export default function UserLayout({title, children}: { title: string, children: React.ReactNode }) {
    function kelimeBasHarfleriniBuyut(metin) {
        return metin
            .toLowerCase() // Önce tüm harfleri küçük harfe çevirebilirsiniz
            .split(' ')    // Metni kelimelerine ayırır
            .map(kelime => kelime.charAt(0).toUpperCase() + kelime.slice(1)) // Her kelimenin ilk harfini büyütür
            .join(' ');    // Kelimeleri tekrar birleştirir
    }

    // @ts-ignore
    const {url} = usePage();
    // @ts-ignore
    const {user_name} = usePage().props.auth.user;
    // @ts-ignore
    const {company_name}: { company_name: string } = usePage().props

    // @ts-ignore
    // @ts-ignore
    return (
        <div className={'app-shell'}>
            <aside className="sidebar">
                <div className="brand">
                    <div className="brand-mark">K</div>
                    <div>
                        <strong>Kuyumcu B2B</strong>
                        <span>{company_name}</span>
                    </div>
                </div>

                <nav className="nav">


                    {company_name ? (<><Link className={url === "/" ? "active" : null}
                                             href={route('dashboard')}>Dashboard</Link>
                        <Link className={url.includes("/talepler") ? "active" : null}
                              href={route('demands.index')}>Talepler</Link>

                        <Link className={url === "/teklifler" ? "active" : null}
                              href={route('offers.index')}>Teklifler</Link>

                        <Link href={route("documents.index")}>
                            Firma Evrakları
                        </Link>

                        <Link className={url === "/siparisler" ? "active" : null}
                              href={route('orders.index')}>Siparişler</Link></>) : (<>
                        <div className="nav-label">Yönetim</div>
                        <Link className={url === "/admin/firma-onaylari" ? "active" : null}
                              href={route('admin.companies')}>Firma Onayları</Link></>)}

                </nav>

                <div className="sidebar-bottom">
                    <div className="company-mini">
                        <div
                            className="avatar">{company_name ? kelimeBasHarfleriniBuyut(company_name).match(/[A-Z]/g).join('') : 'ÖV'}</div>
                        <div>
                            <strong>{company_name ? company_name : "Ömer Varlık"}</strong>
                            <span>{company_name ? "Firma hesabı" : "Sistem Yöneticisi Hesabı"}</span>
                        </div>
                    </div>
                    <Link href={route("logout")} className="logout">Çıkış yap</Link>
                </div>
            </aside>

            <main className="main">
                <header className="topbar">
                    <div>
                        <div className="eyebrow">B2B TİCARET</div>
                        <h1>{title}</h1>
                    </div>
                    <div className="topbar-actions">
                        {/*<button className="icon-btn" title="Bildirimler">●</button>*/}
                        <div className="user-chip">
                            <div
                                className="avatar small">{company_name ? kelimeBasHarfleriniBuyut(company_name).match(/[A-Z]/g).join('') : 'ÖV'}</div>
                            <div>
                                <strong>{user_name}</strong>
                                <span> {company_name ? "Firma Admini" : "Sistem Yöneticisi"}</span>
                            </div>
                        </div>
                    </div>
                </header>

                <section className="content">
                    {children}
                </section>
            </main>

        </div>
    )
}
