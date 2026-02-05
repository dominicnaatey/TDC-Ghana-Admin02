import { Head, Link } from '@inertiajs/react';
import { route } from 'ziggy-js';
import MainLayout from '@/Layouts/MainLayout';
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Separator } from "@/components/ui/separator";
import { 
  MapPin, 
  ArrowLeft, 
  Phone, 
  MessageCircle,
  Mail, 
  CheckCircle,
  Clock,
  Building,
  Target
} from "lucide-react";
import LightboxGallery from "@/components/gallery/LightboxGallery";

interface Project {
  title: string;
  status: string;
  project_type: string;
  location?: string;
  featured_image?: string;
  image_collection?: string[];
  description: string;
  announcement?: string;
  apartment_types?: { type: string; floor_area_sqm: number }[];
  payment_details?: {
    bank: string;
    account_number: string;
    currency: string;
  };
  note?: string;
  facilities?: string[];
  features?: string[];
}

interface ContactInfo {
  telephone?: string;
  mobile_numbers?: string[];
  whatsapp?: string;
}

export default function Show({ project, contactInfo }: { project: Project, contactInfo?: ContactInfo }) {
  if (!project) {
    return (
      <MainLayout>
         <Head title="Project Not Found" />
         <div className="min-h-screen flex items-center justify-center bg-gray-50">
            <div className="text-center">
              <h1 className="text-2xl font-bold text-gray-900 mb-4">Project Not Found</h1>
              <p className="text-gray-600 mb-6">The project you are looking for does not exist.</p>
              <Button asChild>
                <Link href={route('projects.index')}>Back to Projects</Link>
              </Button>
            </div>
         </div>
      </MainLayout>
    );
  }

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'completed':
        return 'bg-green-100 text-green-800';
      case 'ongoing':
        return 'bg-blue-100 text-blue-800';
      case 'planning':
        return 'bg-yellow-100 text-yellow-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  return (
    <MainLayout>
      <Head title={project.title} />
      
      <div className="min-h-screen bg-gray-50">
        {/* Header */}
        <div className="bg-white border-b">
          <div className="container max-w-7xl mx-auto px-4 py-6">
            <Button variant="ghost" asChild className="mb-4 pl-0 hover:bg-transparent">
              <Link href={route('projects.index')} className="flex items-center text-gray-600 hover:text-primary">
                <ArrowLeft className="w-4 h-4 mr-2" />
                Back to Projects
              </Link>
            </Button>
            
            <div className="flex items-start justify-between">
              <div className="flex-1">
                <div className="flex items-center gap-3 mb-4">
                  <Badge 
                    className={`${getStatusColor(project.status)} border-0 hover:${getStatusColor(project.status)}`}
                  >
                    {project.status === 'completed' && <CheckCircle className="w-3 h-3 mr-1" />}
                    {project.status === 'ongoing' && <Clock className="w-3 h-3 mr-1" />}
                    {project.status === 'planning' && <Target className="w-3 h-3 mr-1" />}
                    {project.status.charAt(0).toUpperCase() + project.status.slice(1)}
                  </Badge>
                  <Badge variant="outline">{project.project_type}</Badge>
                </div>
                
                <h1 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4 font-serif">
                  {project.title}
                </h1>
                
                {project.location && (
                  <div className="flex items-center text-gray-600 mb-4">
                    <MapPin className="w-5 h-5 mr-2" />
                    <span className="text-lg">{project.location}</span>
                  </div>
                )}
              </div>
            </div>
          </div>
        </div>

        <div className="container max-w-7xl mx-auto px-4 py-12">
          <div className="grid gap-8 lg:grid-cols-3">
            {/* Main Content */}
            <div className="lg:col-span-2 space-y-8">
              {/* Project Image */}
              <Card className="overflow-hidden border-0 shadow-sm">
                {project.image_collection && project.image_collection.length > 0 ? (
                  <LightboxGallery images={project.image_collection} />
                ) : (
                  // Single featured image
                  <div className="aspect-video">
                    <img
                      src={project.featured_image || "/placeholder.svg"}
                      alt={project.title}
                      className="w-full h-full object-cover"
                    />
                  </div>
                )}
              </Card>

              {/* Project Description */}
              <Card className="border-0 shadow-sm">
                <CardContent className="pt-6">
                  <div className="prose prose-lg max-w-none text-gray-700 leading-relaxed" 
                       dangerouslySetInnerHTML={{ __html: project.description.replace(/\n/g, '<br />') }} />
                </CardContent>
              </Card>

              {/* Project Overview */}
              <Card className="border-0 shadow-sm">
                <CardHeader>
                  <CardTitle className="flex items-center gap-2">
                    <Building className="w-5 h-5" />
                    Project Overview
                  </CardTitle>
                </CardHeader>
                <CardContent className="space-y-6">
                  {/* Announcement Section */}
                  {project.announcement && (
                    <>
                      <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 className="font-semibold text-blue-900 mb-2">Announcement</h4>
                        <p className="text-blue-800">{project.announcement}</p>
                      </div>
                      <Separator />
                    </>
                  )}

                  {/* Apartment Types Section */}
                  {project.apartment_types && (
                    <>
                      <div>
                        <h4 className="font-semibold text-gray-900 mb-4">Available Apartment Types</h4>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                          {project.apartment_types.map((apt, index) => (
                            <div key={index} className="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                              <h5 className="font-medium text-gray-900 mb-2">{apt.type}</h5>
                              <div className="flex items-center text-gray-600">
                                <span className="text-sm">Floor Area: </span>
                                <span className="font-semibold ml-1">{apt.floor_area_sqm} sqm</span>
                              </div>
                            </div>
                          ))}
                        </div>
                      </div>
                      <Separator />
                    </>
                  )}

                  {/* Payment Information */}
                  {project.payment_details && (
                    <>
                      <div className="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h4 className="font-semibold text-green-900 mb-3">Payment Information</h4>
                        <div className="space-y-2">
                          <div className="flex justify-between">
                            <span className="text-green-800">Bank:</span>
                            <span className="font-medium text-green-900">{project.payment_details.bank}</span>
                          </div>
                          <div className="flex justify-between">
                            <span className="text-green-800">Account Number:</span>
                            <span className="font-medium text-green-900">{project.payment_details.account_number}</span>
                          </div>
                          <div className="flex justify-between">
                            <span className="text-green-800">Currency:</span>
                            <span className="font-medium text-green-900">{project.payment_details.currency}</span>
                          </div>
                        </div>
                        {project.note && (
                          <div className="mt-3 pt-3 border-t border-green-200">
                            <p className="text-sm text-green-800 italic">{project.note}</p>
                          </div>
                        )}
                      </div>
                      <Separator />
                    </>
                  )}

                  {/* Facilities & Features */}
                  {(project.facilities || project.features) && (
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                      {project.facilities && (
                        <div>
                          <h4 className="font-semibold text-gray-900 mb-3">Facilities</h4>
                          <ul className="space-y-2">
                            {project.facilities.map((facility, index) => (
                              <li key={index} className="flex items-center text-gray-600">
                                <CheckCircle className="w-4 h-4 mr-2 text-green-600" />
                                {facility}
                              </li>
                            ))}
                          </ul>
                        </div>
                      )}
                      
                      {project.features && (
                        <div>
                          <h4 className="font-semibold text-gray-900 mb-3">Features</h4>
                          <ul className="space-y-2">
                            {project.features.map((feature, index) => (
                              <li key={index} className="flex items-center text-gray-600">
                                <CheckCircle className="w-4 h-4 mr-2 text-green-600" />
                                {feature}
                              </li>
                            ))}
                          </ul>
                        </div>
                      )}
                    </div>
                  )}
                </CardContent>
              </Card>
            </div>

            {/* Sidebar */}
            <div className="space-y-6 lg:sticky lg:top-24 lg:self-start">
              {/* Contact Information */}
              <Card className="border-0 shadow-sm">
                <CardHeader>
                  <CardTitle>Get More Information</CardTitle>
                </CardHeader>
                <CardContent className="space-y-4">
                  {/* Global Contact Info */}
                  {contactInfo ? (
                    <>
                      {contactInfo.telephone && (
                        <Button className="w-full bg-[#0D3562] hover:bg-[#0D3562]/90" size="lg" asChild>
                          <a href={`tel:${contactInfo.telephone}`}>
                            <Phone className="w-4 h-4 mr-2" />
                            {contactInfo.telephone}
                          </a>
                        </Button>
                      )}

                      {contactInfo.mobile_numbers && Array.isArray(contactInfo.mobile_numbers) && contactInfo.mobile_numbers.map((mobile: string, index: number) => (
                        <Button key={index} className="w-full bg-[#0D3562] hover:bg-[#0D3562]/90" size="lg" asChild>
                          <a href={`tel:${mobile}`}>
                            <Phone className="w-4 h-4 mr-2" />
                            {mobile}
                          </a>
                        </Button>
                      ))}

                      {contactInfo.whatsapp && (
                        <Button variant="outline" className="w-full bg-green-50 hover:bg-green-100 hover:text-green-900 text-green-700 border-green-200" size="lg" asChild>
                          <a href={`https://wa.me/${contactInfo.whatsapp.replace(/[^0-9]/g, '')}`} target="_blank" rel="noopener noreferrer">
                            <MessageCircle className="w-4 h-4 mr-2" />
                            {contactInfo.whatsapp}
                          </a>
                        </Button>
                      )}

                      <Button variant="outline" className="w-full" size="lg" asChild>
                         <Link href={route('contact')}>
                           <Mail className="w-4 h-4 mr-2" />
                           Email Inquiry
                         </Link>
                      </Button>
                    </>
                  ) : (
                    <>
                      <Button className="w-full bg-[#0D3562] hover:bg-[#0D3562]/90" size="lg" asChild>
                        <a href="tel:+233303202106">
                          <Phone className="w-4 h-4 mr-2" />
                          Call: +233 303 202 106
                        </a>
                      </Button>
                      <Button variant="outline" className="w-full" size="lg" asChild>
                         <Link href={route('contact')}>
                           <Mail className="w-4 h-4 mr-2" />
                           Email Inquiry
                         </Link>
                      </Button>
                    </>
                  )}
                </CardContent>
              </Card>
            </div>
          </div>
        </div>
      </div>
    </MainLayout>
  );
}