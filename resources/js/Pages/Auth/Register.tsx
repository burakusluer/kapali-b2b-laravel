import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, Link, useForm } from '@inertiajs/react';
import React from 'react';
import { FormEventHandler } from 'react';

export default function Register() {
    const { data, setData, post, processing, errors } = useForm({
        company_name: '',
        tax_number: '',
        tax_office: '',
        phone: '',
        address: '',
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();

        post(route('register'));
    };

    // @ts-ignore
    // @ts-ignore
    // @ts-ignore
    return (
        <>
            <Head title="Firma Başvurusu" />

            <div className="min-h-screen bg-gray-50 px-4 py-10">
                <div className="mx-auto max-w-3xl">
                    {/* Header */}
                    <div className="mb-8 text-center">
                        <h1 className="text-3xl font-bold text-gray-900">
                            Firma Başvurusu
                        </h1>

                        <p className="mt-2 text-sm text-gray-600">
                            Kıymet Ağ platformuna firma hesabı oluşturun.
                        </p>
                    </div>

                    <form
                        onSubmit={submit}
                        className="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8"
                    >
                        {/* Firma Bilgileri */}
                        <div>
                            <h2 className="text-lg font-semibold text-gray-900">
                                Firma Bilgileri
                            </h2>

                            <p className="mt-1 text-sm text-gray-500">
                                Firmanıza ait resmi bilgileri girin.
                            </p>

                            <div className="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div className="sm:col-span-2">
                                    <InputLabel
                                        htmlFor="company_name"
                                        value="Firma Adı" children={undefined}                                    />

                                    <TextInput
                                        id="company_name"
                                        className="mt-1 block w-full"
                                        value={data.company_name}
                                        onChange={(e) =>
                                            setData('company_name', e.target.value)
                                        }
                                        required
                                    />

                                    <InputError
                                        message={errors.company_name}
                                        className="mt-2"
                                    />
                                </div>

                                <div>
                                    <InputLabel
                                        htmlFor="tax_number"
                                        value="Vergi Numarası" children={undefined}                                    />

                                    <TextInput
                                        id="tax_number"
                                        className="mt-1 block w-full"
                                        value={data.tax_number}
                                        onChange={(e) =>
                                            setData('tax_number', e.target.value)
                                        }
                                        required
                                    />

                                    <InputError
                                        message={errors.tax_number}
                                        className="mt-2"
                                    />
                                </div>

                                <div>
                                    <InputLabel
                                        htmlFor="tax_office"
                                        value="Vergi Dairesi"
                                    />

                                    <TextInput
                                        id="tax_office"
                                        className="mt-1 block w-full"
                                        value={data.tax_office}
                                        onChange={(e) =>
                                            setData('tax_office', e.target.value)
                                        }
                                        required
                                    />

                                    <InputError
                                        message={errors.tax_office}
                                        className="mt-2"
                                    />
                                </div>

                                <div>
                                    <InputLabel
                                        htmlFor="phone"
                                        value="Telefon"
                                    />

                                    <TextInput
                                        id="phone"
                                        type="tel"
                                        className="mt-1 block w-full"
                                        value={data.phone}
                                        onChange={(e) =>
                                            setData('phone', e.target.value)
                                        }
                                        required
                                    />

                                    <InputError
                                        message={errors.phone}
                                        className="mt-2"
                                    />
                                </div>

                                <div>
                                    <InputLabel
                                        htmlFor="email"
                                        value="Firma E-postası"
                                    />

                                    <TextInput
                                        id="email"
                                        type="email"
                                        className="mt-1 block w-full"
                                        value={data.email}
                                        onChange={(e) =>
                                            setData('email', e.target.value)
                                        }
                                        required
                                    />

                                    <InputError
                                        message={errors.email}
                                        className="mt-2"
                                    />
                                </div>

                                <div className="sm:col-span-2">
                                    <InputLabel
                                        htmlFor="address"
                                        value="Firma Adresi"
                                    />

                                    <textarea
                                        id="address"
                                        rows={3}
                                        className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        value={data.address}
                                        onChange={(e) =>
                                            setData('address', e.target.value)
                                        }
                                        required
                                    />

                                    <InputError
                                        message={errors.address}
                                        className="mt-2"
                                    />
                                </div>
                            </div>
                        </div>

                        {/* Yetkili Bilgileri */}
                        <div className="mt-10 border-t border-gray-200 pt-8">
                            <h2 className="text-lg font-semibold text-gray-900">
                                Yetkili Bilgileri
                            </h2>

                            <p className="mt-1 text-sm text-gray-500">
                                Platform hesabını kullanacak yetkili kişinin
                                bilgileri.
                            </p>

                            <div className="mt-6">
                                <InputLabel
                                    htmlFor="name"
                                    value="Ad Soyad"
                                />

                                <TextInput
                                    id="name"
                                    className="mt-1 block w-full"
                                    value={data.name}
                                    onChange={(e) =>
                                        setData('name', e.target.value)
                                    }
                                    required
                                />

                                <InputError
                                    message={errors.name}
                                    className="mt-2"
                                />
                            </div>
                        </div>

                        {/* Şifre */}
                        <div className="mt-10 border-t border-gray-200 pt-8">
                            <h2 className="text-lg font-semibold text-gray-900">
                                Hesap Güvenliği
                            </h2>

                            <div className="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <InputLabel
                                        htmlFor="password"
                                        value="Şifre"
                                    />

                                    <TextInput
                                        id="password"
                                        type="password"
                                        className="mt-1 block w-full"
                                        value={data.password}
                                        onChange={(e) =>
                                            setData('password', e.target.value)
                                        }
                                        required
                                    />

                                    <InputError
                                        message={errors.password}
                                        className="mt-2"
                                    />
                                </div>

                                <div>
                                    <InputLabel
                                        htmlFor="password_confirmation"
                                        value="Şifre Tekrar"
                                    />

                                    <TextInput
                                        id="password_confirmation"
                                        type="password"
                                        className="mt-1 block w-full"
                                        value={data.password_confirmation}
                                        onChange={(e) =>
                                            setData(
                                                'password_confirmation',
                                                e.target.value,
                                            )
                                        }
                                        required
                                    />
                                </div>
                            </div>
                        </div>

                        {/* Footer */}
                        <div className="mt-10 flex flex-col-reverse gap-4 border-t border-gray-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <Link
                                href={route('login')}
                                className="text-center text-sm text-gray-600 underline hover:text-gray-900 sm:text-left"
                            >
                                Zaten hesabınız var mı? Giriş yapın
                            </Link>

                            <PrimaryButton
                                disabled={processing}
                                className="justify-center px-8 py-3"
                            >
                                {processing
                                    ? 'Başvuruluyor...'
                                    : 'Firma Başvurusu Yap'}
                            </PrimaryButton>
                        </div>
                    </form>

                    <p className="mt-5 text-center text-xs text-gray-500">
                        Başvurunuz admin tarafından incelendikten sonra
                        hesabınız aktif hale getirilecektir.
                    </p>
                </div>
            </div>
        </>
    );
}
