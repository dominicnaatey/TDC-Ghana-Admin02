import { Head, Link } from '@inertiajs/react';
import { News } from '@/lib/types/news';
import MainLayout from '@/Layouts/MainLayout';
import { route } from 'ziggy-js';
import { format } from 'date-fns';
import { ChevronLeft } from 'lucide-react';
import { asset } from "@/lib/utils";

interface Post extends News {
    featured_image_url?: string;
    category?: {
        name: string;
    };
}

export default function Show({ post }: { post: Post }) {
    // Helper function to resolve image URL
    const resolveImage = (n: Post) => {
        if (n.featured_image) return n.featured_image;
        
        const raw = String(n.featured_image_path ?? '').trim();
        if (!raw) return null;
    
        if (/^https?:\/\//i.test(raw)) return raw;

    return asset(raw);
}

    const imageUrl = resolveImage(post);

    return (
        <MainLayout>
            <Head title={post.title} />
            <div className="min-h-screen bg-gray-50 py-12">
                <main className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Back Link */}
                    <div className="mb-8">
                        <Link 
                            href={route('news.index')} 
                            className="inline-flex items-center text-gray-600 hover:text-primary transition-colors font-medium"
                        >
                            <ChevronLeft className="w-5 h-5 mr-1" />
                            Back to News
                        </Link>
                    </div>

                    <article className="bg-white rounded-2xl overflow-hidden shadow-sm">
                        {imageUrl && (
                            <div className="aspect-video w-full overflow-hidden">
                                <img 
                                    src={imageUrl} 
                                    alt={post.title} 
                                    className="w-full h-full object-cover" 
                                />
                            </div>
                        )}
                        
                        <div className="p-8 md:p-12">
                            <div className="flex flex-wrap items-center gap-4 mb-6">
                                <span className="text-sm font-semibold bg-primary/10 text-primary px-3 py-1 rounded-full">
                                    {post.category?.name || 'News'}
                                </span>
                                <span className="text-sm text-gray-500">
                                    {post.published_at ? format(new Date(post.published_at), 'MMMM d, yyyy') : ''}
                                </span>
                            </div>

                            <h1 className="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-8 font-serif leading-tight">
                                {post.title}
                            </h1>
                            
                            <div 
                                className="prose prose-lg max-w-none text-gray-700 prose-headings:font-serif prose-headings:text-gray-900 prose-a:text-primary prose-img:rounded-xl" 
                                dangerouslySetInnerHTML={{ __html: post.content || '' }} 
                            />
                        </div>
                    </article>
                </main>
            </div>
        </MainLayout>
    );
}
