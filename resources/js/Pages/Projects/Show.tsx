import { Head, Link } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import { route } from 'ziggy-js';
import { format } from 'date-fns';
import { ChevronLeft, MapPin, Calendar, Activity, Info } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { asset } from "@/lib/utils";

interface Project {
  id: number;
  title: string;
  slug: string;
  location: string | null;
  start_date: string | null;
  status: string;
  featured_image: string | null;
  description: string;
  completion_date?: string | null;
  budget?: string | number | null;
}

export default function Show({ project }: { project: Project }) {
  return (
    <MainLayout>
      <Head title={project.title} />
      
      <div className="min-h-screen bg-gray-50 py-12">
        <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          {/* Back Link */}
          <div className="mb-8">
            <Link 
              href={route('projects.index')} 
              className="inline-flex items-center text-gray-600 hover:text-primary transition-colors font-medium"
            >
              <ChevronLeft className="w-5 h-5 mr-1" />
              Back to Projects
            </Link>
          </div>

          <div className="bg-white rounded-2xl overflow-hidden shadow-sm">
            {/* Hero Image */}
            <div className="relative h-64 md:h-96 w-full">
              <img 
                src={project.featured_image ? asset(project.featured_image) : asset("/placeholder.svg")} 
                alt={project.title} 
                className="w-full h-full object-cover" 
              />
              <div className="absolute inset-0 bg-linear-to-t from-black/60 to-transparent flex items-end">
                <div className="p-8 w-full">
                  <Badge className={`mb-4 ${
                    project.status === "completed" 
                      ? "bg-green-500 text-white hover:bg-green-600" 
                      : project.status === "ongoing" 
                      ? "bg-blue-500 text-white hover:bg-blue-600" 
                      : "bg-yellow-500 text-white hover:bg-yellow-600"
                  }`}>
                    {project.status.charAt(0).toUpperCase() + project.status.slice(1)}
                  </Badge>
                  <h1 className="text-3xl md:text-5xl font-bold text-white font-serif mb-2">
                    {project.title}
                  </h1>
                  {project.location && (
                    <div className="flex items-center text-white/90">
                      <MapPin className="w-5 h-5 mr-2" />
                      <span>{project.location}</span>
                    </div>
                  )}
                </div>
              </div>
            </div>
            
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 p-8 md:p-12">
              {/* Main Content */}
              <div className="lg:col-span-2">
                <h2 className="text-2xl font-bold text-gray-900 mb-6 font-serif">Project Overview</h2>
                <div 
                  className="prose prose-lg max-w-none text-gray-700 prose-headings:font-serif prose-headings:text-gray-900 prose-a:text-primary prose-img:rounded-xl" 
                  dangerouslySetInnerHTML={{ __html: project.description || '<p>No description available.</p>' }} 
                />
              </div>

              {/* Sidebar Details */}
              <div className="lg:col-span-1 space-y-6">
                <div className="bg-gray-50 rounded-xl p-6 border border-gray-100">
                  <h3 className="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <Info className="w-5 h-5 mr-2 text-primary" />
                    Project Details
                  </h3>
                  
                  <div className="space-y-4">
                    <div>
                      <span className="text-sm text-gray-500 block mb-1">Status</span>
                      <span className="font-medium text-gray-900 capitalize">{project.status}</span>
                    </div>
                    
                    <div>
                      <span className="text-sm text-gray-500 block mb-1">Start Date</span>
                      <span className="font-medium text-gray-900 flex items-center">
                        <Calendar className="w-4 h-4 mr-2 text-gray-400" />
                        {project.start_date ? format(new Date(project.start_date), "MMMM d, yyyy") : 'TBD'}
                      </span>
                    </div>

                    {project.completion_date && (
                      <div>
                        <span className="text-sm text-gray-500 block mb-1">Completion Date</span>
                        <span className="font-medium text-gray-900 flex items-center">
                          <Activity className="w-4 h-4 mr-2 text-gray-400" />
                          {format(new Date(project.completion_date), "MMMM d, yyyy")}
                        </span>
                      </div>
                    )}

                    {project.budget && (
                      <div>
                        <span className="text-sm text-gray-500 block mb-1">Budget</span>
                        <span className="font-medium text-gray-900">
                           {typeof project.budget === 'number' 
                              ? `GHS ${project.budget.toLocaleString()}` 
                              : project.budget}
                        </span>
                      </div>
                    )}
                  </div>
                </div>

                {/* Contact CTA */}
                <div className="bg-gray-50 p-6 rounded-lg shadow-sm">
                  <h3 className="text-lg font-bold text-gray-900 mb-4 font-serif">Interested in this Project?</h3>
                  <p className="text-gray-600 mb-6">
                    Contact our sales team to learn more about availability and pricing.
                  </p>
                  <Link href={route('contact')} className="block w-full text-center bg-primary text-white py-2 rounded-md hover:bg-primary/90 transition-colors">
                    Contact Us
                  </Link>
                </div>
              </div>
            </div>
          </div>
        </main>
      </div>
    </MainLayout>
  );
}
