import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import ConsultancyServiceClient from "@/components/careers/ConsultancyServiceClient";

export default function ConsultancyServicePage() {
  return (
    <MainLayout>
      <Head>
        <title>Consultancy Services | TDC Ghana</title>
        <meta name="description" content="Professional consulting services for housing, land development, and urban planning. Explore services, pricing, and inquire directly." />
        <meta property="og:title" content="Consultancy Services | TDC Ghana" />
        <meta property="og:description" content="Professional consulting services for housing and land development." />
        <meta property="og:type" content="website" />
      </Head>
      <ConsultancyServiceClient />
    </MainLayout>
  );
}
