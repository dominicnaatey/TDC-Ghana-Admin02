import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import BackgroundHistory from '@/components/about/BackgroundHistory';
import AboutHero from '@/components/about/AboutHero';
import RespectValues from '@/components/about/RespectValues';
import PastManagingDirectors from '@/components/about/PastManagingDirectors';

export default function About() {
  return (
    <MainLayout>
      <Head title="About Us" />
      <AboutHero />
      <BackgroundHistory />
      <RespectValues />
      <PastManagingDirectors />
    </MainLayout>
  );
}
