"use client";

import { Head, Link } from "@inertiajs/react";
import MainLayout from "@/Layouts/MainLayout";
import { format } from "date-fns";
import {
  ArrowLeft,
  Heart,
  MessageCircle,
  Twitter,
  Facebook,
  Linkedin,
} from "lucide-react";
import { Button } from "@/components/ui/button";
import { News } from "@/lib/types/news";
import { route } from "ziggy-js";

interface Post extends News {
  featured_image_url?: string;
  category?:
    | {
        name: string;
      }
    | string;
  author?: string;
  read_time?: number;
}

export default function Show({ post, relatedNews }: { post: Post, relatedNews: News[] }) {
  // Debug flags (client-side equivalent)
  const DEBUG = import.meta.env.DEV;
  const SHOW_DEBUG_INFO = DEBUG && false; // Disable by default unless needed

  // Helper to resolve image URL
  const resolveImageSrc = (a: any) => {
    let raw = (a?.featured_image_path ?? a?.featured_image ?? "").trim();
    if (!raw) return "/placeholder.svg";

    // Absolute http(s) URLs: use as-is
    if (/^https?:\/\//i.test(raw)) return raw;

    let path = raw.replace(/\\/g, "/");

    // drop route prefix like 'news/'
    // path = path.replace(/^news\//, "");
    // path = path.replace(/^\/news\//, "/");

    // fix 'news/posts/...'
    path = path.replace(/^news\/posts\//, "posts/");
    path = path.replace(/^\/news\/posts\//, "/posts/");

    // ensure it starts with / if not absolute
    if (!path.startsWith("/")) {
      path = "/" + path;
    }

    // collapse duplicates
    path = path.replace(/\/{2,}/g, "/");

    // map 'posts/*' or '/posts/*' to '/storage/posts/*'
    if (path.startsWith("posts/") || path.startsWith("/posts/")) {
        // Ensure leading slash
        if (!path.startsWith("/")) {
            path = "/" + path;
        }
        // Prepend /storage if not present
        if (!path.startsWith("/storage")) {
            path = "/storage" + path;
        }
    }

    // map '/news/*' to '/images/news/*' for old news images
    if (path.startsWith("/news/")) {
        path = "/images" + path;
    }

    const appUrl = import.meta.env.VITE_APP_URL || "";
    return `${appUrl}${path}`;
  };

  const normalizeContent = (html: string): string => {
    if (!html) return "";

    const appUrl = (import.meta.env.VITE_APP_URL || "").replace(/\/$/, "");

    const toStorageUrl = (p: string) => {
      const path = p.replace(/^\/+/, "");
      const storagePath = path.startsWith("storage/")
        ? `/${path}`
        : `/storage/${path}`;
      return `${appUrl}${storagePath}`;
    };

    let out = html;

    // Handle common storage path patterns
    out = out.replace(
      /src=["']\s*(?:\.\.\/)+storage\/([^"']+)["']/gi,
      (_m, p1) => `src="${toStorageUrl(`storage/${p1}`)}"`
    );
    out = out.replace(
      /src=["']\s*\/?storage\/([^"']+)["']/gi,
      (_m, p1) => `src="${toStorageUrl(`storage/${p1}`)}"`
    );
    out = out.replace(
      /src=["']\s*news\/posts\/([^"']+)["']/gi,
      (_m, p1) => `src="${toStorageUrl(`posts/${p1}`)}"`
    );
    out = out.replace(
      /src=["']\s*\/news\/posts\/([^"']+)["']/gi,
      (_m, p1) => `src="${toStorageUrl(`posts/${p1}`)}"`
    );
    out = out.replace(
      /src=["']\s*\/?posts\/([^"']+)["']/gi,
      (_m, p1) => `src="${toStorageUrl(`posts/${p1}`)}"`
    );
    
    // collapse stray double slashes
    out = out.replace(/src=["']\s*\/{2,}([^"']+)["']/gi, 'src="/$1"');

    return out;
  };

  const imageSrc = resolveImageSrc(post);
  const normalizedContent = normalizeContent(String(post.content ?? ""));
  
  const author = post.author ?? "TDC Ghana Editorial";
  const categoryLabel = typeof post.category === 'object' ? post.category?.name : post.category || "General";
  
  // Construct URLs for sharing
  const currentUrl = typeof window !== 'undefined' ? window.location.href : '';
  const twitterHref = `https://twitter.com/intent/tweet?url=${encodeURIComponent(currentUrl)}&text=${encodeURIComponent(post.title || '')}`;
  const facebookHref = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`;
  const linkedinHref = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentUrl)}`;

  // Safe route helper for related news links
  const getArticleUrl = (slug: string) => {
    const normalized = String(slug || '').trim().toLowerCase();
    try {
        return route('news.show', normalized);
    } catch {
        return `/news/${normalized}`;
    }
  };

  return (
    <MainLayout>
      <Head title={post.title} />
      
      <div
        className="min-h-screen bg-white"
        style={{ fontFamily: "Source Serif Pro, serif" }}
      >
        {/* Header Navigation */}
        <div className="border-b border-gray-200">
          <div className="max-w-4xl mx-auto px-4 py-4">
            <Button
              variant="ghost"
              asChild
              className="text-gray-600 hover:text-black"
            >
              <Link href={route('news.index')}>
                <ArrowLeft className="w-4 h-4 mr-2" />
                Back to News
              </Link>
            </Button>
          </div>
        </div>

        {/* Article Content */}
        <article className="max-w-4xl mx-auto px-4 py-12">
          {/* Article Header */}
          <header className="mb-12">
            <h1
              className="text-xl md:text-4xl font-bold mb-6 leading-tight"
              style={{ fontFamily: "Sohne, sans-serif" }}
            >
              {post.title}
            </h1>

            <p
              className="text-xl text-gray-600 mb-8 leading-relaxed"
              style={{ fontFamily: "Sohne, sans-serif" }}
            >
              {post.excerpt}
            </p>

            {/* Author and Meta Info */}
            <div className="flex items-center justify-between mb-8">
              <div className="flex items-center space-x-4">
                <div className="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center">
                  <span className="text-lg font-semibold text-gray-600">
                    {author.charAt(0)}
                  </span>
                </div>
                <div>
                  <div className="font-medium text-black">{author}</div>
                  <div className="flex items-center text-sm text-gray-500 space-x-4">
                    <span>
                      {post.published_at ? format(new Date(post.published_at), "MMM d, yyyy") : ""}
                    </span>
                    <span>•</span>
                    <span>{post.read_time ?? 5} min read</span>
                  </div>
                </div>
              </div>
            </div>

            {/* Social Actions */}
            <div className="flex items-center justify-between border-y border-gray-200 py-4 mb-8">
              <div className="flex items-center space-x-6">
                <button className="flex items-center space-x-2 text-gray-600 hover:text-green-600 transition-colors">
                  <Heart className="w-5 h-5" />
                  <span className="text-sm">24</span>
                </button>
                <button className="flex items-center space-x-2 text-gray-600 hover:text-blue-600 transition-colors">
                  <MessageCircle className="w-5 h-5" />
                  <span className="text-sm">8</span>
                </button>
              </div>
              <div className="flex items-center space-x-4">
                <a href={twitterHref} target="_blank" rel="noopener noreferrer" className="text-gray-600 hover:text-blue-500 transition-colors" aria-label="Share on X">
                  <Twitter className="w-5 h-5" />
                </a>
                <a href={facebookHref} target="_blank" rel="noopener noreferrer" className="text-gray-600 hover:text-blue-700 transition-colors" aria-label="Share on Facebook">
                  <Facebook className="w-5 h-5" />
                </a>
                <a href={linkedinHref} target="_blank" rel="noopener noreferrer" className="text-gray-600 hover:text-blue-600 transition-colors" aria-label="Share on LinkedIn">
                  <Linkedin className="w-5 h-5" />
                </a>
              </div>
            </div>
          </header>

          {/* Featured Image */}
          <div className="mb-12">
            <img
              src={imageSrc}
              alt={post.title}
              className="w-full h-auto rounded-lg"
              style={{ maxHeight: "500px", objectFit: "cover" }}
              loading="eager"
              decoding="async"
            />
          </div>

          {/* Article Content */}
          <div className="prose prose-lg max-w-none mb-12">
            <div
              dangerouslySetInnerHTML={{ __html: normalizedContent }}
              className="text-gray-800 leading-[1.6] text-base md:text-xl font-serif"
            />
          </div>

          {SHOW_DEBUG_INFO && (
            <div className="max-w-4xl mx-auto px-4 py-6 bg-yellow-50 border border-yellow-200 rounded-md">
              <h3 className="font-semibold text-yellow-700 mb-2">Debug Information</h3>
              {/* Debug info content omitted for brevity/relevance in client view */}
            </div>
          )}

          {/* Article Footer */}
          <footer className="border-t border-gray-200 pt-8">
            <div className="flex items-center justify-between mb-8">
              <div className="flex items-center space-x-6">
                <button className="flex items-center space-x-2 text-gray-600 hover:text-green-600 transition-colors">
                  <Heart className="w-5 h-5" />
                  <span className="text-sm">24</span>
                </button>
                <button className="flex items-center space-x-2 text-gray-600 hover:text-blue-600 transition-colors">
                  <MessageCircle className="w-5 h-5" />
                  <span className="text-sm">8</span>
                </button>
              </div>
              <div className="flex items-center space-x-4">
                <a href={twitterHref} target="_blank" rel="noopener noreferrer" className="text-gray-600 hover:text-blue-500 transition-colors" aria-label="Share on X">
                  <Twitter className="w-5 h-5" />
                </a>
                <a href={facebookHref} target="_blank" rel="noopener noreferrer" className="text-gray-600 hover:text-blue-700 transition-colors" aria-label="Share on Facebook">
                  <Facebook className="w-5 h-5" />
                </a>
                <a href={linkedinHref} target="_blank" rel="noopener noreferrer" className="text-gray-600 hover:text-blue-600 transition-colors" aria-label="Share on LinkedIn">
                  <Linkedin className="w-5 h-5" />
                </a>
              </div>
            </div>
          </footer>
        </article>

        {/* Related Articles */}
        <section className="border-t border-gray-200 py-16">
          <div className="max-w-4xl mx-auto px-4">
            <h2 className="text-2xl font-bold text-black mb-4">More from TDC</h2>

            {relatedNews.length > 0 ? (
              <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                {relatedNews.map((related) => (
                  <Link
                    key={related.id}
                    href={getArticleUrl(related.slug)}
                    className="group"
                  >
                    <article className="space-y-4">
                      {((related as any).featured_image ??
                        (related as any).featured_image_path) && (
                        <div className="aspect-2/1 overflow-hidden rounded-md">
                          <img
                            src={resolveImageSrc(related)}
                            alt={related.title}
                            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            loading="lazy"
                            decoding="async"
                          />
                        </div>
                      )}

                      <div className="space-y-3">
                        <h3 className="font-bold text-lg text-black group-hover:text-gray-700 transition-colors line-clamp-2 leading-tight">
                          {related.title}
                        </h3>
                        <p className="text-gray-600 text-sm line-clamp-2 leading-relaxed">
                          {related.excerpt}
                        </p>

                        <div className="flex items-center justify-between pt-2">
                          <div className="flex items-center space-x-4 text-xs text-gray-500">
                            <span>
                              {related.published_at ? format(new Date(related.published_at), "MMM d") : ""}
                            </span>
                            <div className="flex items-center space-x-1">
                              <Heart className="w-3 h-3" />
                              <span>{Math.floor(Math.random() * 100) + 10}</span>
                            </div>
                            <div className="flex items-center space-x-1">
                              <MessageCircle className="w-3 h-3" />
                              <span>{Math.floor(Math.random() * 20) + 1}</span>
                            </div>
                          </div>
                          <div className="flex items-center space-x-2">
                            <button className="text-gray-400 hover:text-gray-600">
                              <svg
                                className="w-4 h-4"
                                fill="currentColor"
                                viewBox="0 0 20 20"
                              >
                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                              </svg>
                            </button>
                          </div>
                        </div>
                      </div>
                    </article>
                  </Link>
                ))}
              </div>
            ) : (
              <div className="text-center py-8">
                <p className="text-gray-600 mb-4">
                  No related articles found in the same category.
                </p>
                <div className="text-sm text-gray-500 mb-6">
                  <p className="mb-2">This might be because:</p>
                  <ul className="text-left inline-block">
                    <li>• No other articles exist in the "{categoryLabel}" category</li>
                    <li>• All articles in this category are drafts</li>
                    <li>• The current article is the only published article in this category</li>
                  </ul>
                </div>
                
                <div className="flex flex-col sm:flex-row gap-3 justify-center">
                  <Button variant="outline" asChild>
                    <Link href={route('news.index')} className="flex items-center">
                      <ArrowLeft className="w-4 h-4 mr-2" />
                      Browse All News
                    </Link>
                  </Button>
                  <Button variant="outline" asChild>
                    <Link href="/" className="flex items-center">
                      Home Page
                    </Link>
                  </Button>
                </div>
              </div>
            )}
          </div>
        </section>
      </div>
    </MainLayout>
  );
}
