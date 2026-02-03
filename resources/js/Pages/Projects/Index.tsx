import { Head, Link } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import { route } from 'ziggy-js';
import { format } from 'date-fns';
import { MapPin, Calendar } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { asset } from '@/lib/utils';

interface Project {
  id: number;
  title: string;
  slug: string;
  location: string | null;
  start_date: string | null;
  status: string;
  featured_image: string | null;
  description?: string;
}

interface PaginatedProjects {
  data: Project[];
  links: {
    url: string | null;
    label: string;
    active: boolean;
  }[];
}

export default function Index({ projects }: { projects: PaginatedProjects }) {
  return (
    <MainLayout>
      <Head title="Development Projects" />
      
      <div className="py-12 bg-gray-50 min-h-screen">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h1 className="text-3xl md:text-4xl font-bold text-gray-900 font-serif mb-4">Development Projects</h1>
            <p className="text-lg text-gray-600 max-w-2xl mx-auto">
              Discover our latest development projects that are transforming communities across Ghana.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {projects.data.map((project) => (
              <Link 
                key={project.id} 
                href={route('projects.show', project.slug)}
                className="group flex flex-col bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow"
              >
                <div className="aspect-video overflow-hidden">
                  <img 
                    src={project.featured_image ? asset(project.featured_image) : asset("/placeholder.svg")} 
                    alt={project.title} 
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  />
                </div>
                <div className="p-6 flex flex-col flex-1">
                  <div className="flex items-center justify-between mb-3">
                    <Badge className={
                      project.status === "completed" 
                        ? "bg-green-100 text-green-800 hover:bg-green-200" 
                        : project.status === "ongoing" 
                        ? "bg-blue-100 text-blue-800 hover:bg-blue-200" 
                        : "bg-yellow-100 text-yellow-800 hover:bg-yellow-200"
                    }>
                      {project.status.charAt(0).toUpperCase() + project.status.slice(1)}
                    </Badge>
                  </div>
                  
                  <h2 className="text-xl font-bold text-gray-900 mb-2 group-hover:text-primary transition-colors line-clamp-2">
                    {project.title}
                  </h2>

                  <div className="space-y-2 mt-auto">
                    <div className="flex items-center text-sm text-gray-500">
                      <MapPin className="w-4 h-4 mr-2 text-gray-400" />
                      <span className="truncate">{(project.location || 'Unknown').split(',')[0]}</span>
                    </div>
                    <div className="flex items-center text-sm text-gray-500">
                      <Calendar className="w-4 h-4 mr-2 text-gray-400" />
                      <span>{project.start_date ? format(new Date(project.start_date), "MMM yyyy") : 'TBD'}</span>
                    </div>
                  </div>
                </div>
              </Link>
            ))}
          </div>

          {/* Pagination */}
          {projects.links.length > 3 && (
            <div className="mt-12 flex justify-center">
              <nav className="flex items-center gap-1">
                {projects.links.map((link, i) => (
                  link.url ? (
                    <Link
                      key={i}
                      href={link.url}
                      className={`px-4 py-2 text-sm rounded-md transition-colors ${
                        link.active
                          ? 'bg-primary text-white font-medium'
                          : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                      }`}
                      dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                  ) : (
                    <span
                      key={i}
                      className="px-4 py-2 text-sm text-gray-400 border border-gray-200 rounded-md bg-gray-50"
                      dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                  )
                ))}
              </nav>
            </div>
          )}
        </div>
      </div>
    </MainLayout>
  );
}
