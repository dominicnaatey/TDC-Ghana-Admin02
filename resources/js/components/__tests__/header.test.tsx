import { render, screen } from "@testing-library/react";
import { vi } from 'vitest';
import Header from "../header";

// Mock Inertia hooks and components
vi.mock('@inertiajs/react', () => ({
  usePage: () => ({
    url: '/',
    props: {
      auth: { user: null },
    },
  }),
  Link: ({ children, href, ...props }: any) => <a href={href} {...props}>{children}</a>,
}));

describe("Header responsive behavior", () => {
  test("renders desktop nav with CSS-driven class", () => {
    render(<Header />);
    const desktopNav = screen.getByRole("navigation", { name: /Primary/i });
    expect(desktopNav).toBeInTheDocument();
    expect(desktopNav.className).toContain("nav-desktop");
  });

  test("renders mobile toggle with CSS-driven class", () => {
    render(<Header />);
    const mobileToggle = screen.getByRole("button", { name: /Toggle navigation menu/i });
    expect(mobileToggle).toBeInTheDocument();
    expect(mobileToggle.className).toContain("mobile-toggle");
  });
});