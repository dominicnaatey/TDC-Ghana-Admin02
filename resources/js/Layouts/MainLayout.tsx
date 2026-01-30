import React, { PropsWithChildren } from 'react';
import Header from '@/Components/header';
import Footer from '@/Components/footer';
import { Head } from '@inertiajs/react';

export default function MainLayout({ children }: PropsWithChildren) {
    return (
        <div className="min-h-screen bg-white text-gray-900 font-sans">
            <Head>
                <link rel="icon" href="/tdc_logo.ico" />
            </Head>
            <Header />
            <main className="w-full min-h-screen">
                {children}
            </main>
            <Footer />
        </div>
    );
}
