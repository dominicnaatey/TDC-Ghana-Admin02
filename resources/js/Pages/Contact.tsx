import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import ContactContent from '@/components/contact/content';

export default function Contact() {
  return (
    <MainLayout>
      <Head title="Contact Us" />
      <ContactContent />
    </MainLayout>
  );
}
