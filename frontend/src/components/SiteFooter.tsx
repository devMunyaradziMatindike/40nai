import Link from "next/link";
import { Wordmark } from "@/components/Wordmark";
import { INSTALMENT_MONTHS } from "@/lib/api";

const menus = [
  {
    title: "Phones",
    links: [
      { href: "/phones", label: "All phones" },
      { href: "/phones?condition=new", label: "New phones" },
      { href: "/phones?condition=refurbished", label: "Like-new phones" },
    ],
  },
  {
    title: "Accessories",
    links: [
      { href: "/accessories", label: "All accessories" },
      { href: "/accessories#headphones", label: "Headphones & buds" },
      { href: "/accessories#glass", label: "Shatter glass" },
      { href: "/accessories#batteries", label: "Batteries" },
    ],
  },
  {
    title: "About 4onai",
    links: [
      { href: "/#why", label: "Why 4onai" },
      { href: "/#pay", label: "Ways to pay" },
    ],
  },
  {
    title: "Get help",
    links: [{ href: "/#help", label: "Help choosing" }],
  },
];

export function SiteFooter() {
  return (
    <footer className="overflow-hidden">
      <div className="section bg-bar">
        <div className="wrap t-body-xxs flex flex-col gap-2 text-muted">
          <p>
            Monthly phone prices are the full price split over {INSTALMENT_MONTHS} months. You can
            also pay in full.
          </p>
          <p>The ways you can pay depend on the order.</p>
        </div>
      </div>

      <div className="section bg-bar">
        <div className="wrap flex flex-col gap-16">
          <div className="flex flex-col gap-8 lg:flex-row lg:gap-4">
            <div className="lg:flex-1">
              <Link href="/" aria-label="4onai home" className="inline-flex">
                <Wordmark className="text-[36px] lg:text-[42px]" />
              </Link>
            </div>
            <nav
              aria-label="Footer"
              className="grid grid-cols-2 gap-x-4 gap-y-8 lg:w-[680px] lg:grid-cols-4 lg:gap-y-12"
            >
              {menus.map((menu) => (
                <div key={menu.title} className="flex flex-col items-start gap-4">
                  <h2 className="font-nav bg-ink px-1 text-[11px] leading-[17px] text-paper">
                    {menu.title}
                  </h2>
                  <ul className="flex flex-col items-start gap-2">
                    {menu.links.map((link) => (
                      <li key={link.label}>
                        <Link
                          href={link.href}
                          className="font-nav text-[11px] leading-[17px] text-muted hover:text-ink hover:underline"
                        >
                          {link.label}
                        </Link>
                      </li>
                    ))}
                  </ul>
                </div>
              ))}
            </nav>
          </div>
          <div className="font-nav flex flex-col gap-1 text-[11px] leading-[17px] text-muted">
            <p>Zengeza 3, Chitungwiza</p>
            <p>Phones and accessories for Zimbabwe. © 2026 4onai</p>
          </div>
        </div>
      </div>

      <div className="footer-pattern" aria-hidden />
    </footer>
  );
}
