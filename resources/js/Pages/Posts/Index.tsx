import { Head, Link } from '@inertiajs/react';
import { News } from '@/lib/types/news';
import MainLayout from '@/Layouts/MainLayout';
import { route } from 'ziggy-js';
import { format } from 'date-fns';
import { asset } from "@/lib/utils";

interface Post extends News {
    featured_image_url?: string;
    category?: {
        name: string;
    };
}

interface PaginatedPosts {
    data: Post[];
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
}

export default function Index({ posts }: { posts: PaginatedPosts }) {
    // Helper function to resolve image URL
    const resolveImage = (n: Post) => {
        if (n.featured_image_url) return n.featured_image_url;
        
        const raw = String(n.featured_image_path ?? '').trim();
        if (!raw) return asset("/placeholder.svg");
    
        if (/^https?:\/\//i.test(raw)) return raw;
    
        return asset(raw);
    }

    return (
        <MainLayout>
            <Head title="News & Updates" />
            
            <div className="py-12 bg-gray-50 min-h-screen">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-12">
                        <h1 className="text-3xl md:text-4xl font-bold text-gray-900 font-serif mb-4">News & Updates</h1>
                        <p className="text-lg text-gray-600 max-w-2xl mx-auto">
                            Stay informed about our latest projects, community initiatives, and development progress across Ghana.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {posts.data.map((post) => (
                            <Link 
                                key={post.id} 
                                href={route('news.show', String(post.slug ?? '').trim().toLowerCase())}
                                className="group flex flex-col bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow"
                            >
                                <div className="aspect-video overflow-hidden">
                                    <img 
                                        src={resolveImage(post)} 
                                        alt={post.title} 
                                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    />
                                </div>
                                <div className="p-6 flex flex-col flex-1">
                                    <div className="flex items-center justify-between mb-3">
                                        <span className="text-xs font-semibold text-primary bg-primary/10 px-2 py-1 rounded-full">
                                            {post.category?.name || 'News'}
                                        </span>
                                        <span className="text-xs text-gray-500">
                                            {post.published_at ? format(new Date(post.published_at), 'MMM d, yyyy') : ''}
                                        </span>
                                    </div>
                                    <h2 className="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors line-clamp-2">
                                        {post.title}
                                    </h2>
                                    <div 
                                        className="text-gray-600 text-sm line-clamp-3 mb-4 flex-1"
                                        dangerouslySetInnerHTML={{ __html: post.excerpt || '' }}
                                    />
                                    <span className="text-primary text-sm font-medium flex items-center mt-auto">
                                        Read more <span className="ml-1 group-hover:translate-x-1 transition-transform">&rarr;</span>
                                    </span>
                                </div>
                            </Link>
                        ))}
                    </div>

                    {/* Pagination */}
                    {posts.links.length > 3 && (
                        <div className="mt-12 flex justify-center">
                            <nav className="flex items-center gap-1">
                                {posts.links.map((link, i) => (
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
