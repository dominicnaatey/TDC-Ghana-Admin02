import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';

export default function JobOpenings() {
  return (
    <MainLayout>
      <Head title="Job Openings" />
      <div className="py-20 px-4 max-w-7xl mx-auto text-center">
        <h1 className="text-4xl font-bold mb-6 font-serif">Job Openings</h1>
        <p className="text-lg text-gray-600">Join our team and help build the future of Ghana.</p>
        <div className="mt-12 p-12 bg-gray-50 rounded-lg border border-dashed border-gray-300">
          <p className="text-gray-500 italic">No current vacancies. Please check back later.</p>
        </div>
      </div>
    </MainLayout>
  );
}
