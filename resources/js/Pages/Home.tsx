import React from 'react';
import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import HeroSection from '@/components/hero-section';
import FeaturedProjects from '@/components/featured-projects';
import NewsSection from '@/components/news-section';
import LeadershipSection from '@/components/leadership-section';
import HoCarousel from '@/components/ho-carousel';

interface HomeProps {
  posts: any[];
  projects: any[];
}

export default function Home({ posts, projects }: HomeProps) {
  return (
    <MainLayout>
      <Head title="Home" />
      
      <HeroSection />
      
      <LeadershipSection />
      
      <FeaturedProjects projects={projects} />
      
      <HoCarousel />
      
      <NewsSection news={posts} />
      
    </MainLayout>
  );
}
