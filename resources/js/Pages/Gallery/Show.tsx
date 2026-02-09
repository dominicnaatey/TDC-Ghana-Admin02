import { Head, Link } from '@inertiajs/react';
import { route } from 'ziggy-js';
import MainLayout from '@/Layouts/MainLayout';
import LightboxGallery from '@/components/gallery/LightboxGallery';
import { Button } from "@/components/ui/button";
import { ArrowLeft } from "lucide-react";
import { asset } from "@/Pages/utils";

interface GalleryAlbum {
  slug: string;
  title: string;
  images: string[];
  description?: string;
  date?: string;
}

export default function GalleryShow({ gallery }: { gallery: GalleryAlbum }) {
  const album = gallery;

  if (!album) {
    return (
      <MainLayout>
        <div className="py-20 px-4 text-center">
          <h1 className="text-2xl font-bold mb-4">Album Not Found</h1>
          <Link href={route('gallery')} className="text-blue-600 hover:underline">
            Back to Gallery
          </Link>
        </div>
      </MainLayout>
    );
  }

  const [hero, ...rest] = album.images;

  return (
    <MainLayout>
      <Head title={album.title} />
      <main className="bg-background-light dark:bg-background-dark font-display min-h-screen">
        {/* Header Navigation */}
        <div className="pt-4">
          <div className="max-w-7xl mx-auto px-4 md:px-8 py-2">
            <Button variant="ghost" asChild className="text-gray-600 hover:text-accent hover:bg-transparent p-0 h-auto">
              <Link href={route('gallery')}>
                <ArrowLeft className="w-4 h-4 mr-2" />
                Back to Gallery 
              </Link>
            </Button>
          </div>
        </div>

        {/* Hero Section */}
        <section className="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-8 md:py-12">
          <div className="relative rounded-lg overflow-hidden mb-8 h-[35vh]">
            {hero && (
              <img 
                src={asset(hero)} 
                alt={album.title} 
                className="absolute inset-0 w-full h-full object-cover" 
              />
            )}
            <div className="absolute inset-0 bg-black/60 flex items-center justify-center">
              <h1 className="text-white text-2xl md:text-3xl lg:text-4xl font-bold text-center px-4 max-w-4xl leading-tight">
                {album.title}
              </h1>
            </div>
          </div>

          {/* Divider */}
          <div className="flex justify-center items-center my-8">
            <div className="w-1/3 border-t border-gray-300 dark:border-gray-600" />
            <span className="px-4 text-gray-500 dark:text-gray-400">♦</span>
            <div className="w-1/3 border-t border-gray-300 dark:border-gray-600" />
          </div>

          {/* Gallery Grid */}
          <LightboxGallery images={album.images} />
        </section>
      </main>
    </MainLayout>
  );
}
