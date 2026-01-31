import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';

export default function ServicedPlots() {
  return (
    <MainLayout>
      <Head title="Serviced Plots" />
      <div className="py-20 px-4 max-w-7xl mx-auto text-center">
        <h1 className="text-4xl font-bold mb-6 font-serif">Serviced Plots</h1>
        <p className="text-lg text-gray-600">Premium land with world-class infrastructure in prime locations.</p>
        <div className="mt-12 p-12 bg-gray-50 rounded-lg border border-dashed border-gray-300">
          <p className="text-gray-500 italic">Overview of serviced plots coming soon...</p>
        </div>
      </div>
    </MainLayout>
  );
}
