import Link from "next/link";
import type { ReactNode } from "react";

type Props = {
  href: string;
  headline: string;
  /** Short supporting lines under the headline. */
  lines: string[];
  cta: string;
  /** Artwork for the right-hand side. */
  children: ReactNode;
};

/** A wide black promotion strip. The whole banner is one link. */
export function PromoBanner({ href, headline, lines, cta, children }: Props) {
  return (
    <Link
      href={href}
      className="group mx-auto flex w-full max-w-[970px] flex-col overflow-hidden bg-ink text-white md:min-h-[250px] md:flex-row"
    >
      <div className="flex flex-1 flex-col items-start justify-center gap-4 p-6 md:p-8">
        <p className="t-display-md">{headline}</p>
        <div className="t-heading-lg">
          {lines.map((line) => (
            <p key={line}>{line}</p>
          ))}
        </div>
        <span className="btn-arrow group-hover:bg-white">{cta}</span>
      </div>
      <div className="relative h-[200px] flex-none md:h-auto md:w-[300px]">{children}</div>
    </Link>
  );
}
