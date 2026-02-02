import { clsx, type ClassValue } from "clsx"
import { twMerge } from "tailwind-merge"

export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs))
}

export function asset(path: string) {
  if (path.startsWith('http') || path.startsWith('data:')) return path;
  
  const baseUrl = (window as any).ASSET_URL || '/';

  const cleanPath = path.startsWith('/') ? path.slice(1) : path;
  const fullPath = `${baseUrl.replace(/\/$/, '')}/${cleanPath}`;
  return fullPath;
}
