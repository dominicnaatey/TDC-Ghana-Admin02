import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';

export default function Contact() {
  return (
    <MainLayout>
      <Head title="Contact Us" />
      <div className="py-20 px-4 max-w-7xl mx-auto">
        <h1 className="text-4xl font-bold mb-6 font-serif text-center">Contact Us</h1>
        <p className="text-lg text-gray-600 text-center mb-12">We'd love to hear from you. Get in touch with our team.</p>
        
        <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
          <div className="bg-gray-50 p-8 rounded-lg">
            <h2 className="text-2xl font-bold mb-4">Head Office</h2>
            <div className="space-y-4 text-gray-700">
              <p><strong>Address:</strong> P. O. Box CO 46, Tema, Ghana</p>
              <p><strong>Phone:</strong> +233 303 202 731 / +233 303 202 732</p>
              <p><strong>Email:</strong> info@tdc.com.gh</p>
            </div>
          </div>
          
          <div className="bg-gray-50 p-8 rounded-lg">
            <h2 className="text-2xl font-bold mb-4">Send us a message</h2>
            <form className="space-y-4">
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text" className="w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent" />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" className="w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent" />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea rows={4} className="w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent"></textarea>
              </div>
              <button type="submit" className="bg-accent text-white px-6 py-2 rounded-md hover:bg-accent/90 transition-colors">
                Send Message
              </button>
            </form>
          </div>
        </div>
      </div>
    </MainLayout>
  );
}
