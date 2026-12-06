import type { Metadata } from "next";
import { Inter_Tight, Mona_Sans } from "next/font/google";
import { Suspense } from "react";
import { SiteFooter } from "@/components/SiteFooter";
import { SiteHeader } from "@/components/SiteHeader";
import { Wordmark } from "@/components/Wordmark";
import "./globals.css";

const interTight = Inter_Tight({
  variable: "--font-inter-tight",
  subsets: ["latin"],
  display: "swap",
});

// The width axis is what lets headlines run condensed (font-stretch: 75%).
const monaSans = Mona_Sans({
  variable: "--font-mona",
  subsets: ["latin"],
  axes: ["wdth"],
  display: "swap",
});

export const metadata: Metadata = {
  title: {
    default: "4onai — Phones & accessories for Zimbabwe",
    template: "%s · 4onai",
  },
  description:
    "Phones, headphones, shatter glass and battery replacements. Clear prices. EcoCash ready.",
};

function HeaderFallback() {
  return (
    <header className="sticky top-0 z-[100] bg-bar">
      <div className="flex h-[54px] items-center px-4 md:px-6 lg:px-8 xl:h-[70px]">
        <Wordmark className="text-[21px]" />
      </div>
    </header>
  );
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" className={`${interTight.variable} ${monaSans.variable} h-full`}>
      <body className="flex min-h-full flex-col antialiased">
        <Suspense fallback={<HeaderFallback />}>
          <SiteHeader />
        </Suspense>
        <main id="main-content" className="flex-1">
          {children}
        </main>
        <SiteFooter />
      </body>
    </html>
  );
}
