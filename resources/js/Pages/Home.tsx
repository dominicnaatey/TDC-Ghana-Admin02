import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import HeroSection from '@/components/hero-section';
import Carousel from '@/components/carousel';
import FeaturedProjects from '@/components/featured-projects';
import NewsSection from '@/components/news-section';
import LeadershipSection from '@/components/leadership-section';
import HoCarousel from '@/components/ho-carousel';

interface HomeProps {
  posts: any[];
  projects: any[];
  carouselItems: any[];
}

export default function Home({ posts, projects, carouselItems }: HomeProps) {
  return (
    <MainLayout>
      <Head title="Home" />
      
      <HeroSection />

      <Carousel items={carouselItems} />
      
      <LeadershipSection />
      
      <FeaturedProjects projects={projects} />
      
      <HoCarousel />
      
      <NewsSection news={posts} />
      
    </MainLayout>
  );
}
