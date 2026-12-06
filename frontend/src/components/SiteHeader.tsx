"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useState } from "react";
import { Wordmark } from "@/components/Wordmark";

const primaryLinks = [
  { href: "/phones", label: "Phones" },
  { href: "/accessories", label: "Accessories" },
  { href: "/phones?condition=refurbished", label: "Like new" },
  { href: "/#why", label: "Why 4onai" },
  { href: "/#help", label: "Help" },
];

const actionLinks = [{ href: "/phones", label: "Shop" }];

const navButton =
  "font-nav flex min-h-16 items-center px-4 py-2 text-[11px] leading-[17px] transition-colors hover:bg-line";

export function SiteHeader() {
  const pathname = usePathname();
  const [open, setOpen] = useState(false);

  // Only plain page links can be "current"; anchors and filtered views are not.
  const current = (href: string) =>
    !href.includes("#") && !href.includes("?") && pathname === href ? "page" : undefined;

  return (
    <header className="sticky top-0 z-[100] bg-bar">
      <a
        href="#main-content"
        className="font-nav sr-only bg-bar px-4 py-2 focus:not-sr-only focus:absolute focus:left-4 focus:top-2 focus:z-10"
      >
        Skip to main content
      </a>

      {/* Desktop */}
      <nav aria-label="Main" className="hidden px-4 md:px-6 lg:px-8 xl:block">
        <div className="wrap flex min-h-[70px] items-center justify-between">
          <div className="flex flex-1 items-center">
            <Link href="/" aria-label="4onai home" className="flex items-center">
              <Wordmark className="text-[21px]" />
            </Link>
          </div>
          <ul className="flex items-center gap-1">
            {primaryLinks.map((link) => (
              <li key={link.href}>
                <Link href={link.href} aria-current={current(link.href)} className={navButton}>
                  {link.label}
                </Link>
              </li>
            ))}
          </ul>
          <ul className="flex flex-1 items-center justify-end gap-1">
            {actionLinks.map((link) => (
              <li key={link.label}>
                <Link href={link.href} className={navButton}>
                  {link.label}
                </Link>
              </li>
            ))}
          </ul>
        </div>
      </nav>

      {/* Mobile and tablet */}
      <nav aria-label="Main" className="xl:hidden">
        <div className="flex h-[54px] items-center justify-between pl-4 pr-2 md:pl-6 md:pr-4 lg:pl-8 lg:pr-6">
          <Link
            href="/"
            aria-label="4onai home"
            className="flex items-center"
            onClick={() => setOpen(false)}
          >
            <Wordmark className="text-[21px]" />
          </Link>
          <button
            type="button"
            aria-label={open ? "Close main menu" : "Open main menu"}
            aria-expanded={open}
            aria-controls="mobile-menu"
            className="flex size-10 items-center justify-center"
            onClick={() => setOpen((value) => !value)}
          >
            <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden>
              {open ? (
                <path d="M6.3 4.2 12 9.9l5.7-5.7 2.1 2.1-5.7 5.7 5.7 5.7-2.1 2.1-5.7-5.7-5.7 5.7-2.1-2.1 5.7-5.7-5.7-5.7z" />
              ) : (
                <path d="M21 6.5v3H3v-3zM21 14.5v3H3v-3z" />
              )}
            </svg>
          </button>
        </div>
        {open && (
          <ul id="mobile-menu" className="border-t border-line pb-2">
            {[...primaryLinks, ...actionLinks].map((link) => (
              <li key={link.label} className="border-b border-line">
                <Link
                  href={link.href}
                  aria-current={current(link.href)}
                  className="font-nav flex min-h-14 items-center px-4 text-[13px] leading-[17px] hover:bg-line md:px-6 lg:px-8"
                  onClick={() => setOpen(false)}
                >
                  {link.label}
                </Link>
              </li>
            ))}
          </ul>
        )}
      </nav>
    </header>
  );
}
