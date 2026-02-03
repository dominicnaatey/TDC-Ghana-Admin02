import { PropsWithChildren } from 'react';
import Header from '@/components/header';
import Footer from '@/components/footer';
import { Head } from '@inertiajs/react';
import { asset } from "@/Pages/utils";

export default function MainLayout({ children }: PropsWithChildren) {
    return (
        <div className="min-h-screen bg-white text-gray-900 font-sans">
            <Head>
                <link rel="icon" href={asset("/tdc_logo.ico")} />
            </Head>
            <Header />
            <main className="w-full min-h-screen">
                {children}
            </main>
            <Footer />
        </div>
    );
}
