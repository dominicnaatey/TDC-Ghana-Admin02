import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';

export default function WhyChoose() {
  return (
    <MainLayout>
      <Head title="Why Choose TDC Plots" />
      <div className="py-20 px-4 max-w-7xl mx-auto text-center">
        <h1 className="text-4xl font-bold mb-6 font-serif">Why Choose TDC Plots</h1>
        <p className="text-lg text-gray-600">Discover the benefits of investing with Ghana's premier developer.</p>
        <div className="mt-12 p-12 bg-gray-50 rounded-lg border border-dashed border-gray-300">
          <p className="text-gray-500 italic">Value proposition content coming soon...</p>
        </div>
      </div>
    </MainLayout>
  );
}
