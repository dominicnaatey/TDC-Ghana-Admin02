import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import JobOpeningsClient from "@/components/careers/JobOpeningsClient";

export default function JobOpeningsPage() {
  return (
    <MainLayout>
      <Head>
        <title>Job Openings | TDC Ghana</title>
        <meta name="description" content="Explore current job opportunities at TDC Ghana. Filter by department, location, or job type and apply online." />
        <meta property="og:title" content="Job Openings | TDC Ghana" />
        <meta property="og:description" content="Explore current job opportunities at TDC Ghana." />
        <meta property="og:type" content="website" />
      </Head>
      <JobOpeningsClient />
    </MainLayout>
  );
}
