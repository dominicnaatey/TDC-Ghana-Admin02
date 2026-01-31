import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';

export default function PlotOptions() {
  return (
    <MainLayout>
      <Head title="Plot Options & Prices" />
      <div className="py-20 px-4 max-w-7xl mx-auto text-center">
        <h1 className="text-4xl font-bold mb-6 font-serif">Plot Options & Prices</h1>
        <p className="text-lg text-gray-600">Transparent pricing and flexible options to suit your needs.</p>
        <div className="mt-12 p-12 bg-gray-50 rounded-lg border border-dashed border-gray-300">
          <p className="text-gray-500 italic">Pricing table and options coming soon...</p>
        </div>
      </div>
    </MainLayout>
  );
}
