import * as React from 'react'
import { usePage } from '@inertiajs/react'
import {
  ThemeProvider as NextThemesProvider,
  type ThemeProviderProps,
} from 'next-themes'

export function ThemeProvider({ children, ...props }: ThemeProviderProps) {
  const { url } = usePage()
  const isAdminRoute = url?.startsWith('/admin')

  // For admin routes, allow full theme functionality
  if (isAdminRoute) {
    return (
      <NextThemesProvider 
        {...props}
        attribute="class"
        defaultTheme="system"
        enableSystem
        disableTransitionOnChange
      >
        {children}
      </NextThemesProvider>
    )
  }

  // For non-admin routes, force light mode
  return (
    <NextThemesProvider 
      {...props}
      attribute="class"
      defaultTheme="light"
      enableSystem={false}
      forcedTheme="light"
      disableTransitionOnChange
    >
      {children}
    </NextThemesProvider>
  )
}
