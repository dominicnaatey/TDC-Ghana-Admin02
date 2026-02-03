export interface GalleryAlbum {
  slug: string;
  title: string;
  images: string[];
  description?: string;
  date?: string;
}

const albums: Record<string, Omit<GalleryAlbum, "slug">> = {
  "md-quarterly-durbar": {
    title: "The Managing Director Engages Staff at Quarterly Durbar",
    images: [
      "/images/gallery/1/1.jpeg",
      "/images/gallery/1/3.JPG",
      "/images/gallery/1/4.JPG",
      "/images/gallery/1/5.JPG",
      "/images/gallery/1/6.JPG",
      "/images/gallery/1/7.JPG",
      "/images/gallery/1/8.JPG",
      "/images/gallery/1/9.JPG",
      "/images/gallery/1/10.JPG",
      "/images/gallery/1/11.JPG",
      "/images/gallery/1/12.JPG",
      "/images/gallery/1/13.JPG",
      "/images/gallery/1/14.JPG",
      "/images/gallery/1/15.JPG",
      "/images/gallery/1/16.JPG",
      "/images/gallery/1/17.JPG",
      "/images/gallery/1/18.JPG",
      "/images/gallery/1/19.JPG",
    ],
  },
  "md-courtesy-call-community-7-imam": {
    title: "TDC MD Pays Courtesy Call on Tema Community 7 Imam",
    images: [
      "/images/gallery/2/1.jpg",
      "/images/gallery/2/2.jpg",
      "/images/gallery/2/3.jpg",
      "/images/gallery/2/4.jpg",
      "/images/gallery/2/5.jpg",
      "/images/gallery/2/6.jpg",
      "/images/gallery/2/7.jpg",
      "/images/gallery/2/8.jpg",
    ],
  },
  "housing-project-in-ho": {
    title: "TDC Ghana Ltd. To Begin Housing Project In HO",
    images: [
      "/images/gallery/3/1.JPG",
      "/images/gallery/3/2.JPG",
      "/images/gallery/3/3.JPG",
      "/images/gallery/3/4.JPG",
      "/images/gallery/3/5.JPG",
      "/images/gallery/3/6.JPG",
      "/images/gallery/3/7.JPG",
      "/images/gallery/3/8.JPG",
      "/images/gallery/3/9.JPG",
      "/images/gallery/3/10.JPG",
      "/images/gallery/3/11.JPG",
      "/images/gallery/3/12.JPG",
      "/images/gallery/3/13.JPG",
      "/images/gallery/3/14.JPG",
      "/images/gallery/3/15.JPG",
      "/images/gallery/3/16.JPG",
      "/images/gallery/3/17.JPG",
      "/images/gallery/3/18.JPG",
    ],
  },
  "mwhwr-budget-guidance-2025": {
    title:
      "Ministry of Works, Housing and Water Resources Guides TDC Ghana Ltd. on 2025 Budget Preparation",
    images: [
      "/images/gallery/4/1.JPG",
      "/images/gallery/4/2.JPG",
      "/images/gallery/4/3.JPG",
      "/images/gallery/4/4.JPG",
      "/images/gallery/4/5.JPG",
      "/images/gallery/4/6.JPG",
      "/images/gallery/4/7.JPG",
    ],
  },
  "tdc-commitment-ibiexpo-2025": {
    title:
      "TDC Ghana Ltd. Showcases Commitment to  Development at International Building, Infrastructure & Investment Expo 2025",
    images: [
      "/images/gallery/5/1.jpg",
      "/images/gallery/5/2.jpg",
      "/images/gallery/5/3.jpg",
      "/images/gallery/5/4.jpg",
      "/images/gallery/5/5.jpg",
      "/images/gallery/5/6.jpg",
      "/images/gallery/5/7.jpg",
    ],
  },
};

export function getAllAlbums(): GalleryAlbum[] {
  return Object.entries(albums).map(([slug, data]) => ({
    slug,
    ...data,
  }));
}

export function getAlbumBySlug(slug: string): GalleryAlbum | undefined {
  const data = albums[slug];
  if (!data) return undefined;
  return { slug, ...data };
}
